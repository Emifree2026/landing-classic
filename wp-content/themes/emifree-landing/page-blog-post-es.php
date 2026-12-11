<?php
/**
 * Page template (Spanish): /es/blog/{slug}/.
 *
 * Hard-coded translation of page-blog-post-de.php.
 *
 * - Looks up the post by slug (the value of the emifree_blog_slug
 *   query var, populated by the ^es/blog/([^/]+)/?$ rewrite rule).
 * - Prefers a blog_post CPT entry when one exists for that slug;
 *   falls back to the legacy $emifree_es_posts PHP-array.
 * - 404s if neither resolves.
 * - Registers per-post SEO + JSON-LD BlogPosting schema via the
 *   shared emifree_register_blog_post_schema() helper in inc/seo.php
 *   (adds og:image + inLanguage + hreflang when CPT-driven).
 * - Computes the "Read next" suggestion (any post that isn't the
 *   current one, using the Spanish posts feed).
 * - Renders template-parts/page-blog-post-es.php.
 *
 * Spanish posts metadata + body data live in:
 *   data/posts/{slug}-es.php   (Spanish body HTML)
 * and in the $emifree_es_posts array declared below (Spanish
 * metadata: title, excerpt, author, date, category, etc.).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/knowledge.php';
require_once get_template_directory() . '/inc/seo.php';

// Legacy ES metadata lives in inc/knowledge.php::emifree_blog_posts_es()
// so EN + DE + ES metadata share a single source-of-truth file (the EN
// twin, emifree_blog_posts(), has lived there since the original
// refactor). Defining the data inline here would mean editing two
// files every time a legacy ES post's metadata changes.
$emifree_es_posts = emifree_blog_posts_es();

/**
 * Local ES helpers, kept inside this file (rather than added to a
 * shared inc/) because we don't want to grow the global function
 * namespace during the i18n refactor. If a future piece needs these
 * from another template, hoist them into inc/.
 */
function emifree_get_post_by_slug_es( $emifree_slug ) {
	$emifree_es_posts = emifree_blog_posts_es();
	return isset( $emifree_es_posts[ $emifree_slug ] ) ? $emifree_es_posts[ $emifree_slug ] : null;
}

function emifree_get_all_posts_sorted_es() {
	$emifree_posts = emifree_blog_posts_es();
	uasort(
		$emifree_posts,
		static function ( $emifree_a, $emifree_b ) {
			return strcmp( $emifree_b['date'], $emifree_a['date'] );
		}
	);
	return $emifree_posts;
}

function emifree_get_post_body_html_es( $emifree_slug ) {
	$emifree_path = get_template_directory() . '/data/posts/' . $emifree_slug . '-es.php';
	if ( ! file_exists( $emifree_path ) ) {
		return '';
	}
	$emifree_body = include $emifree_path;
	if ( ! is_array( $emifree_body ) || empty( $emifree_body['body_html'] ) ) {
		return '';
	}
	return $emifree_body['body_html'];
}

$emifree_requested_slug = get_query_var( 'emifree_blog_slug' );
$emifree_is_cpt         = false;
$emifree_current_post   = null;

// CPT-first lookup. When a published blog_post matches the slug with
// language=es (or no language set), prefer it over the legacy
// $emifree_es_posts PHP-array.
if ( $emifree_requested_slug ) {
	$emifree_cpt_post = emifree_query_cpt_blog_post_by_slug( $emifree_requested_slug, 'es' );
	if ( $emifree_cpt_post ) {
		$emifree_cpt_lang = (string) get_post_meta( $emifree_cpt_post->ID, 'emifree_language', true );
		if ( '' === $emifree_cpt_lang || 'es' === $emifree_cpt_lang ) {
			$emifree_current_post = emifree_cpt_to_array_shape( $emifree_cpt_post );
			$emifree_is_cpt       = true;
		}
	}
}

// Fall back to legacy ES PHP-array.
if ( ! $emifree_current_post && $emifree_requested_slug ) {
	$emifree_current_post = emifree_get_post_by_slug_es( $emifree_requested_slug );
}

// If the slug isn't a known post, hand off to WP's 404 flow.
if ( ! $emifree_current_post ) {
	$emifree_404 = locate_template( '404.php' );
	if ( $emifree_404 ) {
		status_header( 404 );
		include $emifree_404;
		exit;
	}
	status_header( 404 );
	nocache_headers();
	echo '<h1>Artículo no encontrado</h1><p><a href="' . esc_url( home_url( '/es/blog/' ) ) . '">Volver a todos los artículos</a></p>';
	exit;
}

// Build next-post (any post that isn't the current one). On CPT pages
// the suggestion comes from the merged ES feed; on legacy pages it
// comes from the inline $emifree_es_posts sorted array.
$emifree_next_post = null;
if ( $emifree_is_cpt ) {
	foreach ( emifree_get_all_blog_posts_merged( 'es', $emifree_es_posts ) as $emifree_candidate_slug => $emifree_candidate ) {
		if ( $emifree_candidate_slug !== $emifree_current_post['slug'] ) {
			$emifree_next_post = emifree_normalize_post_for_card( $emifree_candidate );
			break;
		}
	}
} else {
	foreach ( emifree_get_all_posts_sorted_es() as $emifree_candidate_slug => $emifree_candidate ) {
		if ( $emifree_candidate_slug !== $emifree_current_post['slug'] ) {
			$emifree_next_post = $emifree_candidate;
			break;
		}
	}
}

/**
 * Per-post SEO + JSON-LD BlogPosting schema (Spanish edition).
 *
 * Legacy ES posts use emifree_register_blog_post_schema() directly so
 * the inLanguage: 'es-ES' value and the /es/blog/{slug}/ canonical are
 * preserved. The CPT path is handled with the same helper (and not
 * with emifree_seo_blog_post_from_cpt()) because that shared helper
 * only knows the /blog/ and /de/blog/ URL prefixes — it would emit a
 * non-Spanish canonical for a Spanish CPT entry.
 */
$emifree_url         = home_url( '/es/blog/' . $emifree_current_post['slug'] . '/' );
$emifree_image_url   = '';
if ( ! empty( $emifree_current_post['hero_image'] ) ) {
	$emifree_image_url = get_template_directory_uri() . '/assets/images/blog/' . $emifree_current_post['hero_image'];
} elseif ( $emifree_is_cpt && ! empty( $emifree_current_post['id'] ) ) {
	$emifree_image_url = emifree_get_post_hero_image_url( (int) $emifree_current_post['id'] );
}

// Resolve the EN sibling so hreflang pairs this ES post with its
// English version. Legacy posts use the same slug across languages
// (Emifree's content pipeline mirrors the slugs), so the EN sibling
// is found by slug in the legacy EN array; CPT entries use
// emifree_translation_of (not reachable for Spanish yet).
$emifree_en_url      = '';
$emifree_cpt_sibling = function_exists( 'emifree_query_cpt_blog_post_by_slug' )
	? emifree_query_cpt_blog_post_by_slug( $emifree_current_post['slug'], 'en' )
	: null;
if ( $emifree_cpt_sibling ) {
	$emifree_en_url = home_url( '/blog/' . $emifree_cpt_sibling->post_name . '/' );
} elseif ( function_exists( 'emifree_blog_posts' ) ) {
	$emifree_en_posts = emifree_blog_posts();
	if ( isset( $emifree_en_posts[ $emifree_current_post['slug'] ] ) ) {
		$emifree_en_url = home_url( '/blog/' . $emifree_current_post['slug'] . '/' );
	}
}

emifree_register_blog_post_schema(
	array(
		'title'         => $emifree_current_post['title'],
		'excerpt'       => $emifree_current_post['excerpt'],
		'date'          => $emifree_current_post['date'],
		'modified'      => $emifree_current_post['date'],
		'author'        => $emifree_current_post['author'],
		'url'           => $emifree_url,
		'category'      => isset( $emifree_current_post['category'] ) ? $emifree_current_post['category'] : 'Guía técnica',
		'image_url'     => $emifree_image_url,
		'lang'          => 'es-ES',
		'schema_id'     => 'emifree-blogpost-schema-es',
		'seo_title'     => isset( $emifree_current_post['seo_title'] ) ? (string) $emifree_current_post['seo_title'] : '',
		'hreflang_self' => array(
			'lang' => 'es',
			'href' => $emifree_url,
		),
		'hreflang_alt'  => $emifree_en_url ? array(
			'lang' => 'en',
			'href' => $emifree_en_url,
		) : null,
	)
);

get_header();

require_once get_template_directory() . '/template-parts/page-blog-post-es.php';

get_footer();
