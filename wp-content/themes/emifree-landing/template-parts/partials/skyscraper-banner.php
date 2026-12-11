<?php
/**
 * The 200 x 600 "skyscraper" promo unit (ECO AIR CLEANER in black).
 *
 * Design source: the supplied mockup "ECO AIR CLEANER Black - Desktop
 * Banner - Skyscraper EN 200x600". The values, reproduced here:
 *
 *   artboard      200 x 600, background #EDF1F6
 *   copy block    padding 28px 16px 0, column, 16px gap
 *   headline      23px / 1.1 / 800 / -0.02em, #1A2433, accent #1d4ed8
 *   sub-line      15px / 1.4 / 400, #3E4A5C
 *   CTA           168 x 46, 6px radius, #1d4ed8, 15px / 600, white,
 *                 hover #1e40af, focus ring 3px #1A2433
 *   product shot  190 x 253 at left 5px, bleeding 2px below the
 *                 artboard, drop-shadow(0 8px 12px rgba(20,36,60,.28))
 *
 * The product photo is the SAME file the wide 1600x500 banner uses
 * (the mockup embeds a byte-identical copy of it), so nothing new is
 * shipped for the artwork.
 *
 * Placement is the caller's business:
 *   - dropped into a page's content container, it flows as a card
 *     (full width up to 420px, centred) on phones and tablets;
 *   - from xl up the container turns it into the right rail by giving
 *     the <aside> `xl:absolute xl:right-8 xl:top-8 xl:w-[200px]` and
 *     reserving 256px of padding on the container (xl:pr-64).
 *   - 'outside': for the narrow max-w-3xl pages (the article column of
 *     the blog posts and the HEPA guide) a rail inside the column would
 *     eat a third of the reading width, so it stands NEXT to that
 *     column instead (`xl:absolute xl:left-full xl:ml-6`), in the page
 *     margin. Passed by the caller:
 *     get_template_part( 'template-parts/partials/skyscraper-banner', null, array( 'placement' => 'outside' ) );
 *
 * The copy follows the TEMPLATE's language (emifree_template_lang(),
 * which reads the '-de.php' suffix of the template being rendered) —
 * not the emifree_lang cookie, which only decides the bare homepage.
 * The CTA points at the mechanical product page in that language:
 * /en/products/mechanical/ vs /de/produkte/mechanische-filtration/.
 */

$emifree_skyscraper_args       = ( isset( $args ) && is_array( $args ) ) ? $args : array();
$emifree_skyscraper_placement = isset( $emifree_skyscraper_args['placement'] ) ? (string) $emifree_skyscraper_args['placement'] : 'inside';

$emifree_skyscraper_rail_classes = ( 'outside' === $emifree_skyscraper_placement )
	? 'xl:absolute xl:left-full xl:ml-6 xl:top-8 xl:w-[200px] xl:max-w-none xl:mx-0'
	: 'xl:absolute xl:right-8 xl:top-8 xl:w-[200px] xl:max-w-none xl:mx-0';

$emifree_skyscraper_lang = function_exists( 'emifree_template_lang' ) ? emifree_template_lang() : 'en';

$emifree_skyscraper_copy = ( 'de' === $emifree_skyscraper_lang )
	? array(
		'headline_html' => 'Dieselbe selbstreinigende Technologie, jetzt in <span class="text-[#1d4ed8]">schwarz</span>',
		'subline'       => 'Verbessern Sie Ihre CNC-Luftfiltration mit unserem selbstreinigenden ECO AIR CLEANER',
		'cta'           => 'Mehr erfahren',
		'url'           => home_url( '/de/produkte/mechanische-filtration/' ),
		'cta_label'     => 'Mehr erfahren zum ECO AIR CLEANER in schwarz',
		'image_alt'     => 'Emifree ECO AIR CLEANER in schwarz',
	)
	: ( 'es' === $emifree_skyscraper_lang
	? array(
		'headline_html' => 'La misma tecnología de autolimpieza, ahora en <span class="text-[#1d4ed8]">negro</span>',
		'subline'       => 'Mejore la filtración de aire de su CNC con nuestro ECO AIR CLEANER autolimpiable',
		'cta'           => 'Más información',
		'url'           => home_url( '/es/productos/filtracion-mecanica/' ),
		'cta_label'     => 'Más información sobre el ECO AIR CLEANER en negro',
		'image_alt'     => 'Emifree ECO AIR CLEANER en negro',
	)
	: array(
		'headline_html' => 'Same self-cleaning technology now in <span class="text-[#1d4ed8]">Black</span>',
		'subline'       => 'Upgrade your CNC air filtration with our self-cleaning ECO AIR CLEANER',
		'cta'           => 'Learn more',
		'url'           => home_url( '/en/products/mechanical/' ),
		'cta_label'     => 'Learn more about the ECO AIR CLEANER in black',
		'image_alt'     => 'Emifree ECO AIR CLEANER in black',
	) );

$emifree_skyscraper_image = get_template_directory_uri() . '/assets/images/banners/eco-air-cleaner-black.webp';
?>
<aside class="emifree-skyscraper w-full max-w-[420px] mx-auto <?php echo esc_attr( $emifree_skyscraper_rail_classes ); ?>">
	<div class="relative overflow-hidden rounded-2xl bg-[#EDF1F6] flex items-center gap-4 p-5 xl:block xl:rounded-none xl:p-0 xl:h-[600px]">

		<?php /* Product shot. On xl it is the mockup's absolute bottom
		   placement (190 x 253, bleeding 2px below the artboard); on
		   smaller screens it sits to the right of the copy. */ ?>
		<img
			src="<?php echo esc_url( $emifree_skyscraper_image ); ?>"
			alt="<?php echo esc_attr( $emifree_skyscraper_copy['image_alt'] ); ?>"
			width="901"
			height="1203"
			loading="lazy"
			decoding="async"
			class="hidden xl:block absolute left-[5px] bottom-[-2px] w-[190px] h-[253px] object-contain [filter:drop-shadow(0_8px_12px_rgba(20,36,60,0.28))]"
		>
		<img
			src="<?php echo esc_url( $emifree_skyscraper_image ); ?>"
			alt=""
			width="901"
			height="1203"
			loading="lazy"
			decoding="async"
			aria-hidden="true"
			class="xl:hidden ml-auto h-[130px] w-auto flex-shrink-0 object-contain [filter:drop-shadow(0_8px_12px_rgba(20,36,60,0.28))]"
		>

		<div class="relative z-10 flex-1 xl:flex-none xl:w-full xl:px-4 xl:pt-7">
			<h2 class="m-0 max-w-[200px] text-[19px] leading-[1.15] font-extrabold tracking-[-0.02em] text-[#1A2433] xl:max-w-none xl:text-[23px] xl:leading-[1.1]">
				<?php echo wp_kses_post( $emifree_skyscraper_copy['headline_html'] ); ?>
			</h2>
			<p class="m-0 mt-3 text-[13px] leading-[1.4] text-[#3E4A5C] xl:mt-4 xl:text-[15px]">
				<?php echo esc_html( $emifree_skyscraper_copy['subline'] ); ?>
			</p>
			<a
				href="<?php echo esc_url( $emifree_skyscraper_copy['url'] ); ?>"
				class="mt-4 inline-flex h-[42px] w-full items-center justify-center rounded-[6px] bg-[#1d4ed8] px-5 text-[14px] font-semibold text-white transition-colors hover:bg-[#1e40af] focus:outline-none focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-[2px] focus-visible:outline-[#1A2433] xl:mt-2 xl:h-[46px] xl:w-[168px] xl:px-0 xl:text-[15px]"
				aria-label="<?php echo esc_attr( $emifree_skyscraper_copy['cta_label'] ); ?>"
			>
				<?php echo esc_html( $emifree_skyscraper_copy['cta'] ); ?>
			</a>
		</div>
	</div>
</aside>
