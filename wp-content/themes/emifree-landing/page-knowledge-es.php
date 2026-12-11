<?php
/**
 * Page template: /es/conocimiento/
 *
 * Variante española del hub de Conocimiento. A diferencia de /de/wissen/
 * (que redirige con un 301 a la sección #knowledge de la portada), la
 * ruta española es una página crawlable propia con su propio título,
 * canonical, BreadcrumbList y juego de hreflang.
 *
 * El breadcrumb sigue el patrón de las subpáginas: Inicio → /es/,
 * Conocimiento → /es/#knowledge y la página actual (Conocimiento)
 * apuntando al canonical.
 *
 * Renderiza template-parts/page-knowledge-index-es.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/i18n.php';

$emifree_url_en = home_url( '/en/knowledge/' );
$emifree_url_de = home_url( '/de/wissen/' );
$emifree_url_es = home_url( '/es/conocimiento/' );

emifree_seo_page_with_breadcrumb(
	'Conocimiento, herramientas técnicas y referencias de filtración de aire',
	'Herramientas técnicas, referencias y guías prácticas para el dimensionamiento de conductos de climatización, el dimensionamiento de la filtración de aire y la ventilación industrial.',
	$emifree_url_es,
	'emifree-knowledge-schema-es',
	array(
		'@context'    => 'https://schema.org',
		'@type'       => 'CollectionPage',
		'name'        => 'Conocimiento',
		'description' => 'Herramientas técnicas, referencias y guías prácticas para el dimensionamiento de conductos de climatización, el dimensionamiento de la filtración de aire y la ventilación industrial.',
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
		array( 'name' => 'Conocimiento', 'url' => $emifree_url_es ),
	),
	array(
		'es'        => $emifree_url_es,
		'en'        => $emifree_url_en,
		'de'        => $emifree_url_de,
		'x-default' => $emifree_url_en,
	)
);

get_header();

require_once get_template_directory() . '/template-parts/page-knowledge-index-es.php';

get_footer();
