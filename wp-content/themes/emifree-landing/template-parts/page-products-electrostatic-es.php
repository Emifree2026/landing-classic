<?php
/**
 * Product page body, ES: /es/productos/filtracion-electrostatica/
 *
 * Variante española de template-parts/page-products-electrostatic-de.php.
 * Misma estructura, mismo orden de secciones; sólo cambian las
 * cadenas, los enlaces internos y las imágenes con texto incrustado.
 *
 *  - Texto del hero: "Separación de partículas submicrónicas" +
 *    descripción en español.
 *  - Columna derecha del hero: título → CTA "Solicitar un
 *    presupuesto" → párrafo introductorio. El CTA va justo antes del
 *    párrafo (sin chips de aplicaciones en el hero).
 *  - La banda del hero lleva id="hero": el 1.er elemento de
 *    navegación "Ir arriba" sirve a la vez de ancla del scroll-spy y
 *    de destino del salto "volver arriba".
 *  - Navegación de secciones: raíl vertical derecho en lg+, botón
 *    flotante "Ir arriba" en <lg; orden Ir arriba / Dimensiones /
 *    Principio de filtración / Especificación / Garantía / Catálogo.
 *    No hay sección de presupuesto propia — el CTA del hero es el
 *    único camino de conversión desde 2026-10.
 *  - La sección se llama "Principio de filtración" desde 2026-12-01
 *    (ancla id="filtration-principle", antes "Leistungskurve"): en
 *    lugar del diagrama de caída de rendimiento muestra el esquema
 *    del principio de filtración.
 *  - Planos: para el 3. plano no existe variante en español, por lo
 *    que se usa la versión EN.
 *  - Esquema del principio de filtración: el archivo EN (los rótulos
 *    "Filtration Principle" están incrustados en la imagen).
 *  - Distintivo de garantía: no hay distintivo en español, por lo que
 *    se usa el archivo EN.
 *  - Galería: rotación automática cada 5 s, en pausa con hover / foco
 *    de teclado / cuando queda fuera de la pantalla; respeta
 *    prefers-reduced-motion.
 *  - Enlaces cruzados: mecánica / polvos.
 *
 * Los datos (galería, planos, especificación) están en línea en este
 * archivo: el helper compartido inc/products-page-helpers.php sólo
 * tiene ramas 'en' y 'de' y lo edita el integrador, así que el
 * español no puede salir de él. En cuanto el helper acepte 'es',
 * estas tablas pueden volver a llamarse desde aquí.
 *
 * Como en la versión EN: la galería y el submenú son JS inline al
 * final del archivo (type="module"), sin enqueue externo.
 *
 * Sección de catálogo: añadida el 2026-12-04 con el PDF descargable
 * del cliente. Va entre la sección de garantía y la franja de
 * enlaces cruzados (patrón de la plantilla mecánica); el raíl
 * derecho de navegación recibió su punto "Catálogo".
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/products-page-helpers.php';

// Véase template-parts/page-products-electrostatic.php para el
// motivo del reparto de las URI (electrostatic/ para el logotipo, la
// carpeta superior para las 3 fotos de producto que también usa la
// tarjeta de productos de la portada). Los PNG de especificación
// por idioma (earia_EN.png / earia_DE_final2.png) siguen en disco
// como referencia, pero ya no se renderizan — la sección de
// especificación usa ahora una tabla HTML estructurada (abajo),
// igual que su gemela mecánica.
$emifree_uri               = get_template_directory_uri() . '/assets/products/electrostatic/';
$emifree_photos_uri        = get_template_directory_uri() . '/assets/products/';

// Galería: mismas fotos que la versión DE, con textos alternativos
// en español.
$emifree_gallery           = array(
	array(
		'filename' => 'fotoe1.webp',
		'alt'      => 'Electroseparador EARIA, vista frontal',
	),
	array(
		'filename' => 'fotoe2.webp',
		'alt'      => 'Electroseparador EARIA, vista lateral con la puerta abatible abierta',
	),
	array(
		'filename' => 'fotoe3.webp',
		'alt'      => 'Electroseparador EARIA, detalle de la bisagra',
	),
);

// Tabla de especificaciones: mismas filas y valores que la versión DE,
// con las etiquetas en español. Los valores numéricos, las unidades
// y las designaciones de modelo no se tocan.
$emifree_specs_rows        = array(
	array(
		'label'   => 'Designación',
		'basic'   => 'EAR-10-CS-X',
		'premium' => 'EAR-10-CS-X',
	),
	array(
		'label'   => 'Dimensiones',
		'basic'   => '818 x 466 x 566 mm (L x W x H)',
		'premium' => '818 x 466 x 566 mm [L x W x H]',
	),
	array(
		'label'   => 'Caudal de aire',
		'basic'   => 'ajustable, hasta 1000 m³/h',
		'premium' => 'ajustable, hasta 1000 m³/h',
	),
	array(
		'label'   => 'Ajuste del caudal de aire',
		'basic'   => 'mediante potenciómetro',
		'premium' => 'vía panel táctil',
	),
	array(
		'label'   => 'Alimentación eléctrica',
		'basic'   => '1-Ph. 230 V 50/60 Hz',
		'premium' => '3-Ph. 400 V 50/60 Hz',
	),
	array(
		'label'   => 'Potencia',
		'basic'   => '0,4 kW',
		'premium' => '0,5 kW',
	),
	array(
		'label'   => 'Clase de protección',
		'basic'   => 'IP54',
		'premium' => 'IP54',
	),
	array(
		'label'   => 'Ruido',
		'basic'   => '68 dB',
		'premium' => '68 dB',
	),
	array(
		'label'   => 'Conexión de tubería',
		'basic'   => 'DN 200 mm',
		'premium' => 'DN 200 mm',
	),
	array(
		'label'   => 'Color estándar',
		'basic'   => 'RAL 9002 (opc. otros colores RAL)',
		'premium' => 'RAL 9002 (opc. otros colores RAL)',
	),
	array(
		'label'   => 'Peso',
		'basic'   => '120 kg',
		'premium' => '130 kg',
	),
	array(
		'label'   => 'Prefiltro',
		'basic'   => '✓',
		'premium' => '✓',
	),
	array(
		'label'   => 'Sistema de limpieza',
		'basic'   => '✓',
		'premium' => '✓',
	),
	array(
		'label'   => 'Sistema de control',
		'basic'   => '—',
		'premium' => '✓',
	),
);

// Planos acotados: los dos primeros no llevan texto incrustado; el
// 3. tiene una llamada rotulada y no existe variante en español, por
// lo que se usa la versión EN.
$emifree_dimension_images  = array(
	array(
		'filename' => 'earia-dim-1.jpg',
		'alt'      => 'Dimensiones del EARIA, vista 1 — alzado lateral',
		'uri'      => $emifree_uri . 'earia-dim-1.jpg',
	),
	array(
		'filename' => 'earia-dim-2.jpg',
		'alt'      => 'Dimensiones del EARIA, vista 2 — vista frontal',
		'uri'      => $emifree_uri . 'earia-dim-2.jpg',
	),
	array(
		'filename' => 'earia-dim-3-en.jpg',
		'alt'      => 'Dimensiones del EARIA, vista 3 — vista de montaje, 6 × fijaciones M10',
		'uri'      => $emifree_uri . 'earia-dim-3-en.jpg',
	),
);

// Principio de filtración: un único WebP (los rótulos "Filtration
// Principle" y la leyenda numerada van incrustados en la imagen), por
// eso se usa el archivo EN.
$emifree_filtration_principle = array(
	array(
		'filename' => 'filtration_principle_electro-en.webp',
		'alt'      => 'Principio de filtración: el aire de impulsión con niebla de emulsión y aerosol (1) se separa mediante descarga corona y adhesión a las placas colectoras (2); el aire purificado sale de la unidad como aire de extracción (3).',
		'label'    => '',
		'uri'      => $emifree_uri . 'filtration_principle_electro-en.webp',
	),
);

// Distintivo de garantía: un WebP por idioma (EN "3 YEARS WARRANTY",
// DE "3 JAHRE GARANTIE"), 1343×1791 con canal alfa. No hay
// distintivo en español, por lo que se usa el archivo EN.
$emifree_warranty_badge     = array(
	'url' => $emifree_uri . '3_years_warranty_emifree_cutout.webp',
	'alt' => 'Distintivo de garantía de 3 años de Emifree',
);

// Catálogo: PDF de la brochure EARIA 1000 (7 páginas, 5,3 MB). Se
// ofrece la EDICIÓN ENINGLESA
// (emifree_EARIA_1000_electrostatic_brochure_EN_2026.pdf): no existe
// una brochure en español y la alemana no le sirve a un visitante
// hispanohablante. El texto visible de la tarjeta sí está traducido.
$emifree_brochure_url       = get_template_directory_uri() . '/assets/catalog/emifree_EARIA_1000_electrostatic_brochure_EN_2026.pdf';
$emifree_cta               = 'Solicitar un presupuesto';
$emifree_contact_url       = home_url( '/es/?quote=electrostatic#contact' );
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
					<li><a href="<?php echo esc_url( home_url( '/es/#products' ) ); ?>" class="hover:text-blue-700">Productos</a></li>
					<li aria-hidden="true">/</li>
					<li aria-current="page" class="text-slate-700">Filtración electrostática</li>
				</ol>
			</nav>

			<div class="emifree-magnify-source grid grid-cols-1 md:grid-cols-2 gap-10 lg:gap-16 items-center">

				<div>
					<img
						src="<?php echo esc_url( $emifree_uri . 'earia_final.png' ); ?>"
						alt="Logotipo EARIA"
						class="w-48 md:w-56 h-auto mb-6"
						decoding="async"
					>

					<div data-emifree-gallery class="rounded-2xl overflow-hidden bg-slate-100 border border-slate-200">
						<div class="aspect-[4/3] flex items-center justify-center p-6">
							<img
								data-emifree-gallery-main
								src="<?php echo esc_url( $emifree_photos_uri . $emifree_gallery[0]['filename'] ); ?>"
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
									data-thumb-src="<?php echo esc_url( $emifree_photos_uri . $emifree_photo['filename'] ); ?>"
									aria-label="<?php echo esc_attr( $emifree_photo['alt'] ); ?>"
									aria-current="<?php echo 0 === $emifree_idx ? 'true' : 'false'; ?>"
									class="aspect-[4/3] rounded-lg overflow-hidden bg-white border-2 border-transparent hover:border-blue-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 transition-all duration-200 <?php echo 0 === $emifree_idx ? 'is-active' : ''; ?>"
								>
									<img
										src="<?php echo esc_url( $emifree_photos_uri . $emifree_photo['filename'] ); ?>"
										alt=""
										class="w-full h-full object-contain p-2"
										loading="lazy" decoding="async"
									>
								</button>
							<?php endforeach; ?>
						</div>
					</div>
				</div>

				<div class="relative emifree-zoom-slot min-h-[280px] md:min-h-[320px]">
					<div class="emifree-zoom-text">
						<p class="text-sm font-semibold uppercase tracking-wider text-blue-700 mb-3">Filtración electrostática</p>
						<h1 class="text-4xl md:text-5xl font-bold text-zinc-900 mb-5 leading-tight">Separación de partículas submicrónicas</h1>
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
						<p class="text-lg md:text-xl text-slate-600 leading-relaxed">
							El electroseparador EARIA 1000 m³/h separa directamente en la fuente las partículas submicrónicas —humo, niebla fina y olores industriales—, con caudal ajustable y sistema de control opcional mediante panel táctil.
						</p>
					</div>
					<div class="emifree-zoom-panel" aria-hidden="true">
						<div
							data-emifree-zoom-image
							role="img"
							aria-label="<?php echo esc_attr( $emifree_gallery[0]['alt'] ); ?>"
							class="emifree-zoom-panel__bg"
							style="background-image: url('<?php echo esc_url( $emifree_photos_uri . $emifree_gallery[0]['filename'] ); ?>');"
						></div>
						<span class="emifree-zoom-panel__label">Vista ampliada</span>
					</div>
				</div>

			</div>
		</div>
	</div>

	<div class="hidden lg:flex fixed right-4 xl:right-6 top-1/2 -translate-y-1/2 z-40" style="padding-bottom: env(safe-area-inset-bottom, 0px);">
		<nav aria-label="Secciones de la página" class="flex flex-col items-center gap-1 p-2 bg-white/85 backdrop-blur-xl border border-slate-200/80 shadow-2xl rounded-full">
			<a href="#hero" data-section="hero" class="emifree-product-submenu__link inline-flex items-center justify-center gap-1.5 px-4 py-3 rounded-full text-sm font-semibold text-slate-700 hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 transition-colors whitespace-nowrap">
				<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
					<path d="M12 19V5"></path>
					<path d="m5 12 7-7 7 7"></path>
				</svg>
				Ir arriba
			</a>
			<a href="#dimensions" data-section="dimensions" class="emifree-product-submenu__link inline-flex items-center justify-center px-4 py-3 rounded-full text-sm font-semibold text-slate-700 hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 transition-colors whitespace-nowrap">
				Dimensiones
			</a>
			<a href="#filtration-principle" data-section="filtration-principle" class="emifree-product-submenu__link inline-flex items-center justify-center px-4 py-3 rounded-full text-sm font-semibold text-slate-700 hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 transition-colors whitespace-nowrap">
				Principio de filtración
			</a>
			<a href="#specs" data-section="specs" class="emifree-product-submenu__link inline-flex items-center justify-center px-4 py-3 rounded-full text-sm font-semibold text-slate-700 hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 transition-colors whitespace-nowrap">
				Especificación
			</a>
			<a href="#warranty" data-section="warranty" class="emifree-product-submenu__link inline-flex items-center justify-center px-4 py-3 rounded-full text-sm font-semibold text-slate-700 hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 transition-colors whitespace-nowrap">
				Garantía
			</a>
			<a href="#brochure" data-section="brochure" class="emifree-product-submenu__link inline-flex items-center justify-center px-4 py-3 rounded-full text-sm font-semibold text-slate-700 hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 transition-colors whitespace-nowrap">
				Catálogo
			</a>
			<?php /* El raíl de navegación derecho ya no enlaza a una
			 * sección de presupuesto propia (el CTA del hero es ahora
			 * el único camino de conversión). */ ?>
		</nav>
	</div>

	<a href="#hero" data-emifree-back-to-top
		class="fixed right-4 bottom-4 lg:hidden z-40 inline-flex items-center gap-1.5 px-4 py-3 rounded-full bg-blue-600 text-white text-sm font-semibold shadow-xl ring-1 ring-blue-700/20 hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 transition-colors transition-opacity duration-200 opacity-0 pointer-events-none"
		style="padding-bottom: calc(0.75rem + env(safe-area-inset-bottom, 0px));"
		aria-label="Ir arriba">
		<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
			<path d="M12 19V5"></path>
			<path d="m5 12 7-7 7 7"></path>
		</svg>
		Ir arriba
	</a>

	<section id="dimensions" class="scroll-mt-20 py-16 md:py-20">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<h2 class="text-3xl md:text-4xl font-bold text-zinc-900 mb-4">Dimensiones</h2>
			<p class="text-lg text-slate-600 mb-8 max-w-3xl">
				Planos acotados del electroseparador EARIA 1000 m³/h en la versión estándar y en la versión con panel táctil. Todas las medidas en milímetros.
			</p>
			<div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
				<?php foreach ( $emifree_dimension_images as $emifree_dim ) : ?>
					<figure class="bg-slate-50 border border-slate-200 rounded-2xl p-6 flex items-center justify-center min-h-[280px]">
						<img
							src="<?php echo esc_url( $emifree_dim['uri'] ); ?>"
							alt="<?php echo esc_attr( $emifree_dim['alt'] ); ?>"
							loading="lazy" decoding="async"
							class="max-w-full max-h-[420px] object-contain"
						>
					</figure>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php /* Sección de principio de filtración: EARIA frente a la
		 * filtración por cable convencional — la geometría de púas del
		 * ionizador significa cables que no se rompen ni paradas no
		 * planificadas (texto del cliente, 2026-12-01). Disposición
		 * apilada: título → figura → diagrama. Una sola gráfica WebP
		 * (por idioma), sin rejilla de 2 columnas y sin la leyenda
		 * "1000 m³/h" (la leyenda antigua estaba ajustada a la
		 * variante de pérdida de presión; el nuevo diagrama
		 * comparativo no tiene número de variante).
		 *
		 * Réplica 1:1 de la plantilla EN — el 2026-12-01 la gráfica
		 * se sustituyó por el esquema del principio de filtración
		 * (1711×1231, bastante más alto que el diagrama de 3580×1335
		 * anterior).
		 *
		 * Tamaño (2026-12-04): sin el marco el esquema llenaba el
		 * ancho de la tarjeta (1133×815) y la sección quedaba con
		 * 1197px de alto — el visitante tenía que hacer scroll para
		 * ver la imagen completa. Ahora la altura está acotada:
		 * 480px, que con la proporción 1,39:1 del motivo da
		 * 667×480 y deja la sección en ~880px, es decir, una altura
		 * de pantalla. La tarjeta está limitada a 720px y centrada
		 * para que rodee la imagen en lugar de dejar una franja
		 * muerta al lado. Igual que en la página mecánica. */ ?>
	<section id="filtration-principle" class="scroll-mt-20 py-16 md:py-20 bg-slate-50">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<h2 class="text-3xl md:text-4xl font-bold text-zinc-900 mb-4">EARIA elimina los cables rotos y las paradas no planificadas</h2>
			<p class="text-lg text-slate-600 mb-8 max-w-3xl">
				La filtración por cable convencional sufre paradas no planificadas cuando los cables se rompen. Nuestra tecnología única de ionizador y geometría de púas (spiked-blade) elimina la rotura de cables y el tiempo de parada derivado.
			</p>
			<?php foreach ( $emifree_filtration_principle as $emifree_curve ) : ?>
				<figure class="bg-white border border-slate-200 rounded-2xl p-6 flex items-center justify-center shadow-sm w-full max-w-[720px] mx-auto">
					<img
						src="<?php echo esc_url( $emifree_curve['uri'] ); ?>"
						alt="<?php echo esc_attr( $emifree_curve['alt'] ); ?>"
						loading="lazy" decoding="async"
						class="w-auto h-auto max-w-full max-h-[480px] object-contain"
					>
				</figure>
			<?php endforeach; ?>
		</div>
	</section>

	<?php /* Sección de especificación: tabla de 3 columnas (Versión |
		 * Basic | Premium).
		 * Refleja la página mecánica 1:1: `min-w-[640px]` en el
		 * <table> + `overflow-x-auto` en el envoltorio producen
		 * desplazamiento horizontal en teléfonos; el aviso
		 * "Deslice para ver todas las columnas" (sm:hidden) lo
		 * indica a los usuarios móviles. El relleno de las celdas
		 * baja a `px-4` en móvil (desde `px-6`), para recuperar
		 * ~16px de espacio horizontal en una ventana de 375px.
		 *
		 * El encabezado de columna "Versión" (en lugar de
		 * "Especificación" como en la tabla mecánica) corresponde al
		 * diseño de la hoja de especificaciones EARIA transcrita por
		 * el usuario; véase la tabla de datos más abajo.
		 *
		 * Nota: los valores de la columna Basic y Premium
		 * reproduzco los de la transcripción (paréntesis
		 * asimétricos, separadores decimales mezclados, etc. —
		 * todo literal de la fuente). */ ?>
	<section id="specs" class="scroll-mt-20 py-16 md:py-20 bg-slate-50">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<h2 class="text-3xl md:text-4xl font-bold text-zinc-900 mb-4">Especificación</h2>
			<p class="text-lg text-slate-600 mb-8 max-w-3xl">
				Comparación técnica del EARIA 1000 m³/h en dos versiones: Basic y Premium.
			</p>
			<p class="sm:hidden text-sm text-slate-500 mb-3 flex items-center gap-1.5" aria-hidden="true">
				<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
				Deslice para ver todas las columnas
			</p>
			<div class="overflow-x-auto bg-white rounded-2xl shadow-sm border border-slate-200 emifree-specs-scroll mx-auto max-w-[860px]">
				<table class="w-full text-left min-w-[640px]">
					<thead class="bg-blue-600 text-white">
						<tr>
							<th scope="col" class="px-4 sm:px-6 py-4 font-semibold">Versión</th>
							<th scope="col" class="px-4 sm:px-6 py-4 font-semibold">Basic</th>
							<th scope="col" class="px-4 sm:px-6 py-4 font-semibold">Premium</th>
						</tr>
					</thead>
					<tbody class="divide-y divide-slate-200 text-slate-700">
						<?php foreach ( $emifree_specs_rows as $emifree_row ) : ?>
							<tr class="even:bg-slate-50">
								<th scope="row" class="px-4 sm:px-6 py-3 font-medium text-zinc-900 align-top">
									<?php echo esc_html( $emifree_row['label'] ); ?>
								</th>
								<td class="px-4 sm:px-6 py-3 align-top tabular-nums"><?php echo esc_html( $emifree_row['basic'] ); ?></td>
								<td class="px-4 sm:px-6 py-3 align-top tabular-nums"><?php echo esc_html( $emifree_row['premium'] ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	</section>

	<?php /* Sección de garantía: la garantía de 3 años sobre el
		 * módulo generador de alta tensión — el módulo que produce
		 * la descarga corona — con el distintivo de garantía junto al
		 * texto (2026-12-01, texto del cliente).
		 *
		 * Dos columnas a partir de md+ (texto a la izquierda,
		 * distintivo a la derecha), apiladas en teléfonos. El
		 * distintivo llega como un WebP por idioma (EN "3 YEARS
		 * WARRANTY" / DE "3 JAHRE GARANTIE"), 1343×1791 con canal
		 * alfa, así que se apoya sobre el fondo de la sección sin
		 * matte.
		 *
		 * "Escalado al ajuste perfecto": el escudo es vertical
		 * (0,75:1), de ahí el ancho máximo de 96px y la altura
		 * máxima de 128px con `object-contain` — se conservan las
		 * proporciones, centrado en la columna, sin estirar; los
		 * atributos width-/height dan al navegador la proporción
		 * antes de cargar y evitan un salto de maquetación.
		 *
		 * Los dos valores son clases utilitarias arbitrarias de
		 * Tailwind, así que sólo aparecen en main.css después de
		 * `npm run build` — la primera versión usaba una clase de
		 * ancho máximo de 320px que nunca estuvo en main.css (sólo
		 * la limitación de altura), de modo que el distintivo se
		 * escalaba únicamente con la limitación de altura. Tailwind
		 * también escanea los comentarios en prosa, así que aquí
		 * nunca se nombra una clase arbitraria sin usar — se
		 * quedaría como regla muerta en el CSS compilado.
		 *
		 * Fondo blanco (las especificaciones de arriba y la franja
		 * de enlaces cruzados de abajo son ambas bg-slate-50), para
		 * que se mantenga el contraste entre secciones. */ ?>
	<section id="warranty" class="scroll-mt-20 py-16 md:py-20">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<h2 class="text-3xl md:text-4xl font-bold text-zinc-900 mb-6">Garantía</h2>
			<div class="grid md:grid-cols-2 gap-10 lg:gap-16 items-center">
				<p class="text-lg text-slate-600 leading-relaxed">
					EARIA suministra un módulo generador de alta tensión de calidad, que produce la descarga corona responsable de la ionización y de la carga de las partículas en el electroseparador. Nuestros generadores de alta tensión, construidos según los estándares más exigentes, incorporan una protección integrada contra cortocircuitos; por eso podemos conceder con confianza una garantía de 3 años para este componente.
				</p>
				<figure class="flex justify-center">
					<img
						src="<?php echo esc_url( $emifree_warranty_badge['url'] ); ?>"
						alt="<?php echo esc_attr( $emifree_warranty_badge['alt'] ); ?>"
						width="1343"
						height="1791"
						loading="lazy"
						decoding="async"
						class="w-auto h-auto max-w-[96px] max-h-[128px] object-contain"
					>
				</figure>
			</div>
		</div>
	</section>

	<?php /* Sección de catálogo: la brochure del producto EARIA 1000
		 * como tarjeta de descarga. Añadida el 2026-12-04 con el
		 * documento del cliente
		 * (emifree_EARIA_1000_Elektrostatische_Filtration_Broschuere_DE.pdf,
		 * 7 páginas, 5,3 MB, edición en inglés); el raíl de navegación derecho recibió
		 * su punto "Catálogo". Refleja la sección de catálogo de la
		 * página mecánica.
		 *
		 * La tarjeta es un <a download> real, así que el archivo se
		 * descarga en lugar de navegar a una página; distintivo de
		 * tamaño e idioma como en la tarjeta mecánica. */ ?>
	<section id="brochure" class="scroll-mt-20 py-16 md:py-20">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<h2 class="text-3xl md:text-4xl font-bold text-zinc-900 mb-4">Catálogo</h2>
			<p class="text-lg text-slate-600 mb-8 max-w-3xl">
				Descargue el catálogo del producto EARIA 1000 para obtener más información.
			</p>

			<a
				href="<?php echo esc_url( $emifree_brochure_url ); ?>"
				download
				class="group block max-w-xl bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-lg hover:border-blue-200 transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2"
			>
				<div class="flex items-start gap-5">
					<div class="w-14 h-14 bg-blue-100 group-hover:bg-blue-700 rounded-xl flex items-center justify-center flex-shrink-0 transition-colors duration-300">
						<svg class="w-7 h-7 text-blue-700 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
							<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
							<polyline points="14 2 14 8 20 8"></polyline>
							<line x1="12" y1="18" x2="12" y2="12"></line>
							<polyline points="9 15 12 12 15 15"></polyline>
						</svg>
					</div>
					<div class="flex-1 min-w-0">
						<h3 class="text-xl font-semibold text-zinc-900 mb-1 leading-snug">Catálogo del producto EARIA 1000</h3>
						<div class="flex items-center gap-3 text-sm text-slate-500 mb-3">
							<span>2026</span>
							<span aria-hidden="true">·</span>
							<span>5,3 MB</span>
							<span aria-hidden="true">·</span>
							<span class="bg-slate-100 px-2 py-0.5 rounded text-xs font-semibold">EN</span>
						</div>
						<span class="inline-flex items-center gap-2 text-blue-700 group-hover:text-blue-800 font-semibold text-sm">
							Descargar PDF
							<svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-y-0.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
								<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
								<polyline points="7 10 12 15 17 10"></polyline>
								<line x1="12" y1="15" x2="12" y2="3"></line>
							</svg>
						</span>
					</div>
				</div>
			</a>
		</div>
	</section>

	<?php /* Franja de enlaces cruzados: tarjetas de producto +
	 * vuelta al inicio. La antigua sección de presupuesto se
	 * eliminó en 2026-10 — el CTA "Solicitar un presupuesto" del
	 * hero es ahora el único camino de conversión. */ ?>

	<div class="mt-8 py-16 border-t border-slate-200 bg-slate-50">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<h2 class="text-2xl font-bold text-zinc-900 mb-6">Otras gamas de productos</h2>
			<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
				<a href="<?php echo esc_url( home_url( '/es/productos/filtracion-mecanica/' ) ); ?>" class="block p-5 rounded-xl border border-slate-200 bg-white hover:border-blue-200 hover:bg-blue-50 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
					<p class="font-semibold text-zinc-900 mb-1">Filtración mecánica</p>
					<p class="text-sm text-slate-600">Filtración centrífuga de autolimpieza para niebla de aceite y vapores de refrigerante en máquinas de mecanizado CNC.</p>
				</a>
				<a href="<?php echo esc_url( home_url( '/es/productos/filtracion-polvos/' ) ); ?>" class="block p-5 rounded-xl border border-slate-200 bg-white hover:border-blue-200 hover:bg-blue-50 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
					<p class="font-semibold text-zinc-900 mb-1">Filtración de polvos</p>
					<p class="text-sm text-slate-600">Soluciones de filtros de cartucho y de manguera para el mecanizado de la madera, el rectificado de metal y la manipulación de materiales a granel.</p>
				</a>
			</div>
			<a href="<?php echo esc_url( home_url( '/es/' ) ); ?>" class="inline-flex items-center gap-2 text-blue-700 hover:text-blue-800 font-medium focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 rounded">
				<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
					<path d="M19 12H5"></path>
					<path d="m12 19-7-7 7-7"></path>
				</svg>
				Volver al inicio
			</a>
		</div>
	</div>

</div>

<?php /* JS inline: intercambio de miniatura de la galería + píldora
   activa del submenú al hacer scroll.
   Idéntico a la página EN — véase
   template-parts/page-products-electrostatic.php para la
   justificación detallada del tiempo de avance automático, la
   correspondencia de coordenadas del panel de zoom y los márgenes
   raíz del IntersectionObserver. */ ?>
<script type="module">
	const emifreeGalleryRotator = 3000;
	const emifreePrefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	document.querySelectorAll('[data-emifree-gallery]').forEach((gallery) => {
		const main = gallery.querySelector('[data-emifree-gallery-main]');
		const zoom = document.querySelector('[data-emifree-zoom-image]');
		const thumbs = gallery.querySelectorAll('[data-emifree-thumb]');
		const magnifySource = gallery.closest('.emifree-magnify-source') || gallery.parentElement;
		if (!main || thumbs.length < 2) {
			return;
		}

		let currentIndex = 0;
		let timerId = null;
		let isHovered = false;
		let hasFocus = false;
		let isVisible = true;

		const showIndex = (idx) => {
			const next = thumbs[idx];
			if (!next) {
				return;
			}
			const newSrc = next.getAttribute('data-thumb-src');
			if (!newSrc) {
				return;
			}
			currentIndex = idx;
			main.style.opacity = '0';
			window.setTimeout(() => {
				main.src = newSrc;
				main.alt = next.getAttribute('aria-label') || '';
				main.style.opacity = '1';
				if (zoom) {
					zoom.style.backgroundImage = "url('" + newSrc + "')";
				}
			}, 150);
			thumbs.forEach((t) => {
				t.setAttribute('aria-current', 'false');
				t.classList.remove('is-active');
			});
			next.setAttribute('aria-current', 'true');
			next.classList.add('is-active');
		};

		const advance = () => {
			showIndex((currentIndex + 1) % thumbs.length);
		};

		const start = () => {
			if (timerId !== null || emifreePrefersReduced) {
				return;
			}
			timerId = window.setInterval(advance, emifreeGalleryRotator);
		};

		const stop = () => {
			if (timerId === null) {
				return;
			}
			window.clearInterval(timerId);
			timerId = null;
		};

		thumbs.forEach((thumb, idx) => {
			thumb.addEventListener('click', () => {
				showIndex(idx);
				stop();
				start();
			});
		});

		gallery.addEventListener('mouseenter', () => { isHovered = true;  stop(); });
		gallery.addEventListener('mouseleave', () => { isHovered = false; if (!hasFocus && isVisible) { start(); } });
		gallery.addEventListener('focusin',    () => { hasFocus   = true;  stop(); });
		gallery.addEventListener('focusout',   () => { hasFocus   = false; if (!isHovered && isVisible) { start(); } });

		if ('IntersectionObserver' in window) {
			const visObserver = new IntersectionObserver((entries) => {
				entries.forEach((entry) => {
					isVisible = entry.isIntersecting;
					if (isVisible) {
						if (!isHovered && !hasFocus) { start(); }
					} else {
						stop();
					}
				});
			}, { threshold: 0.25 });
			visObserver.observe(gallery);
		}

		if (zoom && magnifySource) {
			main.addEventListener('mouseenter', () => {
				magnifySource.classList.add('emifree-magnify-source--active');
			});
			main.addEventListener('mousemove', (e) => {
				const rect = main.getBoundingClientRect();
				let xPct = ((e.clientX - rect.left) / rect.width)  * 100;
				let yPct = ((e.clientY - rect.top)  / rect.height) * 100;
				if (xPct < 0) { xPct = 0; } else if (xPct > 100) { xPct = 100; }
				if (yPct < 0) { yPct = 0; } else if (yPct > 100) { yPct = 100; }
				magnifySource.style.setProperty('--emifree-mx', xPct + '%');
				magnifySource.style.setProperty('--emifree-my', yPct + '%');
			});
			main.addEventListener('mouseleave', () => {
				magnifySource.classList.remove('emifree-magnify-source--active');
				magnifySource.style.setProperty('--emifree-mx', '50%');
				magnifySource.style.setProperty('--emifree-my', '50%');
			});
		}

		start();
	});

	if ('IntersectionObserver' in window) {
		const submenuLinks = document.querySelectorAll('.emifree-product-submenu__link');
		const sectionMap = new Map();
		submenuLinks.forEach((a) => {
			const id = a.getAttribute('data-section');
			if (id) {
				sectionMap.set(id, a);
			}
		});
		const observer = new IntersectionObserver((entries) => {
			entries.forEach((entry) => {
				if (entry.isIntersecting) {
					const link = sectionMap.get(entry.target.id);
					if (link) {
						submenuLinks.forEach((a) => {
							a.classList.remove('is-active');
							a.setAttribute('aria-current', 'false');
						});
						link.classList.add('is-active');
						link.setAttribute('aria-current', 'true');
					}
				}
			});
		}, { rootMargin: '-40% 0px -55% 0px', threshold: 0 });
		sectionMap.forEach((_link, id) => {
			const section = document.getElementById(id);
			if (section) {
				observer.observe(section);
			}
		});
	}

	// Botón "Ir arriba": se muestra en cuanto el usuario ha
	// desplazado más allá del hero. Dos vías, para que la
	//appearance sea fiable aunque el IntersectionObserver no
	// dispare (extensión del navegador, influencia de plugins, el
	// hero se salta la franja superior del 10 % en una página muy
	// corta, etc.):
	//
	//   1. IntersectionObserver sobre #hero con `rootMargin: '0px
	//      0px -90% 0px'` — la vía rápida original, que sólo
	//      dispara cuando el hero cruza el límite del 10 % superior.
	//   2. Listener de scroll limitado con rAF como alternativa —
	//      garantiza que el botón aparezca con scrollY > 240
	//      (≈ "por debajo del pliegue" en cualquier viewport),
	//      con independencia del comportamiento del IO. El límite
	//      con rAF mantiene el coste por tick de scroll por debajo
	//      de 1ms.
	//
	// Ambas vías apuntan al mismo elemento y escriben los mismos
	// dos estados de clase, así que son idempotentes: la primera
	// que dispare fija el estado; la segunda es un no-op. La página
	// mecánica conserva el bloque original sólo con IO (funciona
	// allí); esta variante híbrida es la corrección de la página
	// electrostática, donde el IO en la práctica no disparaba.
	const emifreeBackToTop = document.querySelector('[data-emifree-back-to-top]');
	if (emifreeBackToTop) {
		const emifreeShowBackToTop = () => {
			emifreeBackToTop.classList.add('opacity-100');
			emifreeBackToTop.classList.remove('opacity-0', 'pointer-events-none');
		};
		const emifreeHideBackToTop = () => {
			emifreeBackToTop.classList.add('opacity-0', 'pointer-events-none');
			emifreeBackToTop.classList.remove('opacity-100');
		};
		// Estado inicial a partir de la posición de scroll actual
		// (cubre los enlaces con ancla que desplazan al cargar).
		if (window.scrollY > 240) {
			emifreeShowBackToTop();
		}

		// Vía 1: IntersectionObserver (comportamiento sin cambios).
		if ('IntersectionObserver' in window) {
			const emifreeHero = document.getElementById('hero');
			if (emifreeHero) {
				const emifreeHeroObserver = new IntersectionObserver((entries) => {
					entries.forEach((entry) => {
						if (entry.isIntersecting) {
							emifreeHideBackToTop();
						} else {
							emifreeShowBackToTop();
						}
					});
				}, { rootMargin: '0px 0px -90% 0px', threshold: 0 });
				emifreeHeroObserver.observe(emifreeHero);
			}
		}

		// Vía 2: listener de scroll de reserva. Limitado con rAF.
		// El umbral de 240px queda en cualquier viewport claramente
		// por debajo del inicio de la página (el hero electrostático
		// mide al menos ~400px en móvil) y claramente antes de la
		// primera sección — en línea con el modelo mental de
		// "por debajo del pliegue".
		let emifreeScrollTicking = false;
		window.addEventListener('scroll', () => {
			if (emifreeScrollTicking) { return; }
			emifreeScrollTicking = true;
			window.requestAnimationFrame(() => {
				if (window.scrollY > 240) {
					emifreeShowBackToTop();
				} else {
					emifreeHideBackToTop();
				}
				emifreeScrollTicking = false;
			});
		}, { passive: true });
	}
</script>
