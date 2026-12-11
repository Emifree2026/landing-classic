<?php
/**
 * Page template: /es/aviso-legal/
 * Delegates to template-parts/page-legal.php with slug=aviso-legal + lang=es.
 */

require_once get_template_directory() . '/template-parts/page-legal.php';
emifree_seo_register( 'aviso-legal', 'es' );
get_header();
emifree_render_legal_page_body( 'aviso-legal', 'es' );
get_footer();
