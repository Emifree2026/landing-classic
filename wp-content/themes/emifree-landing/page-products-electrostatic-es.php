<?php
/**
 * Page template: /es/productos/filtracion-electrostatica/
 *
 * Variante española de page-products-electrostatic.php. URL propia,
 * canonical, BreadcrumbList y juego hreflang (es/en/de + x-default).
 * Renderiza galería, dimensiones, principio de filtración,
 * especificación, garantía y catálogo de la línea EARIA 1000 m³/h.
 *
 * Renders template-parts/page-products-electrostatic-es.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/i18n.php';

$emifree_url_es = home_url( '/es/productos/filtracion-electrostatica/' );
$emifree_url_en = home_url( '/en/products/electrostatic/' );
$emifree_url_de = home_url( '/de/produkte/elektrostatische-filtration/' );

emifree_seo_page_with_breadcrumb(
	'Filtración de aire electrostática — EARIA 1000 m³/h · Emifree',
	'Electroseparador EARIA 1000 m³/h para separar partículas submicrónicas: humo, niebla fina y olores industriales. Caudal ajustable hasta 1000 m³/h, opcionalmente con sistema de control.',
	$emifree_url_es,
	'emifree-products-electrostatic-schema-es',
	array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Product',
		'name'        => 'EARIA 1000 m³/h — Filtración de aire electrostática',
		'description' => 'Electroseparador para separar directamente en la fuente las partículas submicrónicas (humo, niebla fina, olores). Disponible en versiones Basic y Premium.',
		'category'    => 'Filtración de aire industrial',
		'url'         => $emifree_url_es,
		'inLanguage'  => 'es-ES',
		'brand'       => array(
			'@type' => 'Brand',
			'name'  => 'Emifree',
		),
		'manufacturer' => array(
			'@type' => 'Organization',
			'name'  => 'Emifree GmbH',
			'url'   => home_url(),
		),
	),
	array(
		array( 'name' => 'Inicio',                    'url' => home_url( '/es/' ) ),
		array( 'name' => 'Productos',                 'url' => home_url( '/es/#products' ) ),
		array( 'name' => 'Filtración electrostática', 'url' => $emifree_url_es ),
	),
	array(
		'es'        => $emifree_url_es,
		'en'        => $emifree_url_en,
		'de'        => $emifree_url_de,
		'x-default' => $emifree_url_en,
	)
);

get_header();

require_once get_template_directory() . '/template-parts/page-products-electrostatic-es.php';

get_footer();
