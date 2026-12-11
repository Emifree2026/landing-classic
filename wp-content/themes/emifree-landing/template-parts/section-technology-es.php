<?php
/**
 * Technology section, German.
 *
 * Hard-coded translation of section-technology.php. ECO AIR + EARIA
 * selector cards (each with one process image) and a CTA card routing
 * to inquiry + knowledge.
 *
 * 2026-12-01: the two "So funktioniert es"-Panels, die Bullet-Listen
 * und die "So funktioniert es"-Sprünge wurden auf Kundenwunsch
 * entfernt — der Abschnitt war verwirrend. Übrig bleiben Einleitung,
 * die beiden Karten mit je einem Bild und der CTA.
 *
 * Der Inquiry-CustomEvent wird von assets/js/sections/technology.js
 * behandelt, sprachneutral und identisch im deutschen Markup.
 */
emifree_enqueue_section_script( 'technology' );

$emifree_tech_uri = get_template_directory_uri() . '/assets/tech/';
// Die Produkt-Wortmarken liegen bei den übrigen Produkt-Assets, je
// Technologie ein eigener Ordner (mechanical/, electrostatic/).
$emifree_tech_products_uri = get_template_directory_uri() . '/assets/products/';

// Intrinsic dimensions per image, mirrors emifree_tech_image_dimensions()
// in inc/technology.php (the EN template reads from there; this DE
// template is self-contained and so carries its own copy). Used to
// emit width/height on each <img> so lazy-loaded card images reserve
// their box and don't trigger CLS. Keyed by filename.
$emifree_tech_dims = array(
	'Step3_clean.webp'        => array( 1024, 1024 ),
	'spikedblade_closeup.jpg' => array( 1888, 1280 ),
);

$emifree_tech_icons = array(
	'check'      => '<path d="M21.801 10A10 10 0 1 1 17 3.335"></path><path d="m9 11 3 3L22 4"></path>',
	'move-right' => '<path d="M18 8L22 12L18 16"></path><path d="M2 12H22"></path>',
	'arrow-right'=> '<path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path>',
);

$emifree_technologies = array(
	'eco-air' => array(
		'badge'           => 'Ideal para niebla de aceite y emulsiones',
		'badge_bg'        => 'bg-amber-100',
		'badge_text'      => 'text-amber-800',
		'title'           => 'Filtración mecánica',
		// Die gesamte Karte verlinkt auf die dedizierte Landingpage.
		'url'             => home_url( '/es/productos/filtracion-mecanica/' ),
		// Wortmarke des Produkts, von der dedizierten Landingpage.
		// Pfad relativ zu assets/products/.
		'logo'            => 'mechanical/eco_air_final.png',
		'logo_alt'        => 'ECO AIR Cleaner',
		// Die beiden Wortmarken haben sehr unterschiedliche
		// transparente Ränder um die Buchstaben: das ECO-AIR-Motiv
		// füllt nur 65,6% der Kanonhöhe, das EARIA-Motiv 98,2%. Bei
		// gleicher Kanonhöhe erschienen die EARIA-Buchstaben daher
		// rund 50% höher. Diese Höhen machen die BUCHSTABEN gleich
		// groß — darauf kommt es an.
		'logo_height'     => 'h-11',
		// Die Kernaussage der jeweiligen Technologie. Bei der
		// mechanischen Linie ist nur die Schlüsselphrase
		// hervorgehoben; der Claim wird deshalb über
		// wp_kses_post() ausgegeben (behält <strong>, entfernt
		// alles andere). Die Betonung spiegelt die englische Karte.
		'claim'           => 'Olvide la mantenimiento manual frecuente con nuestro <strong>sistema de autolimpieza</strong> automático',
		// Die Selbstreinigungs-Stufe: KI-generiert, deshalb sitzt
		// hier das Art.-50-Badge (siehe inc/ai-disclosure.php).
		'card_image'      => 'Step3_clean.webp',
		'card_image_alt'  => 'Las tochas de autolimpieza aclarar el medio de separación y reciclan el aceite recolectado',
	),
	'earia' => array(
		'badge'           => 'Ideal para humo y aerosoles finos',
		'badge_bg'        => 'bg-purple-100',
		'badge_text'      => 'text-purple-800',
		'title'           => 'Filtración electrostática',
		// Die gesamte Karte verlinkt auf die dedizierte Landingpage.
		'url'             => home_url( '/es/productos/filtracion-electrostatica/' ),
		'logo'            => 'electrostatic/earia_final.png',
		'logo_alt'        => 'EARIA',
		// Kleinere Kanon, gleiche Buchstabenhöhe wie die
		// ECO-AIR-Wortmarke — siehe Notiz beim eco-air-Eintrag.
		'logo_height'     => 'h-7',
		'claim'           => 'Elimina los alambres rotos y las paradas no planificadas gracias a nuestra <strong>tecnología de lámina con púas</strong>',
		// Ein echtes Foto des Spikelblatt-Ionisators, deshalb ohne
		// KI-Badge (das Register listet nur generierte Grafiken).
		'card_image'      => 'spikedblade_closeup.jpg',
		'card_image_alt'  => 'Primer plano de los ionizadores de lámina con púas, que cargan las partículas sin un alambre que pueda romperse',
	),
);
?>

<section id="technology" class="py-10 md:py-16 bg-slate-50 md:bg-gradient-to-br md:from-slate-50 md:via-white md:to-blue-50 scroll-mt-20">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

		<?php /* ----- Block 1: Hero / Decision Intro ----- */ ?>
		<div class="text-center mb-8">
			<h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">
				Elija la <span class="text-blue-700">tecnología de filtración</span> adecuada para su proceso
			</h2>
			<p class="text-lg md:text-xl text-slate-600 max-w-3xl mx-auto">
				Ya sean niebla de aceite, emulsiones, humo o aerosoles ultrafinos, nuestros sistemas de filtración ofrecen un aire más limpio, menos mantenimiento y un rendimiento estable.
			</p>
		</div>

		<?php /* ----- Block 2: Technology Selector Cards ----- */ ?>
		<div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8 mb-10">
			<?php foreach ( $emifree_technologies as $emifree_t_key => $emifree_t ) : ?>
				<a
					href="<?php echo esc_url( $emifree_t['url'] ); ?>"
					class="group block bg-white rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-300 p-6 border border-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2"
				>
					<?php /* Karte: Bild + Text. Auf Smartphones steht das
					   Bild OBEN über die volle Kartenhöhe (die
					   2-Spalten-Aufteilung ließ es als 145px-Vorschau
					   neben einer ebenfalls engen Textspalte); ab md
					   stehen beide nebeneinander, wobei das Bild den
					   größeren Anteil bekommt und damit das Hauptmotiv
					   der Karte bleibt.
					   Das 4:3-Panel zeigt beide Bilder vollständig: kein
					   Beschnitt, keine Verzerrung, und die beiden Karten
					   stehen auf gleicher Höhe.
					   Das Art.-50-Badge sitzt auf dem Panel und kommt aus
					   dem Register (inc/ai-disclosure.php): die
					   ECO-AIR-Stufe ist generierte Grafik und bekommt
					   das Label, das EARIA-Foto ist eine echte Aufnahme
					   und bekommt keines. */ ?>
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
							<?php /* Der Produktname steht als Logo — der
							   Wortmarke von der dedizierten
							   Landingpage — nicht als Text; die
							   Überschrift darüber nennt die Art der
							   Filtration. */ ?>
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
							<?php /* Der "Mehr anzeigen"-Hinweis aus dem
							   Produktabschnitt (section-products-de.php),
							   angepasst: die Karte selbst ist der Link,
							   deshalb ein span — ein verschachteltes <a>
							   wäre ungültiges HTML. Ab md wird er auf
							   Höhe null eingeklappt und bei Hover /
							   Tastaturfokus eingeblendet, kostet also
							   keinen Platz zwischen den Karten; auf
							   Smartphones bleibt er im Fluss und ist
							   immer sichtbar, dort gibt es kein Hover.
							   (Einklappen statt absolut positionieren:
							   die beiden Karten tragen unterschiedlich
							   hohe Logos, eine absolute Position würde
							   bei einer der Karten über dem Text
							   liegen.)
							   Der Pfeil rückt bei Hover / Fokus nach
							   rechts, was die `group`-Klasse der Karte
							   auslöst. */ ?>
							<span class="flex items-center gap-2 mt-4 md:mt-0 text-sm font-semibold text-blue-700 overflow-hidden transition-all duration-300 md:h-0 md:opacity-0 md:group-hover:h-6 md:group-hover:opacity-100 md:group-focus-visible:h-6 md:group-focus-visible:opacity-100">
								Ver más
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

		<?php /* Block 3 (die beiden "So funktioniert es"-Panels mit
		   Schrittlisten, Auto-Karussell und Sprungbuttons) wurde am
		   2026-12-01 entfernt: der Kunde fand den Abschnitt verwirrend
		   und wollte die Kästen entfernt haben. Stattdessen trägt jede
		   Auswahlkarte jetzt ein Prozessbild (siehe Block 2), und das
		   Schrittwechsel-JS in assets/js/sections/technology.js wurde
		   auf den verbleibenden Inquiry-CTA gekürzt. */ ?>

		<?php /* ----- Block 4: CTA Section ----- */ ?>
		<div class="px-0 py-0">
			<div class="max-w-4xl mx-auto rounded-3xl shadow-xl p-6 md:p-8 text-center bg-blue-50">
				<h3 class="text-2xl md:text-3xl font-bold text-slate-900">
					¿No está seguro de qué tecnología de filtración se ajusta a su aplicación?
				</h3>
				<div class="flex justify-center mt-6">
					<button
						type="button"
						data-emifree-inquiry="technology"
						class="px-6 py-3.5 min-h-[44px] inline-flex items-center justify-center border border-slate-300 bg-white rounded-full font-medium text-slate-800 hover:bg-slate-50 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2"
					>
						Solicitar una recomendación gratuita de un experto
					</button>
				</div>
			</div>
		</div>

	</div>
</section>