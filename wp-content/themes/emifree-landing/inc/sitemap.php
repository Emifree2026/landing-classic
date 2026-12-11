<?php
/**
 * Emifree Theme, virtual /sitemap.xml.
 *
 * Five pieces:
 *   1. Disable WP core sitemap (wp_sitemaps_enabled filter). Without
 *      this, WP 5.5+ serves /wp-sitemap.xml + per-type /wp-sitemap-*-
 *      *.xml in parallel, two competing sitemap surfaces would
 *      confuse GSC + Bing WMT. The disable is the user's call (per
 *      Phase 3 clarification).
 *   2. Rewrite rule + query var, registered at 'top' priority. Same
 *      pattern as inc/robots.php.
 *   3. template_redirect handler at priority 20 that prints the XML
 *      and exits. The X-Robots-Tag: noindex header is defensive so
 *      even if a crawler tried to index the sitemap itself, it would
 *      be told not to. The Cache-Control header is a courtesy for
 *      humans hitting /sitemap.xml directly in a browser.
 *   4. emifree_get_sitemap_xml() transient-cached wrapper (key
 *      emifree_sitemap_xml_v1, TTL HOUR_IN_SECONDS). Crawlers that
 *      bypass HTTP cache still benefit from the server-side cache.
 *   5. emifree_build_sitemap_xml() that enumerates every URL the
 *      site serves: 10 static (homepages, legal pages, blog indexes)
 *      plus 2 per blog post (EN + DE). The merged feed in
 *      inc/knowledge.php (emifree_get_all_blog_posts_merged) is the
 *      canonical source, it already merges legacy PHP-array posts
 *      with CPT entries and filters by language.
 *
 * Cache invalidation hooks (save_post_blog_post, before_delete_post,
 * wp_trash_post, untrash_post) all call delete_transient on the
 * sitemap cache key. This means a freshly-published post appears in
 * the sitemap on the next request, no 1-hour stale window.
 *
 * Single sitemap (no /sitemap_index.xml) is correct for this site:
 * the spec allows up to 50,000 URLs / 50 MB per sitemap; the
 * Emifree site projects under 200 URLs for the foreseeable future.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// 1. Disable WP core sitemap so /sitemap.xml is the single canonical
//    source. Without this, /wp-sitemap.xml + the per-type split files
//    would also be served, confusing for GSC + Bing WMT submissions.
add_filter( 'wp_sitemaps_enabled', '__return_false' );

// 2. Rewrite rule + query var.
function emifree_register_sitemap_route() {
	// /sitemap.xml and /sitemap.xml/ both resolve. The trailing-slash
	// form is what WordPress's permalink redirect appends when the
	// canonical bare URL is fetched; without this the sitemap returns
	// a 301 on every Bing WMT / GSC / IndexNow fetch, which is wasted
	// round-trips and breaks tools that don't follow redirects.
	add_rewrite_rule(
		'^sitemap\.xml/?$',
		'index.php?emifree_sitemap=1',
		'top'
	);
}
add_action( 'init', 'emifree_register_sitemap_route' );

function emifree_register_sitemap_query_var( $vars ) {
	$vars[] = 'emifree_sitemap';
	return $vars;
}
add_filter( 'query_vars', 'emifree_register_sitemap_query_var' );

// 3. Handler. Returns early unless the request carries the
//    emifree_sitemap query var, so it's safe to leave hooked.
//
//    The fallback path check matters: /sitemap.xml is a VIRTUAL route,
//    so it only resolves while the rewrite rule is present in
//    wp_options (rewrite_rules). If those rules are ever flushed away
//    or the DB is restored from a copy taken before the rule existed,
//    the request falls through to WordPress's own 404 and the crawler
//    is handed the theme's HTML error page — which is exactly what an
//    SEO audit reports as "your sitemap appears to be an HTML page".
//    Matching the request path directly means the sitemap survives
//    that class of failure.
function emifree_serve_sitemap_xml() {
	if ( ! get_query_var( 'emifree_sitemap' ) && ! emifree_sitemap_request_path_matches() ) {
		return;
	}
	nocache_headers();
	header( 'Content-Type: application/xml; charset=utf-8' );
	header( 'X-Robots-Tag: noindex' );
	header( 'Cache-Control: public, max-age=300, s-maxage=300, must-revalidate' );
	echo emifree_get_sitemap_xml(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, generated XML, every value escaped via esc_xml() below.
	exit;
}
add_action( 'template_redirect', 'emifree_serve_sitemap_xml', 20 );

/**
 * True when the current request path is the sitemap path, regardless of
 * whether the rewrite rule fired.
 *
 * Subpath-aware: the home subpath (e.g. /wordpress on a subpath
 * install) is stripped before the match, so /wordpress/sitemap.xml
 * matches as well as /sitemap.xml.
 *
 * @return bool
 */
function emifree_sitemap_request_path_matches() {
	if ( ! isset( $_SERVER['REQUEST_URI'] ) ) {
		return false;
	}

	$emifree_uri = (string) parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
	if ( '' === $emifree_uri ) {
		return false;
	}

	if ( function_exists( 'emifree_home_subpath' ) ) {
		$emifree_home = emifree_home_subpath();
		if ( '' !== $emifree_home && 0 === strpos( $emifree_uri, $emifree_home ) ) {
			$emifree_uri = substr( $emifree_uri, strlen( $emifree_home ) );
		}
	}

	return (bool) preg_match( '#^/sitemap\.xml/?$#', $emifree_uri );
}

// 4. Transient-cached wrapper.
function emifree_get_sitemap_xml() {
	// v5: the URL set changed (product lines + HEPA guide added, the
	// transient lives in wp_options so it SURVIVES a theme deploy —
	// without bumping the key the old sitemap would keep serving for
	// up to an hour after the deploy).
	$emifree_cache_keys = emifree_sitemap_cache_keys();
	$emifree_cache_key  = $emifree_cache_keys[0];

	$emifree_cached = get_transient( $emifree_cache_key );
	if ( false !== $emifree_cached ) {
		return $emifree_cached;
	}
	$emifree_xml = emifree_build_sitemap_xml();
	set_transient( $emifree_cache_key, $emifree_xml, HOUR_IN_SECONDS );
	return $emifree_xml;
}

// 5. Build the full XML document.
function emifree_build_sitemap_xml() {
	$emifree_urls = array_merge(
		emifree_collect_sitemap_static_urls(),
		emifree_collect_sitemap_knowledge_subsection_urls(),
		emifree_collect_sitemap_product_urls(),
		emifree_collect_sitemap_blog_post_urls()
	);

	$emifree_lines   = array();
	$emifree_lines[] = '<?xml version="1.0" encoding="UTF-8"?>';
	$emifree_lines[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"';
	$emifree_lines[] = '        xmlns:xhtml="http://www.w3.org/1999/xhtml">';

	foreach ( $emifree_urls as $emifree_url ) {
		$emifree_lines[] = '  <url>';
		$emifree_lines[] = '    <loc>' . emifree_xml_escape_url( $emifree_url['loc'] ) . '</loc>';
		if ( ! empty( $emifree_url['lastmod'] ) ) {
			$emifree_lines[] = '    <lastmod>' . emifree_xml_escape( $emifree_url['lastmod'] ) . '</lastmod>';
		}
		if ( ! empty( $emifree_url['changefreq'] ) ) {
			$emifree_lines[] = '    <changefreq>' . emifree_xml_escape( $emifree_url['changefreq'] ) . '</changefreq>';
		}
		if ( isset( $emifree_url['priority'] ) ) {
			$emifree_lines[] = '    <priority>' . emifree_xml_escape( (string) $emifree_url['priority'] ) . '</priority>';
		}
		// hreflang alternates, emitted as <xhtml:link> per URL so
		// Google can pair EN/DE siblings without a separate file.
		if ( ! empty( $emifree_url['hreflang'] ) ) {
			foreach ( $emifree_url['hreflang'] as $emifree_lang_code => $emifree_lang_url ) {
				$emifree_lines[] = '    <xhtml:link rel="alternate" hreflang="' . emifree_xml_escape( $emifree_lang_code ) . '" href="' . emifree_xml_escape_url( $emifree_lang_url ) . '"/>';
			}
		}
		$emifree_lines[] = '  </url>';
	}

	$emifree_lines[] = '</urlset>';

	return implode( "\n", $emifree_lines ) . "\n";
}

/**
 * Static URL set, homepages, legal pages, blog indexes.
 * 10 entries. lastmod is the sitemap build time (these pages change
 * rarely; the 1-hour transient + cache-bust on save_post covers any
 * real change).
 */
function emifree_collect_sitemap_static_urls() {
	$emifree_now = mysql2date( 'c', current_time( 'mysql', true ) );

	return array(
		array(
			'loc'        => home_url( '/en/' ),
			'lastmod'    => $emifree_now,
			'changefreq' => 'daily',
			'priority'   => '1.0',
		),
		array(
			'loc'        => home_url( '/de/' ),
			'lastmod'    => $emifree_now,
			'changefreq' => 'daily',
			'priority'   => '1.0',
		),
		array(
			'loc'        => home_url( '/es/' ),
			'lastmod'    => $emifree_now,
			'changefreq' => 'daily',
			'priority'   => '1.0',
		),
		array(
			'loc'        => home_url( '/es/conocimiento/' ),
			'lastmod'    => $emifree_now,
			'changefreq' => 'weekly',
			'priority'   => '0.9',
		),
		array(
			'loc'        => home_url( '/es/conocimiento/calculadora-perdida-presion/' ),
			'lastmod'    => $emifree_now,
			'changefreq' => 'weekly',
			'priority'   => '1.0',
		),
		array(
			'loc'        => home_url( '/es/conocimiento/calculadora-conductos/' ),
			'lastmod'    => $emifree_now,
			'changefreq' => 'monthly',
			'priority'   => '0.9',
		),
		// --- Knowledge hub + tools ---
		// Added 2026-08-25 with the air-pressure-loss URL change. The
		// hub and tool pages are the highest-priority non-homepage
		// URLs on the site, they're the targets of every Tier A/B
		// SEO edit, so they sit at 0.9 / 1.0 respectively.
		array(
			'loc'        => home_url( '/en/knowledge/' ),
			'lastmod'    => $emifree_now,
			'changefreq' => 'weekly',
			'priority'   => '0.9',
		),
		array(
			'loc'        => home_url( '/de/wissen/' ),
			'lastmod'    => $emifree_now,
			'changefreq' => 'weekly',
			'priority'   => '0.9',
		),
		array(
			'loc'        => home_url( '/air-pressure-loss-calculator/' ),
			'lastmod'    => $emifree_now,
			'changefreq' => 'weekly',
			'priority'   => '1.0',
		),
		array(
			'loc'        => home_url( '/de/luftdruckverlust-rechner/' ),
			'lastmod'    => $emifree_now,
			'changefreq' => 'weekly',
			'priority'   => '1.0',
		),
		array(
			'loc'        => home_url( '/en/knowledge/ductulator/' ),
			'lastmod'    => $emifree_now,
			'changefreq' => 'monthly',
			'priority'   => '0.9',
		),
		array(
			'loc'        => home_url( '/de/wissen/ductulator/' ),
			'lastmod'    => $emifree_now,
			'changefreq' => 'monthly',
			'priority'   => '0.9',
		),
		array(
			'loc'        => home_url( '/impressum/' ),
			'lastmod'    => $emifree_now,
			'changefreq' => 'monthly',
			'priority'   => '0.5',
		),
		array(
			'loc'        => home_url( '/privacy/' ),
			'lastmod'    => $emifree_now,
			'changefreq' => 'monthly',
			'priority'   => '0.5',
		),
		array(
			'loc'        => home_url( '/terms/' ),
			'lastmod'    => $emifree_now,
			'changefreq' => 'monthly',
			'priority'   => '0.5',
		),
		array(
			'loc'        => home_url( '/de/impressum/' ),
			'lastmod'    => $emifree_now,
			'changefreq' => 'monthly',
			'priority'   => '0.5',
		),
		array(
			'loc'        => home_url( '/de/datenschutz/' ),
			'lastmod'    => $emifree_now,
			'changefreq' => 'monthly',
			'priority'   => '0.5',
		),
		array(
			'loc'        => home_url( '/de/agb/' ),
			'lastmod'    => $emifree_now,
			'changefreq' => 'monthly',
			'priority'   => '0.5',
		),
		array(
			'loc'        => home_url( '/es/aviso-legal/' ),
			'lastmod'    => $emifree_now,
			'changefreq' => 'monthly',
			'priority'   => '0.5',
		),
		array(
			'loc'        => home_url( '/es/privacidad/' ),
			'lastmod'    => $emifree_now,
			'changefreq' => 'monthly',
			'priority'   => '0.5',
		),
		array(
			'loc'        => home_url( '/es/terminos/' ),
			'lastmod'    => $emifree_now,
			'changefreq' => 'monthly',
			'priority'   => '0.5',
		),
		array(
			'loc'        => home_url( '/blog/' ),
			'lastmod'    => $emifree_now,
			'changefreq' => 'daily',
			'priority'   => '0.9',
		),
		array(
			'loc'        => home_url( '/de/blog/' ),
			'lastmod'    => $emifree_now,
			'changefreq' => 'daily',
			'priority'   => '0.9',
		),
		array(
			'loc'        => home_url( '/es/blog/' ),
			'lastmod'    => $emifree_now,
			'changefreq' => 'daily',
			'priority'   => '0.9',
		),
	);
}

/**
 * Knowledge sub-page URL set.
 *
 * Each Knowledge hub tab (Industry Insights, About Us, Downloads,
 * Free Tools) now has its own crawlable URL on both EN and DE paths.
 * Previously the tabs were JS-driven panels on /en/knowledge/, which
 * conflated all four topics under one URL and split no SEO signal
 * between them.
 *
 * 8 <url> blocks emitted here, paired by hreflang like the blog
 * posts. Priority sits one notch below the blog posts (0.7) because
 * the sub-pages are mostly navigational, but their content is
 * substantial (intro paragraphs + section + cross-links) and they
 * rank for the umbrella terms.
 */
function emifree_collect_sitemap_knowledge_subsection_urls() {
	$emifree_now = mysql2date( 'c', current_time( 'mysql', true ) );

	$emifree_pairs = array(
		'insights'  => array(
			'en' => home_url( '/en/knowledge/insights/' ),
			'de' => home_url( '/de/wissen/insights/' ),
			'es' => home_url( '/es/conocimiento/perspectivas/' ),
		),
		'about'     => array(
			'en' => home_url( '/en/knowledge/about/' ),
			'de' => home_url( '/de/wissen/ueber-uns/' ),
			'es' => home_url( '/es/conocimiento/sobre-nosotros/' ),
		),
		'downloads' => array(
			'en' => home_url( '/en/knowledge/downloads/' ),
			'de' => home_url( '/de/wissen/downloads/' ),
			'es' => home_url( '/es/conocimiento/descargas/' ),
		),
		'tools'     => array(
			'en' => home_url( '/en/knowledge/tools/' ),
			'de' => home_url( '/de/wissen/tools/' ),
			'es' => home_url( '/es/conocimiento/calculadoras/' ),
		),
		// HEPA guide, added 2026-11-18. The route lives in
		// functions.php's knowledge rewrite rules and the page is linked
		// from the Technology section and from the PM10/PM2.5 article,
		// but it was absent from the sitemap — an SEO audit against
		// that URL flagged it as an unrecognised page.
		'hepa'      => array(
			'en' => home_url( '/en/knowledge/hepa-filters-cnc-industrial-workshops/' ),
			'de' => home_url( '/de/wissen/hepa-filter-cnc-industrielle-werkstaetten/' ),
			'es' => home_url( '/es/conocimiento/filtros-hepa-cnc-talleres-industriales/' ),
		),
	);

	$emifree_urls = array();
	foreach ( $emifree_pairs as $emifree_pair ) {
		$emifree_hreflang = array(
			'en' => $emifree_pair['en'],
			'de' => $emifree_pair['de'],
			'es' => $emifree_pair['es'],
		);
		$emifree_urls[]   = array(
			'loc'        => $emifree_pair['en'],
			'lastmod'    => $emifree_now,
			'changefreq' => 'weekly',
			'priority'   => '0.7',
			'hreflang'   => $emifree_hreflang,
		);
		$emifree_urls[] = array(
			'loc'        => $emifree_pair['de'],
			'lastmod'    => $emifree_now,
			'changefreq' => 'weekly',
			'priority'   => '0.7',
			'hreflang'   => $emifree_hreflang,
		);
		$emifree_urls[] = array(
			'loc'        => $emifree_pair['es'],
			'lastmod'    => $emifree_now,
			'changefreq' => 'weekly',
			'priority'   => '0.7',
			'hreflang'   => $emifree_hreflang,
		);
	}

	return $emifree_urls;
}

/**
 * Product URL set, derived from the route table.
 *
 * The three product lines are registered as virtual routes in
 * inc/products-page-routes.php, and THAT table is the single source of
 * truth for their URLs. The sitemap used to keep its own hardcoded copy
 * of the six product URLs, which had silently drifted out of the file —
 * every product page was missing from the sitemap even though it is the
 * highest-value commercial URL on the site and the target of every CTA.
 *
 * Reading the route table directly means a new product line appears in
 * the sitemap the moment its route is added, with no second place to
 * remember to update.
 *
 * EN and DE entries of the same line are paired through the shared
 * `templates` list (the mechanical line routes to
 * page-products-mechanical*.php in both languages, the electrostatic line
 * to page-products-electrostatic*.php, and so on).
 *
 * 6 <url> blocks emitted here, paired by hreflang like the blog posts.
 * Priority 0.9 — the same tier as the Knowledge hub, because these are
 * the pages the site sells on.
 */
function emifree_collect_sitemap_product_urls() {
	if ( ! function_exists( 'emifree_get_product_virtual_routes' ) ) {
		return array();
	}

	$emifree_now = mysql2date( 'c', current_time( 'mysql', true ) );

	// Group the route table by product line.
	$emifree_lines = array();
	foreach ( emifree_get_product_virtual_routes() as $emifree_route ) {
		if ( empty( $emifree_route['pattern'] ) || empty( $emifree_route['language'] ) ) {
			continue;
		}

		// '^en/products/mechanical/?$' -> 'en/products/mechanical'.
		$emifree_path = (string) $emifree_route['pattern'];
		$emifree_path = substr( $emifree_path, 0, -3 );
		$emifree_path = ltrim( $emifree_path, '^' );
		$emifree_path = trim( $emifree_path, '/' );

		$emifree_key = implode( '|', (array) ( isset( $emifree_route['templates'] ) ? $emifree_route['templates'] : array() ) );
		if ( ! isset( $emifree_lines[ $emifree_key ] ) ) {
			$emifree_lines[ $emifree_key ] = array( 'en' => '', 'de' => '', 'es' => '' );
		}

		$emifree_lang = in_array( $emifree_route['language'], array( 'en', 'de', 'es' ), true )
			? $emifree_route['language']
			: 'en';
		$emifree_lines[ $emifree_key ][ $emifree_lang ] = home_url( '/' . $emifree_path . '/' );
	}

	$emifree_urls = array();
	foreach ( $emifree_lines as $emifree_line ) {
		// A half-paired line (one language missing) would emit a
		// self-referencing hreflang alternate, so skip it.
		if ( '' === $emifree_line['en'] || '' === $emifree_line['de'] || '' === $emifree_line['es'] ) {
			continue;
		}

		$emifree_hreflang = array(
			'en' => $emifree_line['en'],
			'de' => $emifree_line['de'],
			'es' => $emifree_line['es'],
		);

		foreach ( array( 'en', 'de', 'es' ) as $emifree_lang ) {
			$emifree_urls[] = array(
				'loc'        => $emifree_line[ $emifree_lang ],
				'lastmod'    => $emifree_now,
				'changefreq' => 'weekly',
				'priority'   => '0.9',
				'hreflang'   => $emifree_hreflang,
			);
		}
	}

	return $emifree_urls;
}

/**
 * Dynamic URL set, blog posts, language-paired.
 *
 * For each entry returned by emifree_get_all_blog_posts_merged('en'),
 * emit a <url> block for /blog/{slug}/, plus one for /de/blog/{slug}/
 * ONLY when the German article actually exists.
 *
 * Slug parity (emifree_mirror_slug_to_sibling() in inc/cpt-blog.php)
 * keeps the two languages on the same slug, but it does not create the
 * German article: the DE twin of a legacy EN post lives in the
 * blog_post CPT, and if those rows are absent the DE URL 404s. The
 * sitemap must never advertise a URL that 404s, so the German block is
 * emitted conditionally — see emifree_sitemap_de_sibling_exists().
 *
 * When both exist, the two <url> blocks carry the same pair of
 * hreflang alternates — one self, one alternate, which is what Google
 * wants for paired locales.
 *
 * lastmod source:
 *   - CPT entries: post_modified_gmt (ISO 8601).
 *   - Legacy entries (from emifree_blog_posts()): the 'date' field
 *     cast to midnight ISO 8601, legacy posts are frozen content.
 */
function emifree_collect_sitemap_blog_post_urls() {
	// The merged feed + normalizer live in inc/knowledge.php. functions.php
	// doesn't load it globally, it loads on demand from page-blog*.php
	// shims. The sitemap endpoint never hits those shims, so require
	// knowledge.php here to make sure emifree_get_all_blog_posts_merged()
	// and emifree_normalize_post_for_card() exist.
	if ( ! function_exists( 'emifree_get_all_blog_posts_merged' ) ) {
		$emifree_knowledge_path = get_template_directory() . '/inc/knowledge.php';
		if ( file_exists( $emifree_knowledge_path ) ) {
			require_once $emifree_knowledge_path;
		}
	}

	if ( ! function_exists( 'emifree_get_all_blog_posts_merged' ) ) {
		return array();
	}

	$emifree_merged = emifree_get_all_blog_posts_merged( 'en' );
	$emifree_urls   = array();

	foreach ( $emifree_merged as $emifree_slug => $emifree_post ) {
		// Resolve lastmod, prefer modified_gmt (set on CPT entries
		// via emifree_cpt_to_array_shape in inc/knowledge.php),
		// fall back to the legacy 'date' field.
		$emifree_lastmod = '';
		if ( ! empty( $emifree_post['modified_gmt'] ) ) {
			$emifree_lastmod = mysql2date( 'c', $emifree_post['modified_gmt'] );
		} elseif ( ! empty( $emifree_post['date'] ) ) {
			$emifree_lastmod = $emifree_post['date'] . 'T00:00:00+00:00';
		}

		$emifree_en_url = home_url( '/blog/' . $emifree_slug . '/' );
		$emifree_de_url = home_url( '/de/blog/' . $emifree_slug . '/' );
		$emifree_es_url = home_url( '/es/blog/' . $emifree_slug . '/' );

		// Only advertise the German URL when the German article
		// actually exists. The two language versions of a post are
		// separate records — the DE twin of a legacy EN post lives in
		// the blog_post CPT, not in the legacy array — so slug parity
		// alone does not guarantee that /de/blog/{slug}/ resolves.
		// Emitting it unconditionally is how three dead DE URLs ended
		// up in the sitemap, which Google then crawled and reported as
		// "Not found (404)".
		$emifree_de_exists = emifree_sitemap_de_sibling_exists( $emifree_slug );

		// Both EN and DE <url> blocks carry the same hreflang pair.
		// With no German sibling there is no alternate to point at, so
		// the pair collapses to the self reference alone.
		$emifree_hreflang = array( 'en' => $emifree_en_url );
		if ( $emifree_de_exists ) {
			$emifree_hreflang['de'] = $emifree_de_url;
		}

		// The Spanish article exists only when its translated body file
		// is on disk (data/posts/{slug}-es.php) — same rule as the
		// German sibling, so the sitemap never advertises a URL that
		// 404s.
		$emifree_es_exists = emifree_sitemap_es_sibling_exists( $emifree_slug );
		if ( $emifree_es_exists ) {
			$emifree_hreflang['es'] = $emifree_es_url;
		}

		$emifree_urls[] = array(
			'loc'        => $emifree_en_url,
			'lastmod'    => $emifree_lastmod,
			'changefreq' => 'weekly',
			'priority'   => '0.8',
			'hreflang'   => $emifree_hreflang,
		);

		if ( $emifree_de_exists ) {
			$emifree_urls[] = array(
				'loc'        => $emifree_de_url,
				'lastmod'    => $emifree_lastmod,
				'changefreq' => 'weekly',
				'priority'   => '0.8',
				'hreflang'   => $emifree_hreflang,
			);
		}

		if ( $emifree_es_exists ) {
			$emifree_urls[] = array(
				'loc'        => $emifree_es_url,
				'lastmod'    => $emifree_lastmod,
				'changefreq' => 'weekly',
				'priority'   => '0.8',
				'hreflang'   => $emifree_hreflang,
			);
		}
	}

	return $emifree_urls;
}

/**
 * True when the Spanish sibling of a blog post exists and will render.
 *
 * The Spanish articles live in data/posts/{slug}-es.php (the translated
 * body) and are described by emifree_blog_posts_es(). A blog_post CPT
 * entry with emifree_language = 'es' would also count, but no Spanish
 * CPT rows exist yet.
 *
 * @param string $slug Post slug (shared across languages).
 * @return bool
 */
function emifree_sitemap_es_sibling_exists( $slug ) {
	$emifree_body = get_template_directory() . '/data/posts/' . $slug . '-es.php';
	if ( file_exists( $emifree_body ) ) {
		return true;
	}

	if ( function_exists( 'emifree_blog_posts_es' ) ) {
		$emifree_es_posts = emifree_blog_posts_es();
		if ( isset( $emifree_es_posts[ $slug ] ) ) {
			return true;
		}
	}

	return false;
}

/**
 * True when the German sibling of a blog post exists and will render.
 *
 * Two places can hold it:
 *   - the legacy German metadata array in inc/knowledge.php
 *     (emifree_blog_posts_de()), for the posts that predate the CPT;
 *   - a published blog_post CPT entry with emifree_language = 'de',
 *     which is where the German counterparts of the EN pillar cluster
 *     live (see seed/de-air-pressure-loss-cluster.sql).
 *
 * @param string $slug Post slug (shared across languages).
 * @return bool
 */
function emifree_sitemap_de_sibling_exists( $slug ) {
	if ( function_exists( 'emifree_blog_posts_de' ) ) {
		$emifree_de_posts = emifree_blog_posts_de();
		if ( isset( $emifree_de_posts[ $slug ] ) ) {
			return true;
		}
	}

	if ( function_exists( 'emifree_query_cpt_blog_post_by_slug' ) ) {
		return (bool) emifree_query_cpt_blog_post_by_slug( $slug, 'de' );
	}

	return false;
}

/**
 * XML-escape a string for use inside element text. WP 6.1+ ships a
 * global esc_xml() in wp-includes/formatting.php, use it where
 * available, fall back to a manual escape on older installs. The
 * fallback only handles the five XML predefined entities, which is
 * all that's required by the sitemap spec.
 */
function emifree_xml_escape( $emifree_value ) {
	if ( function_exists( '\\esc_xml' ) ) {
		return \esc_xml( $emifree_value );
	}
	return htmlspecialchars( (string) $emifree_value, ENT_XML1 | ENT_QUOTES, 'UTF-8' );
}

/**
 * XML-escape a URL. Same as emifree_xml_escape(), URLs need the
 * same five XML predefined entities (especially & → &amp;) escaped.
 */
function emifree_xml_escape_url( $emifree_url ) {
	return emifree_xml_escape( (string) $emifree_url );
}

/**
 * XML-escape a URL. Same as esc_xml() but also encodes the ampersand
 * as &amp; (which is what the sitemap spec requires inside <loc>
 * and href attributes, the raw & breaks XML parsing).
 */
function esc_xml_url( $emifree_url ) {
	return esc_xml( (string) $emifree_url );
}

/**
 * Cache invalidation, bust the sitemap transient whenever a blog
 * post is published, updated, trashed, or restored. Priority 20 on
 * save_post_blog_post runs after emifree_save_blog_meta_box (priority
 * 10) so the post meta is final by the time we invalidate. The
 * generic before_delete_post / wp_trash_post / untrash_post hooks
 * carry a post_type guard so unrelated deletes don't churn the
 * transient.
 */
function emifree_invalidate_sitemap_cache( $emifree_post_id = 0 ) {
	if ( $emifree_post_id ) {
		$emifree_post = get_post( $emifree_post_id );
		if ( $emifree_post && 'blog_post' !== $emifree_post->post_type ) {
			return;
		}
	}

	// Delete EVERY key the sitemap has ever been cached under, not just
	// the current one. The key was bumped v4 -> v5 when the URL set
	// changed, and the invalidation hook still pointed at v4 — so the
	// live cache was never busted and a changed sitemap kept serving
	// for up to an hour. Listing the keys here (rather than repeating
	// one literal) keeps the next bump from reintroducing the bug.
	foreach ( emifree_sitemap_cache_keys() as $emifree_key ) {
		delete_transient( $emifree_key );
	}
}

/**
 * Every transient key the sitemap has been cached under.
 *
 * The current key carries the theme version, so ANY theme release
 * rebuilds the sitemap automatically instead of serving the previous
 * release's XML for up to an hour. That matters here: the transient
 * lives in wp_options and SURVIVES a deploy, so without the version in
 * the key, uploading 1.8.2 would have kept serving 1.8.1's cached
 * sitemap — the one still advertising the three dead German URLs.
 *
 * The un-suffixed historical keys are listed too, so an invalidation
 * also clears a cache left behind by an earlier version of the theme.
 *
 * @return string[]
 */
function emifree_sitemap_cache_keys() {
	$emifree_version = defined( 'EMIFREE_THEME_VERSION' ) ? EMIFREE_THEME_VERSION : '1';

	return array(
		'emifree_sitemap_xml_v5_' . $emifree_version,
		'emifree_sitemap_xml_v5',
		'emifree_sitemap_xml_v4',
	);
}
add_action( 'save_post_blog_post', 'emifree_invalidate_sitemap_cache', 20 );
add_action( 'before_delete_post', 'emifree_invalidate_sitemap_cache' );
add_action( 'wp_trash_post', 'emifree_invalidate_sitemap_cache' );
add_action( 'untrash_post', 'emifree_invalidate_sitemap_cache' );
