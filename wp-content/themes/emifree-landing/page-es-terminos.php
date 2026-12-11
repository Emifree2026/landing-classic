<?php
/**
 * Page template: /es/terminos/
 * Delegates to template-parts/page-legal.php with slug=terminos + lang=es.
 */

require_once get_template_directory() . '/template-parts/page-legal.php';
emifree_seo_register( 'terminos', 'es' );
get_header();
emifree_render_legal_page_body( 'terminos', 'es' );
get_footer();
