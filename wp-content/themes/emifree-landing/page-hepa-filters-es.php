<?php
/**
 * Page template: /es/conocimiento/filtros-hepa-cnc-talleres-industriales/
 *
 * Variante española de page-hepa-filters.php. URL propia, canonical,
 * BreadcrumbList y hreflang propios. Usa los contenidos de
 * template-parts/page-hepa-filters-es.php.
 *
 * Nota sobre el slug: convención ASCII (igual que
 * /es/conocimiento/sobre-nosotros/), para que los acentos en la URL no
 * provoquen problemas al copiar y pegar ni en las analítica.
 *
 * Renders template-parts/page-hepa-filters-es.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/i18n.php';

$emifree_url_en = home_url( '/en/knowledge/hepa-filters-cnc-industrial-workshops/' );
$emifree_url_de = home_url( '/de/wissen/hepa-filter-cnc-industrielle-werkstaetten/' );
$emifree_url_es = home_url( '/es/conocimiento/filtros-hepa-cnc-talleres-industriales/' );

emifree_seo_page_with_breadcrumb(
	'Filtros HEPA en talleres de CNC e industriales: guía de seguridad',
	'Aprenda cómo los filtros HEPA ayudan a controlar el polvo fino en talleres de CNC e industriales, además de sus límites principales, consejos de selección y la seguridad con polvo combustible.',
	$emifree_url_es,
	'emifree-knowledge-hepa-schema-es',
	array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Article',
		'headline'    => 'Filtros HEPA en talleres de CNC e industriales: uso, límites y seguridad',
		'description' => 'Aprenda cómo los filtros HEPA ayudan a controlar el polvo fino en talleres de CNC e industriales, además de sus límites principales, consejos de selección y la seguridad con polvo combustible.',
		'url'         => $emifree_url_es,
		'inLanguage'  => 'es-ES',
		'articleSection' => 'Conocimiento',
		'about'       => array(
			'@type' => 'Thing',
			'name'  => 'Filtración HEPA en talleres de CNC e industriales',
		),
		'publisher'   => array(
			'@type' => 'Organization',
			'name'  => 'Emifree GmbH',
			'url'   => home_url(),
		),
	),
	array(
		array( 'name' => 'Inicio',       'url' => home_url( '/es/' ) ),
		array( 'name' => 'Conocimiento', 'url' => home_url( '/es/#knowledge' ) ),
		array( 'name' => 'Filtros HEPA', 'url' => $emifree_url_es ),
	),
	array(
		'es'        => $emifree_url_es,
		'en'        => $emifree_url_en,
		'de'        => $emifree_url_de,
		'x-default' => $emifree_url_en,
	)
);

get_header();

require_once get_template_directory() . '/template-parts/page-hepa-filters-es.php';

get_footer();
