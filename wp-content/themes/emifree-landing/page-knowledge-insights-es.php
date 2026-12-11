<?php
/**
 * Page template: /es/conocimiento/perspectivas/
 *
 * Variante española de page-knowledge-insights-de.php. URL propia,
 * canonical, BreadcrumbList y hreflang propios, para que Google pueda
 * indexar de forma independiente la versión española de las guías
 * técnicas.
 *
 * Renderiza template-parts/page-knowledge-insights-es.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/i18n.php';

$emifree_url_en = home_url( '/en/knowledge/insights/' );
$emifree_url_de = home_url( '/de/wissen/insights/' );
$emifree_url_es = home_url( '/es/conocimiento/perspectivas/' );

emifree_seo_page_with_breadcrumb(
	'Guías técnicas, blog de ingeniería de la filtración de aire',
	'Guías de ingeniería, referencias de dimensionamiento y notas de campo sobre la filtración industrial de aire, la separación de niebla de aceite y el dimensionamiento de conductos de climatización. Actualizado semanalmente por Emifree GmbH.',
	$emifree_url_es,
	'emifree-knowledge-insights-schema-es',
	array(
		'@context'    => 'https://schema.org',
		'@type'       => 'CollectionPage',
		'name'        => 'Guías técnicas',
		'description' => 'Guías de ingeniería, referencias de dimensionamiento y notas de campo sobre la filtración industrial de aire y el dimensionamiento de conductos de climatización.',
		'url'         => $emifree_url_es,
		'inLanguage'  => 'es-ES',
		'publisher'   => array(
			'@type' => 'Organization',
			'name'  => 'Emifree GmbH',
			'url'   => home_url(),
		),
	),
	array(
		array( 'name' => 'Inicio',         'url' => home_url( '/es/' ) ),
		array( 'name' => 'Conocimiento',   'url' => home_url( '/es/#knowledge' ) ),
		array( 'name' => 'Guías técnicas', 'url' => $emifree_url_es ),
	),
	array(
		'es'        => $emifree_url_es,
		'en'        => $emifree_url_en,
		'de'        => $emifree_url_de,
		'x-default' => $emifree_url_en,
	)
);

get_header();

require_once get_template_directory() . '/template-parts/page-knowledge-insights-es.php';

get_footer();
