<?php
/**
 * Page template: /es/conocimiento/calculadora-conductos/
 * Renderiza la herramienta Ductulator (español).
 *
 * Espejo de page-knowledge-ductulator-de.php con las cadenas en
 * español y el cableado de hreflang. El dispatcher de functions.php
 * enruta esta plantilla cuando la URL es
 * /es/conocimiento/calculadora-conductos/ y el idioma es español.
 */

require_once get_template_directory() . '/inc/i18n.php';

$emifree_requested_slug = get_query_var( 'emifree_knowledge_slug' );

// Slugs conocidos. El canónico es el español ("calculadora-conductos");
// el slug inglés se acepta también porque el dispatcher de
// functions.php lo enruta a esta misma plantilla.
$emifree_known_tools = array( 'calculadora-conductos', 'ductulator' );

if ( ! in_array( $emifree_requested_slug, $emifree_known_tools, true ) ) {
	$emifree_404 = locate_template( '404.php' );
	if ( $emifree_404 ) {
		status_header( 404 );
		include $emifree_404;
		exit;
	}
	status_header( 404 );
	nocache_headers();
	echo '<h1>Herramienta no encontrada</h1><p><a href="' . esc_url( home_url( '/es/conocimiento/' ) ) . '">Volver a Conocimiento</a></p>';
	exit;
}

emifree_enqueue_section_script( 'ductulator' );

emifree_seo_page_with_breadcrumb(
	'Calculadora de conductos, conductos circulares y rectangulares de climatización',
	'Dimensione conductos circulares o rectangulares de climatización a partir del caudal de aire, la pérdida por fricción o la velocidad. Utiliza Darcy-Weisbach, Swamee-Jain y el diámetro equivalente ASHRAE. Imperial y métrico.',
	home_url( '/es/conocimiento/calculadora-conductos/' ),
	'emifree-knowledge-ductulator-schema-es',
	array(
		'@context'    => 'https://schema.org',
		'@type'       => 'WebApplication',
		'name'        => 'Emifree Calculadora de dimensionamiento de conductos',
		'description' => 'Dimensionamiento de conductos circulares y rectangulares de climatización a partir del caudal de aire, la pérdida por fricción o la velocidad.',
		'url'         => home_url( '/es/conocimiento/calculadora-conductos/' ),
		'applicationCategory' => 'UtilitiesApplication',
		'operatingSystem'     => 'Cualquiera (basado en navegador)',
		'inLanguage'          => 'es-ES',
		'publisher'   => array(
			'@type' => 'Organization',
			'name'  => 'Emifree GmbH',
			'url'   => home_url(),
		),
	),
	array(
		array( 'name' => 'Inicio', 'url' => home_url( '/es/' ) ),
		array( 'name' => 'Conocimiento', 'url' => home_url( '/es/#knowledge' ) ),
		array( 'name' => 'Calculadora de dimensionamiento de conductos', 'url' => home_url( '/es/conocimiento/calculadora-conductos/' ) ),
	),
	array(
		'es'        => home_url( '/es/conocimiento/calculadora-conductos/' ),
		'en'        => home_url( '/knowledge/ductulator' ),
		'de'        => home_url( '/de/wissen/ductulator' ),
		'x-default' => home_url( '/knowledge/ductulator' ),
	)
);

get_header();

require_once get_template_directory() . '/template-parts/page-knowledge-ductulator-es.php';

get_footer();
