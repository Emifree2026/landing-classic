<?php
/**
 * Page template: /es/privacidad/
 * Delegates to template-parts/page-legal.php with slug=privacidad + lang=es.
 */

require_once get_template_directory() . '/template-parts/page-legal.php';
emifree_seo_register( 'privacidad', 'es' );
get_header();
emifree_render_legal_page_body( 'privacidad', 'es' );
get_footer();
