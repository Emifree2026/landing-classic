<?php
/**
 * Page template: /es/productos/filtracion-mecanica/
 *
 * Variante española de page-products-mechanical.php. URL propia,
 * canonical, BreadcrumbList y juego hreflang (es/en/de + x-default).
 * Renderiza galería, dimensiones, curva de rendimiento, especificación
 * y catálogo de la línea ECO AIR Cleaner.
 *
 * Renders template-parts/page-products-mechanical-es.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/i18n.php';

$emifree_url_es = home_url( '/es/productos/filtracion-mecanica/' );
$emifree_url_en = home_url( '/en/products/mechanical/' );
$emifree_url_de = home_url( '/de/produkte/mechanische-filtration/' );

emifree_seo_page_with_breadcrumb(
	'Filtración mecánica de niebla de aceite — ECO AIR Cleaner · Emifree',
	'Extracción industrial de niebla de aceite para el mecanizado CNC. Filtración mecánica de autolimpieza ECO AIR Cleaner, con HEPA opcional. Especificaciones, dimensiones y descarga de catálogos.',
	$emifree_url_es,
	'emifree-products-mechanical-schema-es',
	array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Product',
		'name'        => 'ECO AIR Cleaner — Extracción mecánica de niebla de aceite',
		'description' => 'Sistema de filtración mecánica de autolimpieza que utiliza la fuerza centrífuga para separar la niebla de aceite y los vapores de refrigerante directamente en la fuente, en entornos exigentes de mecanizado CNC.',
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
		array( 'name' => 'Inicio',            'url' => home_url( '/es/' ) ),
		array( 'name' => 'Productos',         'url' => home_url( '/es/#products' ) ),
		array( 'name' => 'Filtración mecánica', 'url' => $emifree_url_es ),
	),
	array(
		'es'        => $emifree_url_es,
		'en'        => $emifree_url_en,
		'de'        => $emifree_url_de,
		'x-default' => $emifree_url_en,
	)
);

get_header();

require_once get_template_directory() . '/template-parts/page-products-mechanical-es.php';

get_footer();
