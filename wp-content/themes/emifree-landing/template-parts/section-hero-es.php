<?php
/**
 * Hero section, German.
 *
 * Hard-coded German translation of section-hero.php. No data loader,
 * no shared i18n helpers, each German section template is fully
 * self-contained. Strings come from inc/hero_de.php (the previous
 * agent's translation of the React Hero); the German logo set is
 * identical to the English one.
 *
 * Composed by front-page-de.php with
 * get_template_part( 'template-parts/section', 'hero-de' ).
 */
?>

<section id="hero" class="relative w-full min-h-[100dvh] flex flex-col overflow-hidden bg-[#0a0a0a]">

	<?php /* ----- Critical inline CSS for the hero (LCP-friendly) -----
	   The h1 headline is the intended LCP element. WindPress + main.css
	   paint the Tailwind utility classes (text-4xl/text-5xl/text-6xl,
	   font-bold, leading-tight, etc.) at runtime, which means until
	   that injection completes the h1 renders at the browser's default
	   sizing — small enough that a smaller element (like the secondary
	   CTA link) becomes the LCP candidate instead.

	   This inline block forces the h1 to its visually-correct size
	   from the first paint, regardless of what utility-CSS runtime is
	   or isn't loaded. `!important` overrides any Tailwind utility that
	   arrives later, so the h1 stays the same size after WindPress
	   injects (no layout-shift-from-utility-injection later). The block
	   only emits on hero pages (this template part is only included
	   from front-page-de.php), so the FCP cost is ~280 bytes of inline
	   CSS on those routes. Mirrors section-hero.php's inline block. */ ?>
	<style>
		#hero > div > h1 {
			font-size: clamp(2.25rem, 6vw, 3.75rem) !important;
			line-height: 1.15 !important;
			font-weight: 700 !important;
			color: #fff !important;
			letter-spacing: -0.02em !important;
			margin: 0 0 1.5rem 0 !important;
			opacity: 1 !important;
		}
	</style>

	<!-- Background videos, two-up carousel (mirrors EN). Two videos
	     play alternately: when the active one ends, JS cross-fades to
	     the other and lets it play through; on its end, back to the
	     first. Both <video> elements sit at the same z-index (z-0),
	     the carousel is driven by opacity, not stacking order. The
	     dark gradient overlay sits at z-20 (above both videos) and
	     foreground content at z-30 so the headline + chips always read
	     on the same scrim regardless of which video is visible.

	     Why no poster? Without it, the browser keeps the last decoded
	     frame visible until the next one is ready (no flashing still
	     image on every swap).

	     Why no `loop` on the markup? The carousel swaps on the
	     `ended` event; the carousel logic in assets/js/main.js owns
	     the loop.

	     Why `opacity-0` by default? Both videos must render into the
	     same compositing layer so the cross-fade is smooth. main.js
	     adds `emifree-hero-video--active` to whichever video should
	     be visible; CSS transitions handle the fade. -->
	<div class="absolute inset-0 w-full h-full bg-[#0a0a0a]">
		<video
			id="hero-video-primary"
			muted
			playsinline
			webkit-playsinline
			preload="metadata"
			class="emifree-hero-video absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000 z-0"
		>
			<source src="<?php echo esc_url( get_template_directory_uri() . '/assets/videos/Video Project hero.mp4' ); ?>" type="video/mp4">
		</video>
		<video
			id="hero-video-secondary"
			muted
			playsinline
			webkit-playsinline
			preload="none"
			class="emifree-hero-video absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000 z-0"
		>
			<source src="<?php echo esc_url( get_template_directory_uri() . '/assets/videos/Landing Video_2.1.mp4' ); ?>" type="video/mp4">
		</video>
		<div class="absolute inset-0 z-20 bg-gradient-to-b from-black/55 via-black/50 to-black/70"></div>
		<div class="absolute inset-0 z-20 bg-gradient-to-br from-emerald-500/5 to-transparent"></div>

		<?php /* AI disclosure badge (EU AI Act Art. 50).
		       Both hero videos are AI-generated; the registry in
		       inc/ai-disclosure.php decides that, so swapping in a
		       filmed hero drops the badge without touching this
		       template. The badge sits top-left, clear of the fixed
		       header (h-16) and of the centred headline / CTA block,
		       and its z-index (25) puts it above the gradient scrim
		       (z-20) but below the foreground content (z-30). */ ?>
		<?php
		echo emifree_ai_disclosure_badge( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, badge markup is built from escaped parts.
			get_template_directory_uri() . '/assets/videos/Video Project hero.mp4',
			array( 'modifier' => 'hero' )
		);
		?>
	</div>

	<!-- Main content. pt-16 (64px) clears the fixed header at the top
	     on every viewport — the header bar is h-16, so this matches.
	     Without it the flexbox-centered h1 ends up half-hidden behind
	     the header at mobile widths (375px) where vertical room is
	     tightest. Mirrors section-hero.php. -->
	<div class="relative z-30 flex flex-col items-center justify-center flex-1 px-5 pt-16 md:pt-20 text-center" style="padding-bottom: clamp(120px, 22vh, 180px);">
		<h1 class="text-4xl sm:text-5xl md:text-6xl font-bold text-white leading-tight tracking-tight mb-6 hero-fade-up">
			Filtración de aire con poco mantenimiento
		</h1>

		<?php /* Value strip, mirrors the English hero. Three short
		   keyword chips rendered as rounded pills with a small blue
		   SVG icon prefix + label. Built inline (rather than loaded
		   from a data file) because this DE section template ships
		   fully self-contained per the architecture note at the top of
		   this file. Same chip styling + vertical rhythm as the EN hero. */ ?>
		<?php
		$emifree_es_chips        = array(
			array( 'label' => 'Autolimpieza',         'icon' => 'cycle' ),
			array( 'label' => 'Ahorro energético',          'icon' => 'energy' ),
			array( 'label' => 'Filtros HEPA',             'icon' => 'hepa' ),
		);
		$emifree_es_chip_icons   = array(
			'cycle'     => '<svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a9 9 0 1 1-3.5-7.1"/><path d="M21 4v6h-6"/></svg>',
			'energy'    => '<svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
			'hepa'      => '<svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-12V5l-8-3-8 3v5c0 8 8 12 8 12z"/><path d="M9 12l2 2 4-4"/></svg>',
		);
		?>
		<ul
			class="flex flex-wrap items-center justify-center gap-3 sm:gap-4 mb-10 hero-fade-up"
			style="animation-delay: 150ms;"
			aria-label="<?php echo esc_attr( implode( ', ', array_column( $emifree_es_chips, 'label' ) ) ); ?>"
		>
			<?php foreach ( $emifree_es_chips as $emifree_es_chip ) :
				$emifree_es_chip_icon = isset( $emifree_es_chip_icons[ $emifree_es_chip['icon'] ] ) ? $emifree_es_chip_icons[ $emifree_es_chip['icon'] ] : '';
				// Zwei der drei Chips navigieren jetzt:
				//   - 'cycle' (Selbstreinigend)   → #technology (Anker auf
				//     derselben Seite, Smooth-Scroll in header.js)
				//   - 'hepa'  (HEPA-Filter)       → /de/wissen/
				//     hepa-filter-cnc-industrielle-werkstaetten/ — die
				//     neue HEPA-Artikel-Landingpage. Cross-Page-Link,
				//     also voller Seitenwechsel (kein Smooth-Scroll).
				// 'energy' (Energiesparend) bleibt ein dekorativer <span>.
				// Erkennung erfolgt über den Icon-Typ (übersetzungs-
				// unabhängig) statt über den Label-Text. href + aria-
				// label-Suffix variieren pro Linkziel, damit Screenreader
				// und Nutzer wissen, wohin der Chip führt.
				$emifree_es_chip_href          = '';
				$emifree_es_chip_aria_suffix   = '';
				$emifree_es_chip_data_link_key = '';
				if ( 'cycle' === $emifree_es_chip['icon'] ) {
					$emifree_es_chip_href          = '#technology';
					$emifree_es_chip_aria_suffix   = __( 'ver la tecnología que hay detrás', 'emifree-landing' );
					$emifree_es_chip_data_link_key = 'cycle';
				} elseif ( 'hepa' === $emifree_es_chip['icon'] ) {
					$emifree_es_chip_href          = home_url( '/es/conocimiento/filtros-hepa-cnc-talleres-industriales/' );
					$emifree_es_chip_aria_suffix   = __( 'saber más sobre los filtros HEPA en talleres de CNC', 'emifree-landing' );
					$emifree_es_chip_data_link_key = 'hepa';
				}
				$emifree_es_chip_is_link = ( '' !== $emifree_es_chip_href );
				$emifree_es_chip_tag     = $emifree_es_chip_is_link ? 'a' : 'span';
				$emifree_es_chip_attrs   = $emifree_es_chip_is_link
					? ' href="' . esc_url( $emifree_es_chip_href ) . '" data-emifree-chip-link="' . esc_attr( $emifree_es_chip_data_link_key ) . '" aria-label="' . esc_attr( $emifree_es_chip['label'] ) . ' — ' . esc_attr( $emifree_es_chip_aria_suffix ) . '"'
					: '';
				$emifree_es_chip_classes = 'inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 backdrop-blur-sm px-4 py-2 text-sm sm:text-base font-medium text-white whitespace-nowrap transition-all duration-200'
					. ( $emifree_es_chip_is_link
						? ' hover:bg-white/20 hover:border-white/45 focus-visible:bg-white/20 focus-visible:border-white/45 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/70 focus-visible:ring-offset-2 focus-visible:ring-offset-black/30 cursor-pointer no-underline'
						: '' );
				?>
				<li>
					<<?php echo $emifree_es_chip_tag; ?><?php echo $emifree_es_chip_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, attrs built from allowlisted icon kind, escaped values. ?> class="<?php echo esc_attr( $emifree_es_chip_classes ); ?>">
						<?php if ( '' !== $emifree_es_chip_icon ) : ?>
							<span class="text-blue-300 flex items-center justify-center"><?php echo $emifree_es_chip_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, closed allowlist above, no user input. ?></span>
						<?php endif; ?>
						<?php echo esc_html( $emifree_es_chip['label'] ); ?>
					</<?php echo $emifree_es_chip_tag; ?>>
				</li>
			<?php endforeach; ?>
		</ul>

		<?php /* Secondary CTA, quiet underlined link, mirrors EN.
		   Sits between keywords and primary CTA. text-shadow lifts the
		   small underlined text off bright frames. mb-8 below gives a
		   clear gap before the primary button. */ ?>
		<a
			href="#technology"
			class="text-white underline underline-offset-4 decoration-white/70 hover:decoration-white hover:text-white text-sm sm:text-base font-medium transition-colors duration-200 hero-fade-up mb-8"
			style="animation-delay: 300ms; text-shadow: 0 1px 2px rgba(0,0,0,0.5), 0 2px 6px rgba(0,0,0,0.4);"
		>
			Ver la tecnología que hay detrás →
		</a>

		<?php /* Primary CTA, single dominant button at the bottom of the
		   stack, mirrors EN. Anchors to #contact. No arrow on the button
		   label, visual weight stays on the "¡Contáctenos!" text. */ ?>
		<a
			href="#contact"
			class="bg-gradient-to-r from-blue-700 to-cyan-500 text-white px-10 py-5 rounded-full font-semibold text-xl flex items-center justify-center transition-all duration-300 shadow-lg hover:shadow-xl hero-fade-up"
			style="animation-delay: 450ms; background-image: linear-gradient(90deg, #1d4ed8 0%, #06b6d4 100%); background-color: #2563eb;"
		>
			¡Contáctenos!
		</a>
	</div>

	<?php /* ----- Scroll cue -----
	   German twin of the cue in section-hero.php: a way down from the
	   full-screen hero to the next section. See the English template for
	   the placement notes. */ ?>
	<a
		href="#promo-banner"
		class="absolute left-1/2 z-30 -translate-x-1/2 bottom-[150px] md:bottom-[clamp(120px,15vh,160px)] flex h-10 w-10 md:h-11 md:w-11 items-center justify-center rounded-full border border-white/25 bg-white/10 text-white/80 backdrop-blur-sm transition-colors duration-300 hover:border-white/60 hover:bg-white/20 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-transparent"
		aria-label="<?php echo esc_attr( 'Weiter scrollen zum nächsten Abschnitt' ); ?>"
	>
		<svg class="emifree-scroll-cue-arrow w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
			<path d="M12 5v14"></path>
			<path d="m19 12-7 7-7-7"></path>
		</svg>
	</a>

	<!-- Client logos strip -->
	<div class="absolute left-0 right-0 z-20 w-full" style="bottom: clamp(24px, 5vh, 48px);">
		<div class="max-w-5xl mx-auto px-4">
			<p class="text-white/60 text-[10px] sm:text-xs uppercase tracking-wider mb-2 text-center">
				La confianza de los líderes del sector
			</p>
			<div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-3 sm:flex-nowrap sm:gap-6 md:gap-8 lg:gap-12">
				<?php
				$emifree_hero_logos = array(
					array( 'name' => 'Mercedes-Benz', 'file' => 'mb_svg.svg',       'max' => 'clamp(28px, 4.5vw, 50px)' ),
					array( 'name' => 'BMW',           'file' => 'bmw.svg',          'max' => 'clamp(30px, 5vw, 55px)' ),
					array( 'name' => 'GM',            'file' => 'gm.svg',           'max' => 'clamp(30px, 5vw, 55px)' ),
					array( 'name' => 'NSK',           'file' => 'NSK.svg',          'max' => 'clamp(45px, 8vw, 100px)' ),
					array( 'name' => 'Knorr-Bremse',  'file' => 'knorr.svg',        'max' => 'clamp(60px, 11vw, 130px)' ),
					array( 'name' => 'Siemens',       'file' => 'siemens_logo.svg', 'max' => 'clamp(55px, 9vw, 100px)' ),
				);
				foreach ( $emifree_hero_logos as $emifree_logo ) :
					?>
					<div class="flex items-center justify-center w-[30%] sm:w-auto h-6 sm:h-8 md:h-10 grayscale opacity-50 hover:grayscale-0 hover:opacity-100 transition-all duration-300">
						<?php /* width/height attrs + aspect-ratio style give the
						   browser a reserved box for the lazy-loaded SVG, so
						   the swap-in doesn't shift the row. The actual rendered
						   size is still clamped by max-width inline. Mirrors EN. */ ?>
						<img
							src="<?php echo esc_url( get_template_directory_uri() . '/assets/logo_clients/' . $emifree_logo['file'] ); ?>"
							alt="<?php echo esc_attr( $emifree_logo['name'] ); ?>"
							class="h-full w-auto object-contain brightness-0 invert"
							style="max-width: <?php echo esc_attr( $emifree_logo['max'] ); ?>; aspect-ratio: 200 / 80;"
							loading="lazy"
							decoding="async"
							width="200"
							height="80"
						>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>

</section>