<?php
/**
 * Elementor Pro "atomic form" contact bridge.
 *
 * The classic homepage contact form (template-parts/partials/contact-form.php
 * + assets/js/sections/contact.js + emifree_handle_contact_submit()) stays
 * exactly as it is — /en/ and /de/ keep running on it until the Elementor
 * page is live. This file adds the *server side* of the Elementor Pro
 * atomic form that lives on the Elementor landing page (post 72 and its
 * German sibling, post 135).
 *
 * What the Pro atomic form gives us and what it does NOT:
 *
 *   - The atomic form posts to admin-ajax.php?action=elementor_pro_atomic_forms_send_form
 *     with the fields as form_fields[i][id|type|label|name|value].
 *   - It HAS a spam filter: elementor_pro/atomic_forms/spam_check
 *     (atomic-form-controller.php). Returning true aborts the submission.
 *   - It has NO honeypot field type. The only built-in spam protection is
 *     Akismet, and that prop only exists in the schema when the Akismet
 *     plugin is installed AND an API key is configured
 *     (modules/atomic-form/classes/akismet.php: is_akismet_active()).
 *     Neither is true on this site, so the Pro form is protected by our
 *     own checks, which are:
 *       1. timing window (emifree_ts, EMIFREE_CONTACT_MIN_SECONDS/MAX_SECONDS)
 *       2. per-IP rate limit (3/hour, transient keyed by SHA-256 of the IP)
 *     The timestamp input is injected at runtime by
 *     assets/js/sections/atomic-form.js; this file only *checks* it.
 *   - There is NO source-product tracking any more. The ?quote=<slug>
 *     prefill, the hidden product / product_label fields, the slug
 *     whitelist and the subject rewrite that injected the product into
 *     the subject line have all been removed (the atomic form's e-mail
 *     action never resolved shortcodes in the subject, so the product tag
 *     needed a wp_mail filter — no product, no filter, no plumbing).
 *   - The subject is a fixed string; the visitor's name is in the body.
 *
 * @package emifree-landing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Prefix that identifies "our" atomic contact forms.
 *
 * The Elementor form-name is server-side truth (it lives in the element
 * settings), so the spam checks cannot be bypassed by a bot that simply
 * omits our hidden fields — a submission without emifree_ts is rejected
 * as "ts_missing" instead.
 */
const EMIFREE_ATOMIC_FORM_NAME_PREFIX = 'Emifree Contact';

/**
 * Source of truth for the ?quote=<slug> prefill of the CLASSIC form.
 *
 * Used by the classic form only (contact.js reads
 * window.emifreeContact.prefillMessages). The Pro atomic form does not
 * do product prefill any more.
 *
 * @return array slug => lang => array( label, message )
 */
function emifree_contact_prefill_messages() {
	return array(
		'mechanical'    => array(
			'en' => array(
				'label'   => 'Mechanical Filtration',
				'message' => 'I would like a quote for Mechanical Filtration.',
			),
			'de' => array(
				'label'   => 'Mechanische Filtration',
				'message' => 'Ich möchte ein Angebot für Mechanische Filtration anfordern.',
			),
			'es' => array(
				'label'   => 'Filtración mecánica',
				'message' => 'Me gustaría recibir un presupuesto para la filtración mecánica.',
			),
		),
		'electrostatic' => array(
			'en' => array(
				'label'   => 'Electrostatic Filtration',
				'message' => 'I would like a quote for Electrostatic Filtration.',
			),
			'de' => array(
				'label'   => 'Elektrostatische Filtration',
				'message' => 'Ich möchte ein Angebot für Elektrostatische Filtration anfordern.',
			),
			'es' => array(
				'label'   => 'Filtración electrostática',
				'message' => 'Me gustaría recibir un presupuesto para la filtración electrostática.',
			),
		),
		'dust'          => array(
			'en' => array(
				'label'   => 'Dust Filtration',
				'message' => 'I would like a quote for Dust Filtration.',
			),
			'de' => array(
				'label'   => 'Staubfiltration',
				'message' => 'Ich möchte ein Angebot für Staubfiltration anfordern.',
			),
			'es' => array(
				'label'   => 'Filtración de polvos',
				'message' => 'Me gustaría recibir un presupuesto para la filtración de polvos.',
			),
		),
	);
}

/* -------------------------------------------------------------------------
 * Tier 1 antispam — shared core
 * ---------------------------------------------------------------------- */

/**
 * Run the shared Tier-1 checks against an explicit timestamp.
 *
 * Shared by the classic AJAX handler (which reads $_POST) and the atomic
 * form spam filter (which reads the submitted form fields). Keeping one
 * implementation means the two paths can never drift apart.
 *
 * The classic form adds its own honeypot check on top of this core — see
 * emifree_check_contact_antispam() in functions.php.
 *
 * TWO CLOCKS, ONE CHECK — why this is not a single "elapsed" number:
 *
 * The form carries two timestamps:
 *
 *   - emifree_ts       the VISITOR's clock. assets/js/sections/contact.js
 *                      rewrites it on page load, so it measures "how long
 *                      has this page been open" in the visitor's own time.
 *   - emifree_ts_ssr   the SERVER's clock, written when the page was
 *                      rendered. It is never touched by JavaScript.
 *
 * The old code computed one number — (server now − visitor's ts) — and
 * rejected anything outside [min, max]. That number is only meaningful
 * if both clocks agree. They do not: PRODUCTION'S SERVER CLOCK RUNS
 * ~30 SECONDS BEHIND REAL TIME (measured 2026-12-07 from the HTTP Date
 * header), so an honest visitor who submits 8 seconds after the page
 * loaded produced an elapsed time of −22 seconds and was rejected with
 * "Submission could not be processed. Please try again." The form was
 * unusable on production while working perfectly on the local site,
 * where the page and the browser share one clock.
 *
 * So each check now uses the clock that can answer it:
 *
 *   - "Was the form on screen long enough?" (anti instant-fire) is
 *     answered by emifree_ts_ssr — the server's own clock, no skew
 *     possible. The visitor's timestamp is only a fallback, and then a
 *     negative elapsed time is read as "the visitor's clock runs ahead
 *     of ours", not as "submitted instantly".
 *   - "Is this a stale, replayed page?" is answered by the visitor's
 *     timestamp (it is the only measure of how old the page is in the
 *     visitor's own time), with the skew tolerance added. When the
 *     server-rendered timestamp is available it gets the final say, so
 *     a visitor whose own clock is wrong is not rejected for it.
 *
 * The remaining protection is unchanged: the nonce (12 h tick), the
 * honeypot on the classic form, Elementor's own spam filter on the
 * atomic form, and the per-IP rate limit.
 *
 * @param string $ts_raw      Value of the client timestamp field (seconds since epoch).
 * @param string $ts_ssr_raw  Value of the server-rendered timestamp field (seconds
 *                            since epoch); empty when the caller has none.
 * @return true|WP_Error true = pass, WP_Error = rejected.
 */
function emifree_contact_antispam_core( $ts_raw, $ts_ssr_raw = '' ) {
	$min_seconds = defined( 'EMIFREE_CONTACT_MIN_SECONDS' ) ? (int) EMIFREE_CONTACT_MIN_SECONDS : 3;
	$max_seconds = defined( 'EMIFREE_CONTACT_MAX_SECONDS' ) ? (int) EMIFREE_CONTACT_MAX_SECONDS : 3600;
	// Tolerance for the two clocks disagreeing. The visitor's clock is
	// the visitor's business; 5 minutes covers a laptop that is a little
	// out and the ~30 s production server lag.
	$skew         = defined( 'EMIFREE_CONTACT_CLOCK_SKEW' ) ? (int) EMIFREE_CONTACT_CLOCK_SKEW : 300;
	$ts_raw       = is_string( $ts_raw ) ? $ts_raw : '';
	$ts           = ctype_digit( $ts_raw ) ? (int) $ts_raw : 0;
	if ( ! $ts ) {
		return new WP_Error(
			'ts_missing',
			__( 'Submission could not be processed. Please try again.', 'emifree-theme' ),
			array( 'status' => 400 )
		);
	}

	$ts_ssr_raw = is_string( $ts_ssr_raw ) ? $ts_ssr_raw : '';
	$ts_ssr     = ctype_digit( $ts_ssr_raw ) ? (int) $ts_ssr_raw : 0;

	// ----- Was the form on screen long enough? (anti instant-fire) -----
	if ( $ts_ssr ) {
		// The server's own clock: no skew possible.
		$age_ssr = time() - $ts_ssr;
		if ( $age_ssr < $min_seconds ) {
			return new WP_Error(
				'ts_out_of_range',
				__( 'Submission could not be processed. Please try again.', 'emifree-theme' ),
				array( 'status' => 400 )
			);
		}
	} else {
		// No server-rendered timestamp (older cached page, atomic form):
		// fall back to the visitor's clock. A negative elapsed time means
		// the visitor's clock runs AHEAD of the server's — the form may
		// well have been on screen for a while, so it is not "too fast".
		// Only a non-negative elapsed time below the minimum is a genuine
		// "submitted instantly".
		$elapsed = time() - $ts;
		if ( $elapsed >= 0 && $elapsed < $min_seconds ) {
			return new WP_Error(
				'ts_out_of_range',
				__( 'Submission could not be processed. Please try again.', 'emifree-theme' ),
				array( 'status' => 400 )
			);
		}
	}

	// ----- Is this a stale page being replayed? -----
	$elapsed = time() - $ts;
	$stale   = $elapsed > $max_seconds + $skew;
	if ( $stale && $ts_ssr ) {
		// The server-rendered clock gets the final say: a page rendered
		// a moment ago is not stale, whatever the visitor's clock says.
		$stale = ( time() - $ts_ssr ) > $max_seconds + $skew;
	}
	if ( $stale ) {
		return new WP_Error(
			'ts_out_of_range',
			__( 'Submission could not be processed. Please try again.', 'emifree-theme' ),
			array( 'status' => 400 )
		);
	}

	$ip_raw   = isset( $_SERVER['REMOTE_ADDR'] ) ? (string) wp_unslash( $_SERVER['REMOTE_ADDR'] ) : '';
	$ip_clean = trim( $ip_raw );
	if ( '' !== $ip_clean ) {
		$rate_max    = defined( 'EMIFREE_CONTACT_RATE_MAX' )    ? (int) EMIFREE_CONTACT_RATE_MAX    : 3;
		$rate_window = defined( 'EMIFREE_CONTACT_RATE_WINDOW' ) ? (int) EMIFREE_CONTACT_RATE_WINDOW : HOUR_IN_SECONDS;
		$rate_key    = 'emifree_contact_ip_' . hash( 'sha256', $ip_clean );
		$rate_count  = (int) get_transient( $rate_key );
		if ( $rate_count >= $rate_max ) {
			return new WP_Error(
				'rate_limited',
				__( 'Too many submissions from your network. Please try again later.', 'emifree-theme' ),
				array( 'status' => 429 )
			);
		}
		// Increment after the check so the Nth submission itself counts.
		set_transient( $rate_key, $rate_count + 1, $rate_window );
	}

	return true;
}

/* -------------------------------------------------------------------------
 * Atomic form: spam filter
 * ---------------------------------------------------------------------- */

/**
 * Is this atomic form one of ours?
 *
 * @param array $widget_settings Resolved settings of the form element.
 * @return bool
 */
function emifree_atomic_form_is_ours( $widget_settings ) {
	$name = isset( $widget_settings['form-name'] ) ? (string) $widget_settings['form-name'] : '';
	if ( 0 === strpos( $name, EMIFREE_ATOMIC_FORM_NAME_PREFIX ) ) {
		return true;
	}

	return false;
}

/**
 * Elementor Pro atomic form spam filter.
 *
 * Enforces the timing window + the per-IP rate limit on the Pro path.
 * The Pro form has no honeypot field type and no Akismet (plugin and API
 * key are both missing), so these two checks are what stands between the
 * form and an open relay.
 *
 * @param bool  $spam           Current spam verdict.
 * @param array $form_fields    Submitted fields (id/type/label/name/value).
 * @param array $widget_settings Resolved settings of the form element.
 * @param int   $post_id        Document id.
 * @return bool
 */
function emifree_atomic_form_spam_check( $spam, $form_fields, $widget_settings, $post_id = 0 ) {
	if ( $spam ) {
		return $spam;
	}
	if ( ! is_array( $form_fields ) ) {
		return $spam;
	}
	if ( ! emifree_atomic_form_is_ours( $widget_settings ) ) {
		return $spam;
	}

	// The timestamp is injected at runtime by assets/js/sections/atomic-form.js.
	// A bot that posts the form without emifree_ts is rejected as
	// "ts_missing"; a bot that posts it immediately is rejected as
	// "ts_out_of_range"; a burst is rejected as "rate_limited".
	//
	// emifree_ts_ssr is the same field in the SERVER's clock (the page
	// render moment). The core uses it for the "on screen long enough"
	// check, so that check never depends on the visitor's clock.
	$ts     = '';
	$ts_ssr = '';
	foreach ( $form_fields as $field ) {
		if ( ! is_array( $field ) ) {
			continue;
		}
		$field_name = $field['name'] ?? '';
		if ( 'emifree_ts' !== $field_name && 'emifree_ts_ssr' !== $field_name ) {
			continue;
		}
		$value = $field['value'] ?? '';
		$value = is_array( $value ) ? '' : (string) $value;
		if ( 'emifree_ts' === $field_name ) {
			$ts = $value;
		} else {
			$ts_ssr = $value;
		}
	}

	$result = emifree_contact_antispam_core( $ts, $ts_ssr );
	if ( is_wp_error( $result ) ) {
		// Log the reason for diagnostics; the visitor only ever sees the
		// generic "flagged as spam" message from Elementor Pro.
		if ( function_exists( 'error_log' ) ) {
			error_log( 'emifree atomic form rejected: ' . $result->get_error_code() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		}
		return true;
	}

	return false;
}
add_filter( 'elementor_pro/atomic_forms/spam_check', 'emifree_atomic_form_spam_check', 10, 4 );

/* -------------------------------------------------------------------------
 * Asset loading
 * ---------------------------------------------------------------------- */

/**
 * Enqueue the atomic-form helper script.
 *
 * It is a no-op on pages without one of our forms, so it is safe to load
 * it site-wide on the frontend.
 *
 * @return void
 */
function emifree_enqueue_atomic_form_script() {
	if ( is_admin() ) {
		return;
	}
	$path = get_template_directory() . '/assets/js/sections/atomic-form.js';
	if ( ! file_exists( $path ) ) {
		return;
	}
	wp_enqueue_script(
		'emifree-atomic-form',
		get_template_directory_uri() . '/assets/js/sections/atomic-form.js',
		array(),
		EMIFREE_THEME_VERSION,
		true
	);
	wp_localize_script(
		'emifree-atomic-form',
		'emifreeAtomicForm',
		array(
			'minSeconds' => defined( 'EMIFREE_CONTACT_MIN_SECONDS' ) ? (int) EMIFREE_CONTACT_MIN_SECONDS : 3,
			// The page-render moment in the SERVER's clock. The form
			// posts it as emifree_ts_ssr, and the antispam core runs the
			// "was the form on screen long enough" check on it, so that
			// check never depends on the visitor's clock (production's
			// server clock runs ~30 s behind real time).
			'serverTime' => time(),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'emifree_enqueue_atomic_form_script' );
