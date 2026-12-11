<?php
/**
 * i18n.php, kept as a no-op shim for the English section templates.
 *
 * The previous bilingual architecture (function guards, dispatcher,
 * emifree_call() helper) was replaced with a hard-separated approach:
 *   - English homepage (/) uses section-{name}.php + inc/{name}.php
 *   - German homepage (/de/) uses section-{name}-de.php with strings
 *     inlined directly into the template, no data loader required.
 *
 * The German data files (inc/{name}_de.php) and the German blog-cards
 * file were deleted alongside this shim. inc/i18n.php is kept so
 * existing English section templates continue to work unchanged:
 * their `emifree_require_section_data( $slug )` call still resolves to
 * inc/{slug}.php (English), never to a deleted _de file.
 *
 * If a future piece wants to delete this file too, grep for
 * emifree_require_section_data across template-parts/section-*.php
 * and replace those calls with direct `require_once` of inc/{slug}.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Load the English data file for a section. Always English; the German
 * sections are fully self-contained and don't call this helper.
 *
 * @param string $slug Section slug (e.g. 'hero', 'applications').
 */
function emifree_require_section_data( $slug ) {
	$emifree_path = get_template_directory() . '/inc/' . $slug . '.php';
	if ( file_exists( $emifree_path ) ) {
		require_once $emifree_path;
	}
}

/**
 * Legacy alias, kept for any code that still calls the old name.
 */
function emifree_require_hero_data() {
	emifree_require_section_data( 'hero' );
}

/**
 * The language of the template that is rendering right now.
 *
 * The site is a hard EN/DE fork: every German template file carries a
 * '-de.php' suffix and every English one does not. That makes the
 * TEMPLATE the authority on which language the visitor is looking at —
 * more reliable than emifree_get_lang(), which falls back to the
 * emifree_lang cookie for the routes that carry no language prefix
 * (/blog/{slug}/, /air-pressure-loss-calculator/, ...). The cookie is
 * a preference for the BARE homepage; it must not decide the language
 * of a page that has a language of its own.
 *
 * The resolved template is captured on template_include at priority 999,
 * after the route dispatchers (priority 10) have picked the file.
 *
 * @return string 'en' or 'de'.
 */
function emifree_template_lang() {
	if ( isset( $GLOBALS['emifree_template_lang'] ) ) {
		// en / de / es — the three template trees.
		return in_array( $GLOBALS['emifree_template_lang'], array( 'en', 'de', 'es' ), true )
			? $GLOBALS['emifree_template_lang']
			: 'en';
	}
	// Before template_include has run (e.g. code called earlier in the
	// request), fall back to the URL/cookie resolution.
	return function_exists( 'emifree_get_lang' ) ? emifree_get_lang() : 'en';
}

/**
 * Record the language of the template being rendered.
 *
 * @param string $template The resolved template path.
 * @return string The same template path, unchanged.
 */
function emifree_record_template_lang( $template ) {
	$emifree_base = basename( (string) $template );
	// The template suffix carries the language: page-blog-de.php is
	// German, page-blog-es.php is Spanish, everything else is English.
	if ( '-de.php' === substr( $emifree_base, -7 ) ) {
		$GLOBALS['emifree_template_lang'] = 'de';
	} elseif ( '-es.php' === substr( $emifree_base, -7 ) ) {
		$GLOBALS['emifree_template_lang'] = 'es';
	} else {
		$GLOBALS['emifree_template_lang'] = 'en';
	}
	return $template;
}
add_filter( 'template_include', 'emifree_record_template_lang', 999 );