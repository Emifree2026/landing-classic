<?php
/**
 * Technology section, ECO AIR + EARIA selector cards (each with one
 * process image) and a CTA card routing to inquiry + knowledge.
 *
 * 2026-12-01: the two "How it works" Process panels, the bullet lists
 * and the "Learn How It Works" anchors were removed at the customer's
 * request — the section read as confusing. What remains is the intro,
 * the two cards with a single image each, and the CTA.
 *
 * The inquiry CustomEvent is handled by assets/js/sections/technology.js,
 * enqueued in functions.php when this section template is loaded.
 */

require_once get_template_directory() . '/inc/i18n.php';
emifree_require_section_data( 'technology' );
emifree_enqueue_section_script( 'technology' );

$emifree_tech_uri = get_template_directory_uri() . '/assets/tech/';
// The product wordmarks live next to the other per-product assets, one
// folder per line (mechanical/, electrostatic/).
$emifree_tech_products_uri = get_template_directory_uri() . '/assets/products/';
$emifree_tech_icons = emifree_technology_icons();
$emifree_technologies = emifree_technologies();
$emifree_tech_dims = function_exists( 'emifree_tech_image_dimensions' ) ? emifree_tech_image_dimensions() : array();
?>

<section id="technology" class="py-10 md:py-16 bg-slate-50 md:bg-gradient-to-br md:from-slate-50 md:via-white md:to-blue-50 scroll-mt-20">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

		<?php /* ----- Block 1: Hero / Decision Intro ----- */ ?>
		<div class="text-center mb-8">
			<h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">
				Choose the Right <span class="text-blue-700">Filtration Technology</span> for Your Process
			</h2>
			<p class="text-lg md:text-xl text-slate-600 max-w-3xl mx-auto">
				Whether you handle oil mist, emulsions, smoke, or ultra-fine aerosols, our filtration
				systems deliver cleaner air, lower maintenance, and stable performance.
			</p>
		</div>

		<?php /* ----- Block 2: Technology Selector Cards ----- */ ?>
		<div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8 mb-10">
			<?php foreach ( $emifree_technologies as $emifree_t_key => $emifree_t ) : ?>
				<a
					href="<?php echo esc_url( $emifree_t['url'] ); ?>"
					class="group block bg-white rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-300 p-6 border border-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2"
				>
					<?php /* Card: image + copy. On phones the image sits
					   ON TOP at the full card width (the 2-column
					   split left it a 145px thumbnail beside an equally
					   cramped text column); from md up they are side by
					   side, with the image taking the wider share so it
					   reads as the card's main visual.
					   The 4:3 panel keeps both images whole — no
					   cropping, no distortion — and the two cards line
					   up. The EU AI Act Art. 50 badge rides on the panel
					   and is registry-driven (inc/ai-disclosure.php):
					   the ECO AIR stage is generated artwork and gets the
					   label, the EARIA photo is a real photograph and
					   gets none. */ ?>
					<div class="grid grid-cols-1 md:grid-cols-[1.15fr_1fr] gap-5 items-center">
						<figure class="relative rounded-2xl overflow-hidden bg-slate-100 aspect-[4/3] flex items-center justify-center p-2">
							<?php
							$emifree_card_image_url = $emifree_tech_uri . $emifree_t['card_image'];
							$emifree_card_dims     = isset( $emifree_tech_dims[ $emifree_t['card_image'] ] )
								? $emifree_tech_dims[ $emifree_t['card_image'] ]
								: array( 1024, 1024 );
							echo emifree_ai_disclosure_badge( $emifree_card_image_url ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, badge markup is built from escaped parts.
							?>
							<img
								src="<?php echo esc_url( $emifree_card_image_url ); ?>"
								alt="<?php echo esc_attr( $emifree_t['card_image_alt'] ); ?>"
								width="<?php echo esc_attr( $emifree_card_dims[0] ); ?>"
								height="<?php echo esc_attr( $emifree_card_dims[1] ); ?>"
								loading="lazy"
								decoding="async"
								class="w-full h-full object-contain"
							>
						</figure>
						<div>
							<span class="inline-block px-3 py-1 rounded-full <?php echo esc_attr( $emifree_t['badge_bg'] ); ?> <?php echo esc_attr( $emifree_t['badge_text'] ); ?> text-xs font-semibold mb-3">
								<?php echo esc_html( $emifree_t['badge'] ); ?>
							</span>
							<?php /* The product name is shown as its logo —
							   the wordmark from the dedicated landing page —
							   rather than as text; the heading above it
							   carries the TYPE of filtration. */ ?>
							<img
								src="<?php echo esc_url( $emifree_tech_products_uri . $emifree_t['logo'] ); ?>"
								alt="<?php echo esc_attr( $emifree_t['logo_alt'] ); ?>"
								width="1400"
								height="331"
								loading="lazy"
								decoding="async"
								class="<?php echo esc_attr( $emifree_t['logo_height'] ); ?> w-auto mb-3"
							>
							<h3 class="text-xl font-bold text-slate-900">
								<?php echo esc_html( $emifree_t['title'] ); ?>
							</h3>
							<p class="text-slate-600 text-base mt-2">
								<?php echo wp_kses_post( $emifree_t['claim'] ); ?>
							</p>
							<?php /* The "Learn more" cue from the product
							   section (section-products.php), adapted:
							   the card itself is the link, so this is a
							   span — a nested <a> would be invalid HTML.
							   From md up it collapses to zero height and
							   fades in on hover / keyboard focus, so it
							   costs no space between the cards; on
							   phones it stays in the flow and is always
							   visible, since there is no hover there.
							   (Collapsing rather than absolutely
							   positioning it: the two cards carry
							   different logo heights, so an absolute
							   position would overlap the claim on one
							   of them.)
							   The arrow nudges right on hover / focus,
							   which the card's `group` class drives. */ ?>
							<span class="flex items-center gap-2 mt-4 md:mt-0 text-sm font-semibold text-blue-700 overflow-hidden transition-all duration-300 md:h-0 md:opacity-0 md:group-hover:h-6 md:group-hover:opacity-100 md:group-focus-visible:h-6 md:group-focus-visible:opacity-100">
								Learn more
								<svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1 group-focus-visible:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<path d="M5 12h14"></path>
									<path d="m12 5 7 7-7 7"></path>
								</svg>
							</span>
						</div>
					</div>
				</a>
			<?php endforeach; ?>
		</div>

		<?php /* Block 3 (the side-by-side "How it works" panels with their
		   step lists, auto-cycling carousels and "Learn How It Works"
		   anchors) was removed on 2026-12-01: the customer found the
		   section confusing and asked for the two boxes to go. Each
		   selector card now carries one process image instead (see
		   Block 2), and the step-switching JS in
		   assets/js/sections/technology.js was trimmed to the inquiry
		   CTA that remains. */ ?>

		<?php /* ----- Block 4: CTA Section ----- */ ?>
		<div class="px-0 py-0">
			<div class="max-w-4xl mx-auto rounded-3xl shadow-xl p-6 md:p-8 text-center bg-blue-50">
				<h3 class="text-2xl md:text-3xl font-bold text-slate-900">
					Not sure which filtration technology fits your application?
				</h3>
				<div class="flex justify-center mt-6">
					<button
						type="button"
						data-emifree-inquiry="technology"
						class="px-6 py-3.5 min-h-[44px] inline-flex items-center justify-center border border-slate-300 bg-white rounded-full font-medium text-slate-800 hover:bg-slate-50 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2"
					>
						Get free expert recommendation
					</button>
				</div>
			</div>
		</div>

	</div>
</section>
