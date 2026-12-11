<?php
/**
 * Page template: /es/conocimiento/sobre-nosotros/
 *
 * Variante española de page-knowledge-about-de.php. URL propia,
 * canonical, BreadcrumbList y hreflang propios.
 *
 * Nota sobre el slug: "sobre-nosotros" es transliteración directa
 * del término español, sin caracteres acentuados ni signos, para
 * evitar problemas de reescritura de URLs.
 *
 * Renderiza template-parts/page-knowledge-about-es.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/i18n.php';

$emifree_url_en = home_url( '/en/knowledge/about/' );
$emifree_url_de = home_url( '/de/wissen/ueber-uns/' );
$emifree_url_es = home_url( '/es/conocimiento/sobre-nosotros/' );

emifree_seo_page_with_breadcrumb(
	'Sobre nosotros, filtración de aire con poco mantenimiento desde 2010',
	'Emifree GmbH desarrolla sistemas autolimpiables de filtración de aire en Berlín. Fundada en 2010, más de 500 clientes en más de 15 países. Nuestra misión, nuestros valores y los socios con los que trabajamos.',
	$emifree_url_es,
	'emifree-knowledge-about-schema-es',
	array(
		'@context'    => 'https://schema.org',
		'@type'       => 'AboutPage',
		'name'        => 'Sobre Emifree GmbH',
		'description' => 'Emifree GmbH desarrolla sistemas autolimpiables de filtración de aire en Berlín desde 2010.',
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
		array( 'name' => 'Sobre nosotros', 'url' => $emifree_url_es ),
	),
	array(
		'es'        => $emifree_url_es,
		'en'        => $emifree_url_en,
		'de'        => $emifree_url_de,
		'x-default' => $emifree_url_en,
	)
);

get_header();

require_once get_template_directory() . '/template-parts/page-knowledge-about-es.php';

get_footer();
