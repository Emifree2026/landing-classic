<?php
/**
 * Knowledge section, German.
 *
 * Hard-coded translation of section-knowledge.php.
 *
 * Die Chip-Zeile ist keine Tablist mehr. Seit dem 2026-12-07 sind
 * die vier Chips einfache Links, jeder auf seine eigene crawlable
 * Seite:
 *
 *   Technische Leitfäden → /de/blog/
 *   Über uns               → /de/wissen/ueber-uns/
 *   Broschüren             → /de/wissen/downloads/
 *   Kostenlose Rechner    → /de/wissen/tools/
 *
 * Auf der Startseite ist kein Chip "ausgewählt" — kein Chip trägt
 * aria-current, es gibt kein role="tab" / role="tabpanel" und kein
 * Umschalt-JS mehr.
 *
 * Darunter rendert die Sektion eine Featured-Karte (den HEPA-Artikel).
 *
 * Die Panels "Über uns" und "Broschüren" weiter unten sind Altlasten
 * der früheren In-Page-Tabs: verborgen und unerreichbar, weil ihre
 * Inhalte jetzt auf den verlinkten eigenen Seiten liegen.
 */
emifree_require_section_data( 'knowledge' );

// Icon map, identical SVG paths to the English version, inlined so
// the German template is self-contained.
$emifree_knowledge_icons = array(
	'book-open'      => '<path d="M12 7v14"></path><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H4a1 1 0 0 1-1-1z"></path><path d="M21 18a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1h-7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h7a1 1 0 0 0 1-1z"></path>',
	'users'          => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path>',
	'download'       => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line>',
	'award'          => '<circle cx="12" cy="8" r="6"></circle><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>',
	'book-marked'    => '<path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H19a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H6.5a1 1 0 0 1 0-5H20"></path><polyline points="9 10 11 12 13 10"></polyline>',
	'leaf'           => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19.2 2.96c1.4 1 2 5.04 2 7.04 0 5.52-4.48 10-10 10Z"></path><path d="M2 21c0-3 1.85-5.36 5.08-6"></path>',
	'shield'         => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>',
	'settings'       => '<path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"></path><circle cx="12" cy="12" r="3"></circle>',
	'target'         => '<circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="6"></circle><circle cx="12" cy="12" r="2"></circle>',
	'file-text'      => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><line x1="10" y1="9" x2="8" y2="9"></line>',
	'chevron-right'  => '<path d="m9 18 6-6-6-6"></path>',
	'arrow-right'    => '<path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path>',
	'calendar'       => '<rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line>',
	'clock'          => '<circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline>',
	'wrench'         => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>',
);

// German catalog PDFs, same shape as English, with German catalog entries.
$emifree_catalog_uri = get_template_directory_uri() . '/assets/catalog/';
$emifree_catalog_pdfs = array(
	// Nov 2026 print edition (v2) with the manometer drawings. The
	// German file carries no language suffix (…_v2.pdf), the English
	// one ends in _EN — that is how the customer supplied them, keep
	// the pairing as is.
	array(
		'name'      => 'ECO AIR Cleaner Catalog — November 2026',
		'filename'  => 'emifree_eco_air_cleaner_manometer_print_Nov_2026_v2_EN.pdf',
		'size'      => '3.9 MB',
		'lang'      => 'EN',
		'available' => true,
		'url'       => $emifree_catalog_uri . 'emifree_eco_air_cleaner_manometer_print_Nov_2026_v2_EN.pdf',
	),
	array(
		'name'      => 'ECO AIR Cleaner Katalog — November 2026',
		'filename'  => 'emifree_eco_air_cleaner_manometer_print_Nov_2026_v2.pdf',
		'size'      => '3.5 MB',
		'lang'      => 'DE',
		'available' => true,
		'url'       => $emifree_catalog_uri . 'emifree_eco_air_cleaner_manometer_print_Nov_2026_v2.pdf',
	),
	// EARIA-1000-Broschüren des Kunden vom 2026-12-04. Die
	// deutsche Datei heißt "Broschuere" (ohne Umlaut, ASCII) und
	// endet auf _DE, die englische auf _EN_2026 — so geliefert,
	// die Zuordnung nicht "aufräumen".
	array(
		'name'      => 'EARIA 1000 Product Brochure — 2026',
		'filename'  => 'emifree_EARIA_1000_electrostatic_brochure_EN_2026.pdf',
		'size'      => '5.3 MB',
		'lang'      => 'EN',
		'available' => true,
		'url'       => $emifree_catalog_uri . 'emifree_EARIA_1000_electrostatic_brochure_EN_2026.pdf',
	),
	array(
		'name'      => 'EARIA 1000 Produktbroschüre — 2026',
		'filename'  => 'emifree_EARIA_1000_Elektrostatische_Filtration_Broschuere_DE.pdf',
		'size'      => '5.2 MB',
		'lang'      => 'DE',
		'available' => true,
		'url'       => $emifree_catalog_uri . 'emifree_EARIA_1000_Elektrostatische_Filtration_Broschuere_DE.pdf',
	),
);

// Chip-Konfiguration. Jeder Eintrag trägt sein eigenes `href` auf die
// crawlable DE-Unterseite, damit die Chips echte <a>-Links sind (siehe
// das EN-Pendant section-knowledge.php für die Begründung). Der Slug
// für "Über uns" ist "ueber-uns" (ASCII-sicher), siehe href unten.
$emifree_knowledge_tabs = array(
	'blog'      => array(
		'label' => 'Technische Leitfäden',
		'icon'  => 'book-open',
		'href'  => home_url( '/de/blog/' ),
	),
	'about'     => array(
		'label' => 'Über uns',
		'icon'  => 'users',
		'href'  => home_url( '/de/wissen/ueber-uns/' ),
	),
	'downloads' => array(
		'label' => 'Broschüren',
		'icon'  => 'download',
		'href'  => home_url( '/de/wissen/downloads/' ),
	),
);
?>

<section id="knowledge" class="pt-6 md:pt-10 pb-12 md:pb-16 bg-white scroll-mt-20">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

		<div class="text-center mb-8 md:mb-10">
			<h2 class="text-4xl md:text-5xl font-bold text-zinc-900 mb-6">
				Ressourcen &amp; <span class="text-blue-700">Wissen</span>
			</h2>
			<p class="text-xl text-slate-600 max-w-3xl mx-auto">
				Wählen Sie unten eine Kategorie, um auf technische Leitfäden, kostenlose Größenrechner und Produktbroschüren zuzugreifen.
			</p>
		</div>

		<div class="flex flex-nowrap overflow-x-auto md:overflow-visible justify-start md:justify-center gap-3 md:gap-4 mb-12" role="group" aria-label="Wissenszentrum-Bereiche">
			<?php /* Die vier Chips sind einfache Links auf die vier Ziele
			   des Wissenszentrums: das Blog-Archiv, die Über-uns-Seite,
			   die Downloads-Seite und die Rechner. Jeder Chip navigiert —
			   auf der Startseite ist kein Chip "ausgewählt", also trägt
			   keiner einen aktuellen Zustand.
			   Der Abschnitt darunter zeigt den ausgewählten Artikel; die
			   Blöcke Über uns und Broschüren liegen auf ihren eigenen
			   Seiten, wohin diese Links führen. */ ?>
			<?php foreach ( $emifree_knowledge_tabs as $emifree_ktab_key => $emifree_ktab ) :
				$emifree_ktab_href = isset( $emifree_ktab['href'] ) ? $emifree_ktab['href'] : home_url( '/de/wissen/' . $emifree_ktab_key . '/' );
				?>
				<a
					href="<?php echo esc_url( $emifree_ktab_href ); ?>"
					class="emifree-knowledge-chip shrink-0 px-5 md:px-8 py-4 rounded-full font-semibold transition-all duration-300 flex items-center gap-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2"
				>
					<svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
						<?php echo $emifree_knowledge_icons[ $emifree_ktab['icon'] ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, SVG markup, controlled. ?>
					</svg>
					<?php echo esc_html( $emifree_ktab['label'] ); ?>
				</a>
			<?php endforeach; ?>

			<?php /* Rechner-Chip — das vierte Ziel, die Werkzeugseite.
			   Er steht in derselben Zeile wie die anderen, auf gleicher
			   Ebene. */ ?>
			<a
				href="<?php echo esc_url( home_url( '/de/wissen/tools/' ) ); ?>"
				class="emifree-knowledge-chip shrink-0 px-5 md:px-8 py-4 rounded-full font-semibold transition-all duration-300 flex items-center gap-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2"
			>
				<svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
					<?php echo $emifree_knowledge_icons['wrench']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, SVG markup, controlled. ?>
				</svg>
				Kostenlose Rechner
				<svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
					<path d="M5 12h14"></path>
					<path d="m12 5 7 7-7 7"></path>
				</svg>
			</a>
		</div>

		<?php /* ----- Featured-Artikel-Block -----
		   Die Chips oben sind einfache Links auf die vier Ziele des
		   Wissenszentrums, deshalb ist dieser Block ein normaler
		   Abschnitt und kein tabpanel: es gibt keine Tablist mehr,
		   die ihn besitzt, und role="tabpanel" ohne eine ist ungültiges
		   ARIA.

		   Die Panels Über uns und Broschüren weiter unten sind Altlasten
		   der früheren In-Page-Tabs. Sie bleiben verborgen und unerreichbar
		   — ihre Inhalte liegen jetzt auf /de/wissen/ueber-uns/ und
		   /de/wissen/downloads/, wohin die beiden Chips führen. */ ?>
		<div
			id="emifree-panel-blog"
			data-emifree-panel="blog"
			class="emifree-knowledge-panel"
		>
			<h3 class="text-2xl md:text-3xl font-bold text-zinc-900 flex items-center gap-3 mb-8">
				<svg class="w-7 h-7 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
					<?php echo $emifree_knowledge_icons['award']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, SVG markup, controlled. ?>
				</svg>
				Empfohlene Artikel
			</h3>

			<?php
			// HEPA-Leitfaden als Featured-Karte zwischen der
			// "Empfohlene Artikel"-Überschrift oben und dem
			// "Alle Artikel anzeigen"-Button unten. Sie ist der
			// einzige Eintrag in dem Panel (1.6.10: das vorherige
			// 2-Spalten-Blog-Grid wurde entfernt, damit der
			// HEPA-Artikel der alleinige Featured-Eintrag ist,
			// spiegelt das EN-Verhalten).
			// Die Seite ist kein blog_post (CPT) und steht nicht im
			// Legacy-Array emifree_blog_posts() — sie ist eine Knowledge-
			// Unterseite (/de/wissen/hepa-filter-cnc-industrielle-
			// werkstaetten/), also kann emifree_featured_blog_card() nicht
			// wiederverwendet werden (jener Helper hardkodiert
			// /de/blog/{slug}/). Inline hier, damit die HEPA-URL stimmt
			// UND die Karte eine andere visuelle Behandlung bekommen kann
			// (rotes "Sicherheits-Leitfaden"-Pille, passend zum roten
			// Sicherheitshinweis auf der Artikelseite), um zu signalisieren:
			// Editorial-Inhalt, kein Blog-Post.
			//
			// ÜBERSETZUNGSHINWEIS: Die DE-Strings unten sind auto-übersetzt
			// (Stand 2026-10-19) und müssen vor der öffentlichen
			// Veröffentlichung redaktionell gegengelesen werden.
			$emifree_hepa_card = array(
				'url'         => home_url( '/de/wissen/hepa-filter-cnc-industrielle-werkstaetten/' ),
				'hero_src'    => get_template_directory_uri() . '/assets/products/hepa/hepa-1.webp',
				'hero_alt'    => 'HEPA-Filter Nahaufnahme',
				'title'       => 'HEPA-Filter in CNC- &amp; Industriewerkstätten: Einsatz, Grenzen &amp; Sicherheit',
				'category'    => 'Sicherheits-Leitfaden',
				'date'        => '14. Oktober 2026',
				'read_time'   => '6 Min. Lesezeit',
				'excerpt'     => 'Wie HEPA-Filter Feinstaub in CNC- und Industriewerkstätten reduzieren — was sie zurückhalten, was nicht (Gase, Dämpfe, Ölnebel), und welche Sicherheitsregeln für brennbaren Staub vor dem Einbau zu beachten sind.',
			);
			?>

			<?php /* HEPA-Featured-Karte, volle Breite, sitzt zwischen der
			   "Empfohlene Artikel"-Überschrift oben und dem zentrierten
			   "Alle Artikel anzeigen"-Button unten. 5/12-Spalten-Split
			   auf lg+ gibt einen horizontalen Karten-Body (Bild links,
			   Text rechts); auf Mobile stapelt es vertikal. Die Karte
			   ist ein Direktlink zur HEPA-Knowledge-Unterseite (nicht
			   /de/blog/{slug}/, daher kann emifree_featured_blog_card()
			   hier nicht wiederverwendet werden). Sie ist der einzige
			   Eintrag in dem Panel (1.6.10: das vorherige
			   2-Spalten-Blog-Grid wurde entfernt, damit der HEPA-Artikel
			   der alleinige Featured-Eintrag ist, spiegelt das
			   EN-Verhalten). */ ?>
			<a
				href="<?php echo esc_url( $emifree_hepa_card['url'] ); ?>"
				class="group block bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 mb-8 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2"
				aria-label="<?php echo esc_attr( 'Artikel lesen: ' . wp_strip_all_tags( $emifree_hepa_card['title'] ) ); ?>"
			>
				<div class="grid grid-cols-1 lg:grid-cols-5">
					<div class="lg:col-span-2 aspect-video lg:aspect-auto bg-gradient-to-br from-slate-100 to-blue-50 relative overflow-hidden">
						<img
							src="<?php echo esc_url( $emifree_hepa_card['hero_src'] ); ?>"
							alt="<?php echo esc_attr( $emifree_hepa_card['hero_alt'] ); ?>"
							class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
							loading="lazy"
							decoding="async"
							width="1280"
							height="720"
						>
						<span class="absolute top-4 left-4 bg-red-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
							<?php echo esc_html( $emifree_hepa_card['category'] ); ?>
						</span>
					</div>
					<div class="lg:col-span-3 p-6 lg:p-8 flex flex-col justify-center">
						<div class="flex items-center gap-4 text-sm text-slate-500 mb-3">
							<span class="inline-flex items-center gap-1">
								<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
									<?php echo $emifree_knowledge_icons['calendar']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</svg>
								<?php echo esc_html( $emifree_hepa_card['date'] ); ?>
							</span>
							<span class="inline-flex items-center gap-1">
								<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
									<?php echo $emifree_knowledge_icons['clock']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</svg>
								<?php echo esc_html( $emifree_hepa_card['read_time'] ); ?>
							</span>
						</div>
						<h3 class="text-2xl lg:text-3xl font-bold text-zinc-900 mb-3 group-hover:text-blue-700 transition-colors">
							<?php echo wp_kses_post( $emifree_hepa_card['title'] ); ?>
						</h3>
						<p class="text-slate-600 mb-4 text-base lg:text-lg">
							<?php echo esc_html( $emifree_hepa_card['excerpt'] ); ?>
						</p>
						<span class="inline-flex items-center gap-1 text-blue-700 font-medium">
							Artikel lesen
							<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
								<?php echo $emifree_knowledge_icons['chevron-right']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</svg>
						</span>
					</div>
				</div>
			</a>

		</div>

		<?php /* ----- Panel B: Über uns (Altlast der früheren In-Page-
		   Tabs — verborgen und unerreichbar; der Chip "Über uns" führt
		   jetzt nach /de/wissen/ueber-uns/) ----- */ ?>
		<div
			id="emifree-panel-about"
			data-emifree-panel="about"
			class="hidden emifree-knowledge-panel"
		>
			<?php /* Unsere Geschichte, 2-column grid */ ?>
			<div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16 items-center">
				<div>
					<h3 class="text-2xl md:text-3xl font-bold text-zinc-900 flex items-center gap-3 mb-6">
						<svg class="w-7 h-7 text-blue-700" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
							<?php echo $emifree_knowledge_icons['book-marked']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</svg>
						Unsere Geschichte
					</h3>
					<p class="text-lg text-slate-600 mb-6 leading-relaxed">
						Die 2010 in Berlin gegründete Emifree GmbH entstand aus der Vision, Filtrationslösungen zu entwickeln, die industrielle Leistungsfähigkeit mit ökologischer Verantwortung verbinden. Was als kleines Engineering-Team mit Fokus auf CNC-Bearbeitungsanwendungen begann, ist heute ein weltweit führender Anbieter von Luftfiltrationstechnologie.
					</p>

					<div class="grid grid-cols-3 gap-6">
						<?php
						$emifree_stats = array(
							array( 'value' => '2010',  'label' => 'Gegründet' ),
							array( 'value' => '500+',  'label' => 'Kunden weltweit' ),
							array( 'value' => '15+',   'label' => 'Länder' ),
						);
						foreach ( $emifree_stats as $emifree_stat ) :
							?>
							<div class="text-center">
								<div class="text-3xl font-bold text-blue-700 mb-1"><?php echo esc_html( $emifree_stat['value'] ); ?></div>
								<div class="text-sm text-slate-600"><?php echo esc_html( $emifree_stat['label'] ); ?></div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="bg-gradient-to-br from-blue-100 to-cyan-50 rounded-3xl p-8 flex flex-col items-center justify-center aspect-video">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/icons/berlin.png' ); ?>" alt="Standort Berlin" class="w-20 h-20 object-contain">
					<p class="text-lg font-semibold text-zinc-900 mt-4">Mit Sitz in Berlin, Deutschland</p>
					<p class="text-sm text-slate-600">Bedient die Industrie weltweit seit 2010</p>
				</div>
			</div>

			<?php /* Unsere Mission, 4 value cards */ ?>
			<div class="mb-16 text-center">
				<h3 class="text-2xl md:text-3xl font-bold text-zinc-900 mb-4">Unsere Mission</h3>
				<p class="text-lg text-slate-600 max-w-3xl mx-auto mb-12">
					Wir glauben, dass saubere Luft ein Grundrecht an jedem Arbeitsplatz ist. Unsere Mission ist die Entwicklung innovativer Filtrationstechnologien, die Mitarbeiter schützen, die Umweltbelastung reduzieren und Industrien helfen, nachhaltiger zu arbeiten.
				</p>

				<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 text-left">
					<?php
					$emifree_values = array(
						array(
							'icon'  => 'leaf',
							'title' => 'Nachhaltigkeit',
							'desc'  => 'Entwicklung von Produkten, die den ökologischen Fußabdruck minimieren',
						),
						array(
							'icon'  => 'shield',
							'title' => 'Sicherheit zuerst',
							'desc'  => 'Schutz der Gesundheit der Mitarbeiter durch bewährte Filtrationseffizienz',
						),
						array(
							'icon'  => 'settings',
							'title' => 'Innovation',
							'desc'  => 'Kontinuierliche Verbesserung unserer Technologie und Prozesse',
						),
						array(
							'icon'  => 'target',
							'title' => 'Zuverlässigkeit',
							'desc'  => 'Konstante Leistung, auf die sich unsere Kunden verlassen können',
						),
					);
					foreach ( $emifree_values as $emifree_value ) :
						?>
						<div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-lg transition-all duration-300">
							<div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-4">
								<svg class="w-6 h-6 text-blue-700" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
									<?php echo $emifree_knowledge_icons[ $emifree_value['icon'] ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</svg>
							</div>
							<h4 class="font-semibold text-zinc-900 mb-2"><?php echo esc_html( $emifree_value['title'] ); ?></h4>
							<p class="text-sm text-slate-600"><?php echo esc_html( $emifree_value['desc'] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<?php /* Vertraut von Branchenführern, client strip */ ?>
			<div class="bg-slate-100 rounded-3xl p-8 text-center">
				<h3 class="text-2xl md:text-3xl font-bold text-zinc-900 mb-6">Vertraut von Branchenführern</h3>
				<div class="flex flex-wrap justify-center gap-x-8 gap-y-3 items-center">
					<?php
					$emifree_clients = array(
						'Mercedes-Benz',
						'BMW',
						'General Motors',
						'NSK Bearings',
						'Knorr-Bremse',
						'Siemens',
						'Bosch',
						'ThyssenKrupp',
					);
					foreach ( $emifree_clients as $emifree_client_name ) :
						?>
						<span class="text-lg font-semibold text-slate-500 hover:text-slate-800 transition-colors duration-200">
							<?php echo esc_html( $emifree_client_name ); ?>
						</span>
					<?php endforeach; ?>
				</div>
			</div>
		</div>

		<?php /* ----- Panel C: Broschüren (Altlast der früheren In-Page-
		   Tabs — verborgen und unerreichbar; der Chip "Broschüren"
		   führt jetzt nach /de/wissen/downloads/) ----- */ ?>
		<div
			id="emifree-panel-downloads"
			data-emifree-panel="downloads"
			class="hidden emifree-knowledge-panel"
		>
			<h3 class="text-2xl md:text-3xl font-bold text-zinc-900 flex items-center gap-3 mb-8">
				<svg class="w-7 h-7 text-blue-700" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
					<?php echo $emifree_knowledge_icons['book-open']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</svg>
				Broschüren
			</h3>

			<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
				<?php foreach ( $emifree_catalog_pdfs as $emifree_pdf ) :
					$emifree_has_link = ! empty( $emifree_pdf['available'] ) && ! empty( $emifree_pdf['url'] );
					$emifree_open    = $emifree_has_link
						? '<a href="' . esc_url( $emifree_pdf['url'] ) . '" download class="bg-white rounded-xl p-6 shadow-sm border border-slate-100 hover:shadow-lg hover:border-blue-200 transition-all duration-300 group block focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">'
						: '<div class="bg-white rounded-xl p-6 shadow-sm border border-slate-100 opacity-60 cursor-not-allowed" aria-disabled="true">';
					$emifree_close   = $emifree_has_link ? '</a>' : '</div>';
					echo $emifree_open; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, controlled opening tag.
					?>
					<div class="w-12 h-12 bg-blue-100 <?php echo $emifree_has_link ? 'group-hover:bg-blue-700' : ''; ?> rounded-xl flex items-center justify-center mb-4 transition-colors duration-300">
						<svg class="w-6 h-6 text-blue-700 <?php echo $emifree_has_link ? 'group-hover:text-white' : ''; ?> transition-colors duration-300" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
							<?php echo $emifree_knowledge_icons['file-text']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</svg>
					</div>
					<h4 class="text-zinc-900 font-semibold mb-2 leading-snug">
						<?php echo esc_html( $emifree_pdf['name'] ); ?>
						<?php if ( ! $emifree_has_link ) : ?>
							<span class="text-slate-500 font-normal">(demnächst verfügbar)</span>
						<?php endif; ?>
					</h4>
					<div class="flex items-center justify-between text-sm text-slate-500">
						<span><?php echo esc_html( $emifree_pdf['size'] ); ?></span>
						<span class="bg-slate-100 px-2 py-0.5 rounded text-xs font-semibold"><?php echo esc_html( $emifree_pdf['lang'] ); ?></span>
					</div>
					<?php
					echo $emifree_close; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, controlled closing tag.
				endforeach; ?>
			</div>

			<div class="rounded-3xl p-8 md:p-12 text-white text-center" style="background: linear-gradient(90deg, #1d4ed8 0%, #06b6d4 100%);">
				<h3 class="text-2xl md:text-3xl font-bold mb-4">Benötigen Sie individuelle Dokumentation?</h3>
				<p class="text-lg text-blue-100 mb-8 max-w-2xl mx-auto">
					Sie finden nicht, was Sie suchen? Kontaktieren Sie unser technisches Team für individuelle Datenblätter, CAD-Zeichnungen oder spezifische Dokumentation für Ihre Anwendung.
				</p>
				<a
					href="<?php echo esc_url( home_url( '/de/#contact' ) ); ?>"
					class="inline-flex items-center gap-2 bg-white text-blue-700 px-8 py-4 rounded-full font-semibold hover:bg-blue-50 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2"
				>
					Technischen Support kontaktieren
					<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
						<?php echo $emifree_knowledge_icons['arrow-right']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</svg>
				</a>
			</div>
		</div>

	</div>
</section>