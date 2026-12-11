<?php
/**
 * Shared Contact form partial (EN + DE).
 *
 * The markup below is the single source of truth for the contact form:
 * it is rendered by
 *   - template-parts/section-contact.php      (classic EN homepage)
 *   - template-parts/section-contact-de.php   (classic DE homepage)
 *   - the [emifree_contact_form] shortcode    (Elementor pages, via the
 *     emifree-elementor-bridge plugin)
 * so the three can never drift apart.
 *
 * Everything assets/js/sections/contact.js and the AJAX handler
 * (emifree_handle_contact_submit() in functions.php) depend on lives in
 * here and MUST NOT be renamed or removed:
 *   - form id="emifree-contact-form"            (contact.js: getElementById)
 *   - result banner id="emifree-contact-result" (contact.js: getElementById)
 *   - submit button id="emifree-contact-submit" (contact.js: getElementById)
 *   - data-emifree-contact-field="name|email|company|message" on the fields
 *   - data-emifree-contact-error="name|email|company|message" on the <p>s
 *   - data-emifree-contact-submit-label / -submit-icon-idle /
 *     -submit-icon-loading on the button's children
 *   - the hidden inputs emifree_contact_nonce, emifree_ts, product,
 *     product_label and the honeypot website_url
 *
 * The only language-dependent bits are the visible strings below; they
 * are the single place where EN and DE differ.
 *
 * @package emifree-landing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// --- Language -----------------------------------------------------------------
// 'en', 'de' or 'es'. The three section templates set the language
// explicitly (the classic EN homepage has to stay English even for a
// visitor who carries an emifree_lang=de cookie); the Elementor
// shortcode leaves it to the theme's own helper, emifree_get_lang()
// (path first, cookie second).
if ( ! isset( $emifree_contact_form_lang ) || ! in_array( $emifree_contact_form_lang, array( 'en', 'de', 'es' ), true ) ) {
	$emifree_contact_form_lang = 'en';
	if ( function_exists( 'emifree_get_lang' ) ) {
		$emifree_detected = emifree_get_lang();
		if ( 'de' === $emifree_detected || 'es' === $emifree_detected ) {
			$emifree_contact_form_lang = $emifree_detected;
		}
	}
}

// --- Visible strings ----------------------------------------------------------
// Mirrors the wording of the previous section-contact.php (EN),
// section-contact-de.php (DE) and section-contact-es.php (ES) one-for-one.
$emifree_contact_form_strings = array(
	'en' => array(
		'name_label'         => 'Name',
		'name_placeholder'   => 'Your Name',
		'email_label'        => 'Email',
		'email_placeholder'  => 'Your Email',
		'company_label'      => 'Company Name',
		'company_placeholder' => 'Company Name',
		'message_label'      => 'Message',
		'message_placeholder' => 'Tell us about your project...',
		'submit_label'       => 'Send Message',
	),
	'de' => array(
		'name_label'         => 'Name',
		'name_placeholder'   => 'Ihr Name',
		'email_label'        => 'E-Mail',
		'email_placeholder'  => 'Ihre E-Mail',
		'company_label'      => 'Firmenname',
		'company_placeholder' => 'Firmenname',
		'message_label'      => 'Nachricht',
		'message_placeholder' => 'Erzählen Sie uns von Ihrem Projekt...',
		'submit_label'       => 'Nachricht senden',
	),
	'es' => array(
		'name_label'         => 'Nombre',
		'name_placeholder'   => 'Su nombre',
		'email_label'        => 'E-mail',
		'email_placeholder'  => 'Su e-mail',
		'company_label'      => 'Nombre de la empresa',
		'company_placeholder' => 'Nombre de la empresa',
		'message_label'      => 'Mensaje',
		'message_placeholder' => 'Cuéntenos su proyecto...',
		'submit_label'       => 'Enviar mensaje',
	),
);
$emifree_contact_form_strings = $emifree_contact_form_strings[ $emifree_contact_form_lang ];

// --- Icons --------------------------------------------------------------------
// The two button SVGs come from the theme's icon set (inc/contact.php). The
// section templates already define $emifree_contact_icons; the shortcode
// context does not, so load the theme's data file in that case. The 'send' and
// 'loader' paths are identical in the EN and DE icon sets.
if ( ! isset( $emifree_contact_icons ) || ! is_array( $emifree_contact_icons ) || ! isset( $emifree_contact_icons['send'], $emifree_contact_icons['loader'] ) ) {
	if ( ! function_exists( 'emifree_contact_icons' ) ) {
		require_once get_template_directory() . '/inc/contact.php';
	}
	$emifree_contact_icons = emifree_contact_icons();
}
?>
				<div
					id="emifree-contact-result"
					class="hidden rounded-xl p-4 mb-6 text-sm"
					role="status"
					aria-live="polite"
				></div>

				<form
					id="emifree-contact-form"
					class="space-y-6"
					method="post"
					action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) . '?action=send_contact' ); ?>"
					novalidate
				>
					<?php /* Server-side nonce, duplicated in emifreeContact.nonce for JS */ ?>
					<input type="hidden" name="emifree_contact_nonce" value="<?php echo esc_attr( wp_create_nonce( 'emifree_contact' ) ); ?>">

					<?php /*
					 * Antispam, Tier 1:
					 *
					 *   1. Timestamp (emifree_ts), set to seconds-since-epoch at
					 *      page render time. JS contact.js also rewrites it on
					 *      DOMContentLoaded to be more precise, but the SSR
					 *      value is fine as a fallback for no-JS browsers. The
					 *      server rejects submissions where
					 *        (now - emifree_ts) < EMIFREE_CONTACT_MIN_SECONDS
					 *      or > EMIFREE_CONTACT_MAX_SECONDS, killing instant-
					 *      fire spam and stale-form-replay attacks.
					 *
					 *   2. Honeypot (website_url), visually hidden (off-screen,
					 *      aria-hidden, tabindex -1) so real users never fill it.
					 *      Volume bots fill every field including this one; the
					 *      server rejects any submission where it's non-empty.
					 *      The name 'website_url' is what 90%+ of dumb bots
					 *      reflexively probe for; using an obvious name is the
					 *      whole point.
					 */ ?>
					<input type="hidden" name="emifree_ts" value="<?php echo esc_attr( time() ); ?>">
					<?php /*
					 * Server-rendered timestamp, in the SERVER's clock and
					 * never touched by JavaScript.
					 *
					 * The server-side antispam needs a clock it controls:
					 * emifree_ts holds the VISITOR's clock (contact.js
					 * rewrites it on page load so it measures how long the
					 * page has been open), and production's server clock
					 * runs ~30 s behind real time. Comparing the two made
					 * honest submissions look like they had been sent
					 * instantly, and the form rejected every visitor who
					 * submitted within ~30 s of the page loading. This
					 * field is the one the "was the form on screen long
					 * enough" check runs on — see
					 * emifree_contact_antispam_core() in inc/atomic-form.php.
					 */ ?>
					<input type="hidden" name="emifree_ts_ssr" value="<?php echo esc_attr( time() ); ?>">
					<input
						type="text"
						name="website_url"
						tabindex="-1"
						autocomplete="off"
						aria-hidden="true"
						style="position: absolute; left: -9999px; width: 1px; height: 1px; overflow: hidden;"
					>

					<?php /*
					 * Product-of-interest tag, populated by contact.js when
					 * the visitor clicks a product-section "Request Quote"
					 * CTA. The slug (e.g. "mechanical") is whitelisted
					 * server-side in emifree_handle_contact_submit(); the
					 * label (e.g. "Mechanical Filtration") is human input
					 * from the same data-emifree-inquiry-label attribute,
					 * sanitized + length-capped before embedding in the
					 * email subject line.
					 */ ?>
					<input type="hidden" name="product" value="">
					<input type="hidden" name="product_label" value="">

					<?php /* Name */ ?>
					<div>
						<label for="emifree-contact-name" class="sr-only"><?php echo esc_html( $emifree_contact_form_strings['name_label'] ); ?></label>
						<input
							type="text"
							name="name"
							id="emifree-contact-name"
							required
							minlength="2"
							autocomplete="name"
							placeholder="<?php echo esc_attr( $emifree_contact_form_strings['name_placeholder'] ); ?>"
							data-emifree-contact-field="name"
							class="emifree-contact-input w-full px-4 py-4 border-2 rounded-xl focus:outline-none focus:ring-0 transition-all duration-200 border-slate-200 focus:border-blue-500"
						>
						<p data-emifree-contact-error="name" class="hidden text-red-500 border-red-300 text-sm mt-2"></p>
					</div>

					<?php /* Email */ ?>
					<div>
						<label for="emifree-contact-email" class="sr-only"><?php echo esc_html( $emifree_contact_form_strings['email_label'] ); ?></label>
						<input
							type="email"
							name="email"
							id="emifree-contact-email"
							required
							autocomplete="email"
							inputmode="email"
							placeholder="<?php echo esc_attr( $emifree_contact_form_strings['email_placeholder'] ); ?>"
							data-emifree-contact-field="email"
							class="emifree-contact-input w-full px-4 py-4 border-2 rounded-xl focus:outline-none focus:ring-0 transition-all duration-200 border-slate-200 focus:border-blue-500"
						>
						<p data-emifree-contact-error="email" class="hidden text-red-500 text-sm mt-2"></p>
					</div>

					<?php /* Company */ ?>
					<div>
						<label for="emifree-contact-company" class="sr-only"><?php echo esc_html( $emifree_contact_form_strings['company_label'] ); ?></label>
						<input
							type="text"
							name="company"
							id="emifree-contact-company"
							required
							minlength="2"
							autocomplete="organization"
							placeholder="<?php echo esc_attr( $emifree_contact_form_strings['company_placeholder'] ); ?>"
							data-emifree-contact-field="company"
							class="emifree-contact-input w-full px-4 py-4 border-2 rounded-xl focus:outline-none focus:ring-0 transition-all duration-200 border-slate-200 focus:border-blue-500"
						>
						<p data-emifree-contact-error="company" class="hidden text-red-500 text-sm mt-2"></p>
					</div>

					<?php /* Message */ ?>
					<div>
						<label for="emifree-contact-message" class="sr-only"><?php echo esc_html( $emifree_contact_form_strings['message_label'] ); ?></label>
						<textarea
							name="message"
							id="emifree-contact-message"
							required
							minlength="10"
							rows="5"
							placeholder="<?php echo esc_attr( $emifree_contact_form_strings['message_placeholder'] ); ?>"
							data-emifree-contact-field="message"
							class="emifree-contact-input w-full px-4 py-4 border-2 rounded-xl focus:outline-none focus:ring-0 transition-all duration-200 border-slate-200 focus:border-blue-500 resize-y"
						></textarea>
						<p data-emifree-contact-error="message" class="hidden text-red-500 text-sm mt-2"></p>
					</div>

					<?php /* Submit button */ ?>
					<button
						type="submit"
						id="emifree-contact-submit"
						class="w-full text-white py-4 rounded-xl font-semibold text-lg hover:shadow-xl transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2"
						style="background: linear-gradient(90deg, #1d4ed8 0%, #06b6d4 100%); box-shadow: 0 10px 25px rgba(6, 182, 212, 0.25);"
					>
						<span data-emifree-contact-submit-label><?php echo esc_html( $emifree_contact_form_strings['submit_label'] ); ?></span>
						<svg
							data-emifree-contact-submit-icon-idle
							class="w-5 h-5"
							fill="none"
							stroke="currentColor"
							stroke-width="2"
							stroke-linecap="round"
							stroke-linejoin="round"
							viewBox="0 0 24 24"
							aria-hidden="true"
						>
							<?php echo $emifree_contact_icons['send']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, SVG markup, controlled. ?>
						</svg>
						<svg
							data-emifree-contact-submit-icon-loading
							class="hidden w-5 h-5 animate-spin"
							fill="none"
							stroke="currentColor"
							stroke-width="2"
							stroke-linecap="round"
							stroke-linejoin="round"
							viewBox="0 0 24 24"
							aria-hidden="true"
						>
							<?php echo $emifree_contact_icons['loader']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, SVG markup, controlled. ?>
						</svg>
					</button>
				</form>
