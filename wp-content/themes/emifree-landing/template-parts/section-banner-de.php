<?php
/**
 * Promo banner, German — "Dieselbe selbstreinigende Technologie, jetzt in Schwarz".
 *
 * Sits directly ABOVE the hero section on the German homepage (composed by
 * front-page-de.php). German twin of template-parts/section-banner.php:
 * same design values, same layout behaviour, German copy, and the CTA
 * points at the German mechanical product page.
 */

$emifree_banner_image = get_template_directory_uri() . '/assets/images/banners/eco-air-cleaner-black.webp';
// The German mechanical page lives under /de/produkte/, not
// /de/products/ — same URL the Technology section links to.
$emifree_banner_url   = home_url( '/de/produkte/mechanische-filtration/' );
?>

<section id="promo-banner" class="relative w-full bg-[#EDF1F6] scroll-mt-20">
	<div class="relative mx-auto flex w-full max-w-[1600px] flex-col pb-6 lg:block lg:aspect-[1600/500] lg:overflow-hidden lg:pb-0">

		<?php /* ----- Copy ----- */ ?>
		<div class="relative z-10 mx-auto w-full max-w-[760px] px-6 pb-8 pt-6 lg:absolute lg:left-[8.75%] lg:top-0 lg:mx-0 lg:flex lg:h-full lg:w-[47.5%] lg:max-w-none lg:flex-col lg:justify-center lg:items-start lg:gap-5 lg:px-0 lg:pb-0 lg:pt-0">
			<h1 class="m-0 max-w-[700px] text-[28px] font-extrabold leading-[1.04] tracking-[-0.02em] text-[#1A2433] lg:text-[clamp(30px,3.875vw,62px)]">
				Dieselbe selbstreinigende Technologie, jetzt in <span class="text-blue-700">Schwarz</span>
			</h1>
			<p class="m-0 mt-5 max-w-[540px] text-[16px] leading-[1.4] text-[#3E4A5C] lg:mt-0 lg:text-[clamp(15px,1.375vw,22px)]">
				Verbessern Sie Ihre CNC-Luftfiltration mit unserem selbstreinigenden ECO AIR CLEANER
			</p>
			<a
				href="<?php echo esc_url( $emifree_banner_url ); ?>"
				class="mt-7 inline-flex h-[44px] items-center justify-center rounded-[6px] bg-blue-700 px-7 text-[15px] font-semibold text-white transition-colors hover:bg-blue-800 focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-[3px] focus-visible:outline-[#1A2433] lg:mt-3 lg:h-[clamp(44px,3.5vw,56px)] lg:px-9 lg:text-[clamp(15px,1.125vw,18px)]"
			>
				Mehr erfahren
			</a>
		</div>

		<?php /* ----- Product shot ----- */ ?>
		<img
			src="<?php echo esc_url( $emifree_banner_image ); ?>"
			alt="Emifree ECO AIR CLEANER in schwarz"
			width="901"
			height="1203"
			loading="eager"
			decoding="async"
			class="pointer-events-none relative mx-auto h-[220px] w-auto [filter:drop-shadow(0_16px_22px_rgba(20,36,60,0.28))] lg:absolute lg:bottom-[-5.2%] lg:left-[63.125%] lg:mx-0 lg:h-[104%] lg:w-auto"
		>
	</div>
</section>
