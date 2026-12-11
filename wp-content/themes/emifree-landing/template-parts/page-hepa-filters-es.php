<?php
/**
 * Page body, ES: /es/conocimiento/filtros-hepa-cnc-talleres-industriales/
 *
 * Variante española de page-hepa-filters.php (EN). Misma estructura
 * (hero con galería + título + CTA + 4 puntos de introducción, luego 5
 * secciones H2 y, al final, un CTA de cierre), con los textos
 * traducidos.
 *
 * ----- NOTA SOBRE LA TRADUCCIÓN -----
 * Los textos en español de esta página y de los helpers compartidos
 * (inc/products-page-helpers.php) se prepararon para la rama ES y
 * deben revisarse editorialmente antes de la publicación pública.
 *
 * ----- Helpers compartidos -----
 * emifree_get_hepa_hero_intro() y emifree_get_hepa_cta() sólo
 * conocen las variantes 'en' y 'de', por lo que aquí se definen las
 * cadenas en español de forma local (mismo contenido, mismo orden) en
 * lugar de llamar al helper. Cuando el helper compartido incorpore la
 * rama 'es', estas dos variables locales pueden replaced por las
 * llamadas al helper sin más cambios.
 *
 * Renders template-parts/page-hepa-filters-es.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/products-page-helpers.php';

$emifree_uri         = get_template_directory_uri() . '/assets/products/hepa/';
$emifree_gallery     = emifree_get_hepa_gallery();

/*
 * Los textos alternativos de la galería vienen en inglés desde el
 * helper compartido (emifree_get_hepa_gallery() no tiene variante de
 * idioma), así que aquí se sustituyen por las descripciones en
 * español. Se conservan los nombres de archivo del helper para que las
 * dos variantes apunten siempre a las mismas imágenes.
 */
$emifree_gallery_alt_es = array(
	'hepa-1.webp' => 'Primer plano del medio filtrante HEPA, estructura hexagonal en panal con separadores blancos',
	'hepa-2.webp' => 'Cartucho filtrante HEPA, vista en ángulo de la unidad completa, carcasa metálica blanca con frente en panal',
	'hepa-3.webp' => 'Cartucho filtrante HEPA, vista frontal, marco metálico blanco con el medio filtrante plegado a la vista',
);
foreach ( $emifree_gallery as $emifree_gallery_key => $emifree_gallery_photo ) {
	if ( isset( $emifree_gallery_alt_es[ $emifree_gallery_photo['filename'] ] ) ) {
		$emifree_gallery[ $emifree_gallery_key ]['alt'] = $emifree_gallery_alt_es[ $emifree_gallery_photo['filename'] ];
	}
}

/*
 * Los 4 puntos de introducción del hero y la etiqueta del CTA, en
 * español (traducción de las variantes alemanas del helper
 * compartido, que hoy no tiene rama 'es').
 */
$emifree_hero_intro = array(
	array(
		'label' => 'Control del polvo fino',
		'body'  => 'Reduce el polvo fino en suspensión en talleres de CNC y entornos industriales: una de varias capas de protección.',
	),
	array(
		'label' => 'Una capa, no un sustituto',
		'body'  => 'El HEPA complementa la aspiración en la fuente, las encapsulaciones y la ventilación local de extracción, pero no las sustituye.',
	),
	array(
		'label' => 'Primero la seguridad',
		'body'  => 'El polvo combustible (madera, aluminio, plástico) exige equipos certificados con protección contra explosiones y un prefiltro.',
	),
	array(
		'label' => 'Elegir la configuración adecuada',
		'body'  => 'El caudal, la prefiltración y el control de la pérdida de presión deben ajustarse al tamaño de la sala y a la carga de polvo.',
	),
);
$emifree_cta         = 'Solicitar un presupuesto';

$emifree_contact_url = home_url( '/es/?quote=hepa#contact' );
?>

<div class="min-h-screen bg-white">

	<div id="hero" class="bg-slate-50 border-b border-slate-200 scroll-mt-20">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-12">
			<a href="<?php echo esc_url( home_url( '/es/' ) ); ?>" class="inline-flex items-center gap-2 text-blue-700 hover:text-blue-800 font-medium mb-6 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 rounded">
				<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
					<path d="M19 12H5"></path>
					<path d="m12 19-7-7 7-7"></path>
				</svg>
				Volver al inicio
			</a>

			<nav aria-label="Migas de pan" class="mb-8 text-sm text-slate-500">
				<ol class="flex flex-wrap items-center gap-1">
					<li><a href="<?php echo esc_url( home_url( '/es/' ) ); ?>" class="hover:text-blue-700">Inicio</a></li>
					<li aria-hidden="true">/</li>
					<li><a href="<?php echo esc_url( home_url( '/es/#knowledge' ) ); ?>" class="hover:text-blue-700">Conocimiento</a></li>
					<li aria-hidden="true">/</li>
					<li><a href="<?php echo esc_url( home_url( '/es/conocimiento/filtros-hepa-cnc-talleres-industriales/' ) ); ?>" class="hover:text-blue-700">Filtros HEPA</a></li>
				</ol>
			</nav>

			<div class="grid grid-cols-1 md:grid-cols-2 gap-10 lg:gap-16 items-center">

				<?php /* Columna izquierda: galería */ ?>
				<div>
					<div data-emifree-gallery class="rounded-2xl overflow-hidden bg-slate-100 border border-slate-200">
						<div class="aspect-[4/3] flex items-center justify-center p-6">
							<img
								data-emifree-gallery-main
								src="<?php echo esc_url( $emifree_uri . $emifree_gallery[0]['filename'] ); ?>"
								alt="<?php echo esc_attr( $emifree_gallery[0]['alt'] ); ?>"
								class="max-w-full max-h-full object-contain transition-opacity duration-300"
								decoding="async"
							>
						</div>

						<div role="tablist" aria-label="Fotos del producto" class="grid grid-cols-3 gap-2 p-2 bg-slate-50 border-t border-slate-200">
							<?php foreach ( $emifree_gallery as $emifree_idx => $emifree_photo ) : ?>
								<button
									type="button"
									role="tab"
									data-emifree-thumb
									data-thumb-src="<?php echo esc_url( $emifree_uri . $emifree_photo['filename'] ); ?>"
									data-thumb-alt="<?php echo esc_attr( $emifree_photo['alt'] ); ?>"
									aria-label="<?php echo esc_attr( $emifree_photo['alt'] ); ?>"
									aria-current="<?php echo 0 === $emifree_idx ? 'true' : 'false'; ?>"
									class="aspect-[4/3] rounded-lg overflow-hidden bg-white border-2 border-transparent hover:border-blue-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 transition-all duration-200 <?php echo 0 === $emifree_idx ? 'is-active' : ''; ?>"
								>
									<img
										src="<?php echo esc_url( $emifree_uri . $emifree_photo['filename'] ); ?>"
										alt=""
										class="w-full h-full object-contain p-2"
										loading="lazy" decoding="async"
									>
								</button>
							<?php endforeach; ?>
						</div>
					</div>
				</div>

				<?php /* Columna derecha: título + CTA + introducción */ ?>
				<div class="relative min-h-[280px] md:min-h-[320px]">
					<p class="text-sm font-semibold uppercase tracking-wider text-blue-700 mb-3">Filtración HEPA</p>
					<h1 class="text-4xl md:text-5xl font-bold text-zinc-900 mb-5 leading-tight">Filtros HEPA en talleres de CNC e industriales: uso, límites y seguridad</h1>
					<a
						href="<?php echo esc_url( $emifree_contact_url ); ?>"
						class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white font-semibold px-6 py-3 rounded-full shadow-md hover:shadow-lg transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 mb-6"
					>
						<?php echo esc_html( $emifree_cta ); ?>
						<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
							<path d="M5 12h14"></path>
							<path d="m12 5 7 7-7 7"></path>
						</svg>
					</a>
					<ul class="space-y-3 text-base md:text-lg text-slate-600 leading-relaxed">
						<?php foreach ( $emifree_hero_intro as $emifree_feature ) : ?>
							<li>
								<strong class="text-zinc-900"><?php echo esc_html( $emifree_feature['label'] ); ?>:</strong>
								<?php echo esc_html( $emifree_feature['body'] ); ?>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>

			</div>
		</div>
	</div>

	<?php /* ----- Cuerpo: 5 secciones H2 + CTA de cierre -----

	   Las 5 secciones reflejan exactamente el orden de la versión EN. Las
	   afirmaciones técnicas se han tomado de la fuente en markdown
	   (HEPA_SECTIONMD.md) y sólo se han localizado lingüísticamente.

	   Los identificadores de sección (#hepa-best-uses, #hepa-limitations,
	   …) son lingüísticamente neutros y coinciden con la página EN, de
	   modo que un eventual índice de contenidos (ampliación futura)
	   pueda usar los mismos anclajes en ambas versiones. */ ?>

	<div class="bg-white">
		<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-20 relative">
			<?php /* The promo rail stands NEXT to this narrow reading
			   column (in the page margin), not inside it. */ ?>
			<?php get_template_part( 'template-parts/partials/skyscraper-banner', null, array( 'placement' => 'outside' ) ); ?>

			<section id="hepa-best-uses" class="mb-12 scroll-mt-20">
				<h2 class="text-3xl md:text-4xl font-bold text-zinc-900 mb-6">Ámbitos de aplicación</h2>
				<ul class="space-y-3 text-lg text-slate-700 leading-relaxed list-disc pl-6">
					<li><strong class="text-zinc-900">Mecanizado CNC:</strong> reduce los polvos suspendidos de metal, plástico, madera y materiales compuestos. Un filtro HEPA es capaz de filtrar del aire incluso las partículas más pequeñas (0,12&ndash;0,25&nbsp;micrómetros) con una eficacia del 99,95&nbsp;%: ideal para los aerosoles finos que se generan en estos procesos.</li>
					<li><strong class="text-zinc-900">Fresado de madera:</strong> retiene los polvos residuales finos; el MDF, el contrachapado, etc. conviene aspirarlos directamente en la máquina.</li>
					<li><strong class="text-zinc-900">Plásticos y materiales compuestos:</strong> limpia los polvos finos e irritantes del aire ambiente; la aspiración en la fuente sigue siendo indispensable.</li>
					<li><strong class="text-zinc-900">Rectificado, pulido y acabado de superficies:</strong> retiene el polvo fino que se extiende más allá de la zona de trabajo.</li>
				</ul>
			</section>

			<section id="hepa-limitations" class="mb-12 scroll-mt-20">
				<h2 class="text-3xl md:text-4xl font-bold text-zinc-900 mb-6">Límites</h2>
				<ul class="space-y-3 text-lg text-slate-700 leading-relaxed list-disc pl-6">
					<li>El HEPA filtra partículas, no gases ni vapores.</li>
					<li>La niebla de aceite, los vapores de refrigerante, el humo de soldadura y los vapores de disolventes y productos químicos exigen <a href="<?php echo esc_url( home_url( '/es/productos/filtracion-mecanica/' ) ); ?>" class="text-blue-700 hover:text-blue-800 underline">separadores de niebla</a>, aspiración de humo de soldadura, filtros de carbón activo o ventilación local de extracción.</li>
					<li>Los polvos grasientos o pegajos obstruyen el HEPA con rapidez. Utilice un prefiltro y, si es necesario, añada un prefiltro de coalescencia o de niebla.</li>
				</ul>
			</section>

			<section id="hepa-selection-checklist" class="mb-12 scroll-mt-20">
				<h2 class="text-3xl md:text-4xl font-bold text-zinc-900 mb-6">Lista de comprobación para la selección</h2>
				<ul class="space-y-3 text-lg text-slate-700 leading-relaxed list-disc pl-6">
					<li>Ajuste el caudal o el caudal de aire limpio al tamaño de la sala y a la carga de polvo.</li>
					<li>Coloque un prefiltro delante del HEPA; si hace falta, añada un prefiltro de carbón activo o de niebla.</li>
					<li>Con polvo combustible (madera, aluminio, algunos plásticos), utilice únicamente equipos certificados con protección contra explosiones.</li>
					<li>Coloque la unidad favoreciendo una buena circulación del aire, con la boca de aspiración lejos de las fuentes principales de polvo.</li>
					<li>Vigile la pérdida de presión; cambie el prefiltro con regularidad y el HEPA según las indicaciones del fabricante.</li>
					<li>Compruebe la idoneidad para el material, el riesgo de incendio o explosión y las normas de seguridad locales.</li>
				</ul>
			</section>

			<section id="hepa-safety-note" class="mb-12 scroll-mt-20 border-l-4 border-red-500 bg-red-50 p-6 rounded-r-lg">
				<h2 class="text-3xl md:text-4xl font-bold text-zinc-900 mb-4 flex items-center gap-3">
					<svg class="w-8 h-8 text-red-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
						<path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
						<line x1="12" y1="9" x2="12" y2="13"></line>
						<line x1="12" y1="17" x2="12.01" y2="17"></line>
					</svg>
					Nota de seguridad
				</h2>
				<p class="text-lg text-slate-800 leading-relaxed">
					El polvo combustible puede acumularse en el interior de los equipos HEPA o en las conductos y representar un riesgo de incendio o de explosión. Un equipo HEPA estándar no es suitable para ello sin más. Utilice únicamente equipos certificados con toma de tierra, limpieza adecuada y protección contra explosiones.
				</p>
			</section>

			<section id="hepa-practical-setup" class="mb-12 scroll-mt-20">
				<h2 class="text-3xl md:text-4xl font-bold text-zinc-900 mb-6">Configuración práctica</h2>
				<ol class="space-y-3 text-lg text-slate-700 leading-relaxed list-decimal pl-6">
					<li>Recoja la mayor parte del polvo directamente en la máquina CNC mediante aspiración o encapsulamiento.</li>
					<li>Utilice una unidad ventilador-filtro HEPA para las partículas finas en suspensión en el aire ambiente.</li>
					<li>Prevea una ventilación general de la sala para el aire fresco, así como la evacuación del calor y de los gases.</li>
					<li>Utilice un prefiltro y compruebe el estado del filtro con regularidad.</li>
					<li>Mantenga limpios los filtros, los suelos, las superficies de apoyo y las conductos.</li>
				</ol>
			</section>

			<?php /* CTA de cierre: apunta al mismo formulario de contacto
			   que el CTA del hero (con ?quote=hepa), de modo que el campo
			   Subject del cliente de correo quede rellenado. */ ?>
			<div class="mt-16 text-center bg-slate-50 border border-slate-200 rounded-2xl p-8 md:p-12">
				<h2 class="text-2xl md:text-3xl font-bold text-zinc-900 mb-4">¿Necesita ayuda para elegir la configuración HEPA adecuada para su taller?</h2>
				<p class="text-lg text-slate-600 mb-6 max-w-2xl mx-auto">
					Hable con nuestro equipo sobre el caudal, los prefiltros y la protección contra explosiones para su taller concreto.
				</p>
				<a
					href="<?php echo esc_url( $emifree_contact_url ); ?>"
					class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white font-semibold px-8 py-4 rounded-full shadow-md hover:shadow-lg transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2"
				>
					<?php echo esc_html( $emifree_cta ); ?>
					<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
						<path d="M5 12h14"></path>
						<path d="m12 5 7 7-7 7"></path>
					</svg>
				</a>
			</div>

		</div>
	</div>

</div>

<?php /* Galería: JS de intercambio de miniaturas, idéntico al de la página EN. */ ?>
<script type="module">
	const emifreeGallery = document.querySelector('[data-emifree-gallery]');
	if (emifreeGallery) {
		const emifreeMain = emifreeGallery.querySelector('[data-emifree-gallery-main]');
		const emifreeThumbs = emifreeGallery.querySelectorAll('[data-emifree-thumb]');
		emifreeThumbs.forEach((emifreeThumb) => {
			emifreeThumb.addEventListener('click', () => {
				const emifreeSrc = emifreeThumb.getAttribute('data-thumb-src');
				const emifreeAlt = emifreeThumb.getAttribute('data-thumb-alt');
				if (emifreeSrc) {
					emifreeMain.style.opacity = '0';
					setTimeout(() => {
						emifreeMain.setAttribute('src', emifreeSrc);
						if (emifreeAlt) {
							emifreeMain.setAttribute('alt', emifreeAlt);
						}
						emifreeMain.style.opacity = '1';
					}, 150);
				}
				emifreeThumbs.forEach((t) => {
					t.classList.remove('is-active');
					t.setAttribute('aria-current', 'false');
				});
				emifreeThumb.classList.add('is-active');
				emifreeThumb.setAttribute('aria-current', 'true');
			});
		});
	}
</script>
