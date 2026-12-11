<?php
/**
 * Front page, Spanish.
 *
 * Same section composition as front-page.php but loads the Spanish
 * version of each section template. The Spanish section variants live
 * in template-parts/{slug}-es.php and carry their strings inline, the
 * same way the German twins do (template-parts/{slug}-de.php).
 *
 * Mirrors the structure of front-page.php and front-page-de.php so each
 * piece can be developed independently:
 *  - Section Hero
 *  - Section Banner (the ECO AIR CLEANER promo strip)
 *  - Section Products
 *  - Section Applications
 *  - Section Technology
 *  - Section Knowledge
 *  - Section Contact
 *  - Inquiry modal overlay (when shipped)
 */

// Landing-page SEO surface, same as front-page.php but with the
// Spanish strings set. hreflang emits en/de/es alternates + x-default
// pointing at /en/ (the canonical default-locale landing). Must run
// BEFORE get_header() so the wp_head callbacks are registered before
// the <head> is emitted.
require_once get_template_directory() . '/inc/seo-front-page.php';
emifree_seo_front_page( 'es' );

get_header();
?>

<main>
	<?php if ( locate_template( 'template-parts/section-hero-es.php' ) ) : ?>
		<?php get_template_part( 'template-parts/section', 'hero-es' ); ?>
	<?php endif; ?>

	<?php /* Promo banner, below the hero (ECO AIR CLEANER en negro). */ ?>
	<?php if ( locate_template( 'template-parts/section-banner-es.php' ) ) : ?>
		<?php get_template_part( 'template-parts/section', 'banner-es' ); ?>
	<?php endif; ?>

	<?php if ( locate_template( 'template-parts/section-products-es.php' ) ) : ?>
		<?php get_template_part( 'template-parts/section', 'products-es' ); ?>
	<?php endif; ?>

	<?php if ( locate_template( 'template-parts/section-applications-es.php' ) ) : ?>
		<?php get_template_part( 'template-parts/section', 'applications-es' ); ?>
	<?php endif; ?>

	<?php if ( locate_template( 'template-parts/section-technology-es.php' ) ) : ?>
		<?php get_template_part( 'template-parts/section', 'technology-es' ); ?>
	<?php endif; ?>

	<?php if ( locate_template( 'template-parts/section-knowledge-es.php' ) ) : ?>
		<?php get_template_part( 'template-parts/section', 'knowledge-es' ); ?>
	<?php endif; ?>

	<?php if ( locate_template( 'template-parts/section-contact-es.php' ) ) : ?>
		<?php get_template_part( 'template-parts/section', 'contact-es' ); ?>
	<?php endif; ?>
</main>

<?php
if ( locate_template( 'template-parts/inquiry-modal.php' ) ) {
	get_template_part( 'template-parts/inquiry-modal' );
}

get_footer();
