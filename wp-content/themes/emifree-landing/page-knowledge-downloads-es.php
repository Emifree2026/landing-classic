<?php
/**
 * Page template: /es/conocimiento/descargas/
 *
 * Variante española de page-knowledge-downloads-de.php. URL propia,
 * canonical, BreadcrumbList y hreflang propios. Lista los mismos
 * catálogos en PDF que la versión EN; para ES se enlazan los mismos
 * archivos (el ECO AIR Cleaner en inglés y alemán y el folleto del
 * EARIA 1000 en inglés y alemán).
 *
 * Renderiza template-parts/page-knowledge-downloads-es.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/i18n.php';

$emifree_url_en = home_url( '/en/knowledge/downloads/' );
$emifree_url_de = home_url( '/de/wissen/downloads/' );
$emifree_url_es = home_url( '/es/conocimiento/descargas/' );

emifree_seo_page_with_breadcrumb(
	'Catálogos, biblioteca de PDF de Emifree',
	'Descargue los catálogos de producto y las fichas técnicas de Emifree en PDF: catálogo del ECO AIR Cleaner (inglés y alemán, edición de noviembre de 2026) y folleto del producto EARIA 1000 (inglés y alemán).',
	$emifree_url_es,
	'emifree-knowledge-downloads-schema-es',
	array(
		'@context'    => 'https://schema.org',
		'@type'       => 'CollectionPage',
		'name'        => 'Catálogos y PDF',
		'description' => 'Catálogos de producto y fichas técnicas de Emifree descargables: catálogo del ECO AIR Cleaner y folleto del producto EARIA 1000, en inglés y alemán.',
		'url'         => $emifree_url_es,
		'inLanguage'  => 'es-ES',
		'publisher'   => array(
			'@type' => 'Organization',
			'name'  => 'Emifree GmbH',
			'url'   => home_url(),
		),
	),
	array(
		array( 'name' => 'Inicio',       'url' => home_url( '/es/' ) ),
		array( 'name' => 'Conocimiento', 'url' => home_url( '/es/#knowledge' ) ),
		array( 'name' => 'Descargas',    'url' => $emifree_url_es ),
	),
	array(
		'es'        => $emifree_url_es,
		'en'        => $emifree_url_en,
		'de'        => $emifree_url_de,
		'x-default' => $emifree_url_en,
	)
);

get_header();

require_once get_template_directory() . '/template-parts/page-knowledge-downloads-es.php';

get_footer();
