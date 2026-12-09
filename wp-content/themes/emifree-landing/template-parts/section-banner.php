<?php
/**
 * Promo banner, English — "Same self-cleaning technology now in Black".
 *
 * Sits directly ABOVE the hero section on the homepage (composed by
 * front-page.php). The campaign: the ECO AIR CLEANER in black, CTA to the
 * mechanical product page (/en/products/mechanical/).
 *
 * The artwork is reproduced in HTML rather than shipped as one flat image,
 * so the headline is real text (selectable, translatable, and readable by
 * a screen reader) and the CTA is a real link with a visible focus ring.
 * The design values are the ones from the supplied design mockup
 * ("Desktop banner 1600x500", Main.dc.html):
 *
 *   artboard      1600 x 500, background #EDF1F6
 *   headline      62px / 1.04 / 800 / -0.02em, #1A2433, "Black" in #1d4ed8
 *   sub-line      22px / 1.4 / 400, #3E4A5C
 *   CTA           56px tall, 6px radius, #1d4ed8, 18px / 600, white
 *   product shot  390 x 520 at left 1010px, bleeding 26px below the
 *                 artboard, drop-shadow(0 16px 22px rgba(20,36,60,.28))
 *
 * Two layouts:
 *   - lg and up: the artboard as designed, scaled to the viewport with
 *     clamp()-based type, so the proportions hold at every width.
 *   - below lg:  the same copy and CTA stacked above a smaller product
 *     shot. The horizontal layout needs ~300px of height for the copy,
 *     which does not fit the 240px-tall artboard a 768px viewport gets.
 *
 * The banner sits BELOW the hero (composed by front-page.php), so it
 * needs no top padding for the fixed header: the header only overlaps
 * the hero at scroll 0, and every other section on the page scrolls
 * under it the same way.
 */

$emifree_banner_image = get_template_directory_uri() . '/assets/images/banners/eco-air-cleaner-black.webp';
$emifree_banner_url   = home_url( '/en/products/mechanical/' );
?>

<section id="promo-banner" class="relative w-full bg-[#EDF1F6] scroll-mt-20">
	<div class="relative mx-auto flex w-full max-w-[1600px] flex-col pb-6 lg:block lg:aspect-[1600/500] lg:overflow-hidden lg:pb-0">

		<?php /* ----- Copy ----- */ ?>
		<div class="relative z-10 mx-auto w-full max-w-[760px] px-6 pb-8 pt-6 lg:absolute lg:left-[8.75%] lg:top-0 lg:mx-0 lg:flex lg:h-full lg:w-[47.5%] lg:max-w-none lg:flex-col lg:justify-center lg:items-start lg:gap-5 lg:px-0 lg:pb-0 lg:pt-0">
			<h1 class="m-0 max-w-[700px] text-[28px] font-extrabold leading-[1.04] tracking-[-0.02em] text-[#1A2433] lg:text-[clamp(30px,3.875vw,62px)]">
				Same self-cleaning technology now in <span class="text-blue-700">Black</span>
			</h1>
			<p class="m-0 mt-5 max-w-[540px] text-[16px] leading-[1.4] text-[#3E4A5C] lg:mt-0 lg:text-[clamp(15px,1.375vw,22px)]">
				Upgrade your CNC air filtration with our self-cleaning ECO AIR CLEANER
			</p>
			<a
				href="<?php echo esc_url( $emifree_banner_url ); ?>"
				class="mt-7 inline-flex h-[44px] items-center justify-center rounded-[6px] bg-blue-700 px-7 text-[15px] font-semibold text-white transition-colors hover:bg-blue-800 focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-[3px] focus-visible:outline-[#1A2433] lg:mt-3 lg:h-[clamp(44px,3.5vw,56px)] lg:px-9 lg:text-[clamp(15px,1.125vw,18px)]"
			>
				Learn more
			</a>
		</div>

		<?php /* ----- Product shot ----- */ ?>
		<img
			src="<?php echo esc_url( $emifree_banner_image ); ?>"
			alt="Emifree ECO AIR CLEANER in black"
			width="901"
			height="1203"
			loading="eager"
			decoding="async"
			class="pointer-events-none relative mx-auto h-[220px] w-auto [filter:drop-shadow(0_16px_22px_rgba(20,36,60,0.28))] lg:absolute lg:bottom-[-5.2%] lg:left-[63.125%] lg:mx-0 lg:h-[104%] lg:w-auto"
		>
	</div>
</section>
