<?php
/**
 * Technology data + SVG icons.
 *
 * Mirrors src/components/Technology.jsx from the React app. Two
 * filtration technologies (ECO AIR, EARIA), each with a selector card
 * (badge, title, subtitle, description, bullet list, scroll anchor) and
 * a Process section (title, subtitle, 3 or 4 step entries with image
 * filename + caption).
 *
 * Icons are inline SVG paths from lucide-react (24x24 viewBox,
 * stroke-based), no external icon library required.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'emifree_technology_icons' ) ) :
	function emifree_technology_icons() {
		return array(
			'check'      => '<path d="M21.801 10A10 10 0 1 1 17 3.335"></path><path d="m9 11 3 3L22 4"></path>',
			'move-right' => '<path d="M18 8L22 12L18 16"></path><path d="M2 12H22"></path>',
			'arrow-right'=> '<path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path>',
		);
	}
endif;

if ( ! function_exists( 'emifree_tech_image_dimensions' ) ) :
	/**
	 * Map of card image filename → intrinsic [width, height] in pixels.
	 *
	 * Used by the section templates to emit width/height attributes on
	 * each <img>, so the lazy-loaded card images reserve their box at
	 * first paint and don't trigger CLS when they decode.
	 *
	 * The step images (Step 1-4, Step1.1/Step2.1) were dropped from
	 * this map on 2026-12-01 along with the "How it works" panels
	 * that used them; the two card images below are all that remain.
	 * A missing key falls back to a 1:1 reserve.
	 *
	 * @return array<string, array{0:int,1:int}>
	 */
	function emifree_tech_image_dimensions() {
		return array(
			'Step3_clean.webp'        => array( 1024, 1024 ),
			'spikedblade_closeup.jpg' => array( 1888, 1280 ),
		);
	}
endif;

if ( ! function_exists( 'emifree_technologies' ) ) :
	/**
	 * The two filtration technologies, as data for the selector cards.
	 *
	 * 2026-12-01: the section was simplified. The bullet lists and the
	 * two "How it works" panels (process title, subtitle, step list,
	 * auto-cycling carousel) are gone; each card now carries ONE image
	 * instead — the ECO AIR self-cleaning stage and the EARIA spiked-
	 * blade ionizer — which is what the customer asked for.
	 *
	 * 2026-12-07: the card copy changed again. The title is now the TYPE
	 * of filtration ("Mechanical Filtration" / "Electrostatic Filtration")
	 * and the product name is shown as its logo — the wordmark from the
	 * dedicated landing page — instead of as text. The old subtitle and
	 * description paragraphs are gone; each card states its key claim
	 * instead (`claim`), which is set in bold for the mechanical line
	 * because the self-cleaning system is the most important spec of
	 * that technology.
	 */
	function emifree_technologies() {
		return array(
			'eco-air' => array(
				'badge'           => 'Best for Oil Mist & Emulsions',
				'badge_bg'        => 'bg-amber-100',
				'badge_text'      => 'text-amber-800',
				'title'           => 'Mechanical Filtration',
				// The whole card links to the dedicated landing page.
				'url'             => home_url( '/en/products/mechanical/' ),
				// Wordmark of the product, taken from the dedicated
				// landing page. Path is relative to assets/products/.
				'logo'            => 'mechanical/eco_air_final.png',
				'logo_alt'        => 'ECO AIR Cleaner',
				// The two wordmarks have very different amounts of
				// transparent padding around the letters: the ECO AIR
				// artwork fills only 65.6% of its canvas height, the
				// EARIA one 98.2%. At the same canvas height the
				// EARIA letters therefore rendered ~50% taller than
				// the ECO AIR ones. These heights make the LETTERS
				// the same size, which is what has to match.
				'logo_height'     => 'h-11',
				// Only the key phrase is emphasised, so the claim is
				// rendered through wp_kses_post() (which keeps <strong>
				// and strips everything else).
				'claim'           => 'Forget frequent manual maintenance with our automatic <strong>self-cleaning</strong> system',
				// The self-cleaning stage: AI-generated, so the EU AI Act
				// Art. 50 badge rides on it (see inc/ai-disclosure.php).
				'card_image'      => 'Step3_clean.webp',
				'card_image_alt'  => 'Self-cleaning nozzles rinse the separation medium and recycle the collected oil',
				'inquiry_type'    => 'eco-air',
			),
			'earia' => array(
				'badge'           => 'Best for Smoke & Fine Aerosols',
				'badge_bg'        => 'bg-purple-100',
				'badge_text'      => 'text-purple-800',
				'title'           => 'Electrostatic Filtration',
				// The whole card links to the dedicated landing page.
				'url'             => home_url( '/en/products/electrostatic/' ),
				'logo'            => 'electrostatic/earia_final.png',
				'logo_alt'        => 'EARIA',
				// Smaller canvas, same letter height as the ECO AIR
				// wordmark — see the note on the eco-air entry.
				'logo_height'     => 'h-7',
				'claim'           => 'Eliminates broken wires and the unplanned shutdowns thanks to our <strong>spiked-blade technology</strong>',
				// A real photograph of the spiked-blade ionizer, so no
				// AI disclosure badge (the registry only lists the
				// generated artwork).
				'card_image'      => 'spikedblade_closeup.jpg',
				'card_image_alt'  => 'Close-up of the ionizer spiked blades that charge the particles without any wire to break',
				'inquiry_type'    => 'earia',
			),
		);
	}
endif;
