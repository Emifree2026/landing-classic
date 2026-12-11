<?php
/**
 * Page template: /es/productos/filtracion-polvos/
 *
 * Variante española de page-products-dust.php. URL propia, canonical,
 * BreadcrumbList y juego hreflang (es/en/de + x-default). Renderiza
 * template-parts/page-products-dust-es.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/i18n.php';

$emifree_url_es = home_url( '/es/productos/filtracion-polvos/' );
$emifree_url_en = home_url( '/en/products/dust/' );
$emifree_url_de = home_url( '/de/produkte/entstaubung/' );

emifree_seo_page_with_breadcrumb(
	'Filtración de polvos — Detenga el polvo en la fuente · Emifree',
	'Filtración de polvos Emifree para madera, metal, minerales y polvos aptos para uso alimentario. Cartuchos Jet-Pulse de autolimpieza, regulación del caudal con convertidor de frecuencia, protección ATEX opcional.',
	$emifree_url_es,
	'emifree-products-dust-schema-es',
	array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Product',
		'name'        => 'Sistema de filtrado de polvos Emifree',
		'description' => 'Filtración industrial de polvos con cartuchos Jet-Pulse de autolimpieza, regulación del caudal mediante convertidor de frecuencia (FC) y protección ATEX opcional para aplicaciones de madera, metal, minerales y alimentación.',
		'category'    => 'Filtración industrial de polvos',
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
		array( 'name' => 'Inicio',              'url' => home_url( '/es/' ) ),
		array( 'name' => 'Productos',           'url' => home_url( '/es/#products' ) ),
		array( 'name' => 'Filtración de polvos', 'url' => $emifree_url_es ),
	),
	array(
		'es'        => $emifree_url_es,
		'en'        => $emifree_url_en,
		'de'        => $emifree_url_de,
		'x-default' => $emifree_url_en,
	)
);

get_header();

require_once get_template_directory() . '/template-parts/page-products-dust-es.php';

get_footer();
