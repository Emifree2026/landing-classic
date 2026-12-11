<?php
/**
 * Page template: /es/conocimiento/calculadoras/
 *
 * Variante española de page-knowledge-tools-de.php. URL propia,
 * canonical, BreadcrumbList y hreflang propios.
 *
 * Renderiza las tarjetas de herramientas (dimensionamiento de
 * conductos + calculadora de pérdida de presión) con una introducción
 * sustantiva "Elija la herramienta adecuada", que mitiga el riesgo de
 * canibalización: las páginas de detalle de cada herramienta siguen
 * siendo las respuestas canónicas para sus consultas de cola larga,
 * y esta página posiciona para el término genérico "herramientas de
 * ingeniería gratuitas".
 *
 * Renderiza template-parts/page-knowledge-tools-es.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/i18n.php';

$emifree_url_en = home_url( '/en/knowledge/tools/' );
$emifree_url_de = home_url( '/de/wissen/tools/' );
$emifree_url_es = home_url( '/es/conocimiento/calculadoras/' );

emifree_seo_page_with_breadcrumb(
	'Calculadoras gratuitas, dimensionamiento de conductos y pérdida de presión',
	'Calculadoras gratuitas de climatización y de ingeniería de la filtración de aire: una herramienta de dimensionamiento de conductos (Darcy-Weisbach + Swamee-Jain, imperial y métrico) y una calculadora de pérdida de presión con pérdidas por factor K en los accesorios.',
	$emifree_url_es,
	'emifree-knowledge-tools-schema-es',
	array(
		'@context'    => 'https://schema.org',
		'@type'       => 'CollectionPage',
		'name'        => 'Calculadoras gratuitas',
		'description' => 'Calculadoras gratuitas de dimensionamiento de conductos y de pérdida de presión para climatización y filtración de aire industrial.',
		'url'         => $emifree_url_es,
		'inLanguage'  => 'es-ES',
		'publisher'   => array(
			'@type' => 'Organization',
			'name'  => 'Emifree GmbH',
			'url'   => home_url(),
		),
	),
	array(
		array( 'name' => 'Inicio',                'url' => home_url( '/es/' ) ),
		array( 'name' => 'Conocimiento',          'url' => home_url( '/es/#knowledge' ) ),
		array( 'name' => 'Calculadoras gratuitas', 'url' => $emifree_url_es ),
	),
	array(
		'es'        => $emifree_url_es,
		'en'        => $emifree_url_en,
		'de'        => $emifree_url_de,
		'x-default' => $emifree_url_en,
	)
);

get_header();

require_once get_template_directory() . '/template-parts/page-knowledge-tools-es.php';

get_footer();
