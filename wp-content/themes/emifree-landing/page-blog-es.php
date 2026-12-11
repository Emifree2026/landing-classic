<?php
/**
 * Page template (Spanish): /es/blog/.
 *
 * Hard-coded translation of page-blog-de.php. Renders the Spanish blog
 * index with per-page SEO + JSON-LD Blog schema in Spanish.
 *
 * The emifree_seo_page_with_breadcrumb() helper in inc/seo.php is
 * language-agnostic; the Spanish strings are simply passed as
 * parameters here.
 *
 * Post feed = emifree_get_all_blog_posts_merged('es', $emifree_es_posts)
 * (legacy ES array + any ES CPT entries appended, slug-keyed, deduped).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/knowledge.php';

// Local ES posts metadata. Sourced from emifree_blog_posts_es() in
// inc/knowledge.php, full-shape (title, hero_image, category, etc.)
// so the merged-feed normalizer produces non-empty cards.
$emifree_es_posts = function_exists( 'emifree_blog_posts_es' )
	? emifree_blog_posts_es()
	: array();

/**
 * Per-page SEO + Blog schema (Spanish edition).
 *
 * Mirrors emifree_blog_seo() in page-blog.php but with Spanish strings
 * + Spanish author/publisher references. Uses the same
 * emifree_seo_page_with_breadcrumb() helper as the EN/DE editions, so
 * the page also carries a BreadcrumbList and the es/en/de hreflang
 * cluster.
 *
 * Iterates the merged ES feed (legacy + CPT) so any newly-published
 * ES CPT entry shows up automatically.
 */
$emifree_blog_index_posts_es = function_exists( 'emifree_get_all_blog_posts_merged' )
	? emifree_get_all_blog_posts_merged( 'es', $emifree_es_posts )
	: $emifree_es_posts;

$emifree_blog_post_entries_es = array();
foreach ( $emifree_blog_index_posts_es as $emifree_slug => $emifree_p ) {
	$emifree_date   = isset( $emifree_p['date'] ) ? $emifree_p['date'] : '';
	$emifree_author = isset( $emifree_p['author'] ) ? $emifree_p['author'] : '';

	/*
	 * El normalizador del feed combinado (emifree_normalize_post_for_card)
	 * descarta el campo `author` de las entradas heredadas, de modo que el
	 * autor se recupera primero del array ES y solo después se consulta el
	 * CPT. Sin este fallback el JSON-LD del blog ES saldría sin entradas.
	 */
	if ( '' === $emifree_author && isset( $emifree_es_posts[ $emifree_slug ]['author'] ) ) {
		$emifree_author = (string) $emifree_es_posts[ $emifree_slug ]['author'];
	}
	if ( '' === $emifree_date && isset( $emifree_es_posts[ $emifree_slug ]['date'] ) ) {
		$emifree_date = (string) $emifree_es_posts[ $emifree_slug ]['date'];
	}

	if ( '' === $emifree_date || '' === $emifree_author ) {
		$emifree_cpt_lookup = emifree_query_cpt_blog_post_by_slug( $emifree_slug );
		if ( $emifree_cpt_lookup ) {
			if ( '' === $emifree_date ) {
				$emifree_date = mysql2date( 'Y-m-d', $emifree_cpt_lookup->post_date );
			}
			if ( '' === $emifree_author ) {
				$emifree_author = get_the_author_meta( 'display_name', $emifree_cpt_lookup->post_author );
				if ( ! $emifree_author ) {
					$emifree_author = 'Emifree Team';
				}
			}
		}
	}
	if ( '' === $emifree_date || '' === $emifree_author ) {
		continue;
	}
	$emifree_blog_post_entries_es[] = array(
		'@type'         => 'BlogPosting',
		'headline'      => $emifree_p['title'],
		'url'           => home_url( '/es/blog/' . $emifree_slug . '/' ),
		'datePublished' => $emifree_date,
		'inLanguage'    => 'es-ES',
		'author'        => array(
			'@type'    => 'Person',
			'name'     => $emifree_author,
			'worksFor' => array(
				'@type' => 'Organization',
				'name'  => 'Emifree GmbH',
			),
		),
	);
}

$emifree_url_es = home_url( '/es/blog/' );

emifree_seo_page_with_breadcrumb(
	'Blog de ingeniería de Emifree: claves sobre la filtración de aire industrial',
	'Guías técnicas y experiencias prácticas sobre la filtración industrial de niebla de aceite, la calidad del aire en CNC, la separación mecánica y electrostática y el cumplimiento normativo europeo. Del equipo de ingeniería de Emifree.',
	$emifree_url_es,
	'emifree-blog-schema-es',
	array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Blog',
		'name'        => 'Blog de ingeniería de Emifree',
		'description' => 'Guías técnicas y experiencias prácticas sobre la filtración industrial de niebla de aceite del equipo de ingeniería de Emifree.',
		'url'         => $emifree_url_es,
		'inLanguage'  => 'es-ES',
		'publisher'   => array(
			'@type' => 'Organization',
			'name'  => 'Emifree GmbH',
			'url'   => home_url(),
		),
		'blogPost'    => $emifree_blog_post_entries_es,
	),
	array(
		array( 'name' => 'Inicio', 'url' => home_url( '/es/' ) ),
		array( 'name' => 'Blog',   'url' => $emifree_url_es ),
	),
	array(
		'es'        => $emifree_url_es,
		'en'        => home_url( '/blog' ),
		'de'        => home_url( '/de/blog' ),
		'x-default' => home_url( '/blog' ),
	)
);

get_header();

require_once get_template_directory() . '/template-parts/page-blog-index-es.php';

get_footer();
