<?php
/**
 * Product page body, ES: /es/productos/filtracion-mecanica/
 *
 * Variante española de template-parts/page-products-mechanical-de.php.
 * Misma estructura, mismo orden de secciones; sólo cambian las
 * cadenas, los enlaces internos y la 4ª medida (versión EN).
 *
 *  - Texto del hero: "Extracción industrial de niebla de aceite" +
 *    descripción en español.
 *  - Columna derecha del hero: título → CTA "Solicitar un
 *    presupuesto" → párrafo introductorio. El CTA va justo antes del
 *    párrafo (sin sección de presupuesto aparte, sin chips de
 *    aplicaciones).
 *  - La banda del hero lleva id="hero": el 1.er elemento de
 *    navegación "Ir arriba" sirve a la vez de ancla del scroll-spy
 *    (se pinta en azul mientras el hero está en pantalla) y de
 *    destino del salto "volver arriba" (un clic lleva al inicio).
 *  - Navegación de secciones: raíl vertical derecho en lg+, botón
 *    flotante "Ir arriba" en <lg (sin barra sticky en móvil);
 *    orden Ir arriba / Dimensiones / Curva de rendimiento /
 *    Especificación / Catálogo.
 *  - 4ª medida: dimension-4-en.webp. No existe un archivo con las
 *    rotulaciones en español, así que se usa la variante EN (la DE
 *    lleva las etiquetas en alemán, menos legible para el público
 *    hispanohablante).
 *  - PDF del catálogo: ECO AIR Cleaner, edición impresa de noviembre
 *    de 2026 (v2), con los planos del manómetro. La ruta del archivo
 *    no se toca (sólo se traduce el texto visible).
 *  - Galería: rotación automática cada 5 s, en pausa con hover / foco
 *    de teclado / cuando queda fuera de la pantalla; respeta
 *    prefers-reduced-motion.
 *  - Enlaces cruzados: electrostática / polvos.
 *
 * Los datos (galería, medidas, curvas, tabla de especificaciones)
 * están en línea en este archivo: el helper compartido
 * inc/products-page-helpers.php sólo tiene ramas 'en' y 'de' y lo
 * edita el integrador, así que el español no puede salir de él. En
 * cuanto el helper acepte 'es', estas tablas pueden volver a
 * llamarse desde aquí.
 *
 * Como en la versión EN: la galería y el submenú son JS inline al
 * final del archivo (type="module"), sin enqueue externo.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/products-page-helpers.php';

// Véase template-parts/page-products-mechanical.php para el motivo de
// repartir los archivos entre la subcarpeta mechanical/ (logotipo,
// medidas, especificaciones) y la carpeta superior (las 3 fotos de
// producto que comparte con la sección de productos de la portada).
$emifree_uri               = get_template_directory_uri() . '/assets/products/mechanical/';
$emifree_photos_uri        = get_template_directory_uri() . '/assets/products/';

// Galería: mismas fotos que la versión DE, con textos alternativos
// en español (la tabla DE reutiliza los alt en inglés del helper).
$emifree_gallery           = array(
	array(
		'filename' => 'fotom1-gallery.webp',
		'alt'      => 'ECO AIR Cleaner, vista lateral',
	),
	array(
		'filename' => 'fotom5-gallery.webp',
		'alt'      => 'ECO AIR Cleaner, panel de control',
	),
	array(
		'filename' => 'fotom6-gallery.webp',
		'alt'      => 'ECO AIR Cleaner, instalado',
	),
);

// Tabla de especificaciones: mismas filas que la versión DE, con las
// etiquetas en español. Los valores numéricos, las unidades, los
// códigos de artículo y las designaciones de modelo no se tocan.
$emifree_specs_rows        = array(
	array(
		'label'    => 'Designación',
		'advanced' => 'EAC12-2 / EAC15-2 + CS-X-X',
		'premium'  => 'EAC12-2 / EAC15-2 + CS-C-F',
	),
	array(
		'label'    => 'Dimensiones [L×A×H]',
		'advanced' => '818 × 466 × 566 mm',
		'premium'  => '818 × 470 × 961 mm',
	),
	array(
		'label'    => 'Caudal de aire',
		'advanced' => 'hasta 1200 / 1500 m³/h',
		'premium'  => '—',
	),
	array(
		'label'    => 'Alimentación eléctrica',
		'advanced' => '3-Ph. 400 V · 50/60 Hz',
		'premium'  => '3-Ph. 400 V · 50/60 Hz',
	),
	array(
		'label'    => 'Potencia',
		'advanced' => '1,5 kW (IE3)',
		'premium'  => '1,5 kW (IE3)',
	),
	array(
		'label'    => 'Intensidad de corriente',
		'advanced' => '2,3 A',
		'premium'  => '2,3 A',
	),
	array(
		'label'    => 'Grado de protección',
		'advanced' => 'IP54',
		'premium'  => 'IP54',
	),
	array(
		'label'    => 'Nivel de ruido',
		'advanced' => '70 dB',
		'premium'  => '70 dB',
	),
	array(
		'label'    => 'Conexión de tubería',
		'advanced' => 'DN 200 mm (opc. DN 150 mm)',
		'premium'  => 'DN 200 mm (opc. DN 150 mm)',
	),
	array(
		'label'    => 'Color estándar',
		'advanced' => 'RAL 7035 (opc. otros colores RAL)',
		'premium'  => 'RAL 7035 (opc. otros colores RAL)',
	),
	array(
		'label'    => 'Peso',
		'advanced' => '95 / 96 kg',
		'premium'  => '110 / 111 kg + 20 kg',
	),
	array(
		'label'    => 'Prefiltro',
		'advanced' => '✓',
		'premium'  => '✓',
	),
	array(
		'label'    => 'Sistema de limpieza',
		'advanced' => '✓',
		'premium'  => '✓',
	),
	array(
		'label'    => 'Sistema de control avanzado',
		'advanced' => '—',
		'premium'  => '✓',
	),
	array(
		'label'    => 'Convertidor de frecuencia',
		'advanced' => '—',
		'premium'  => '✓',
	),
);

// Planos acotados: los tres primeros no llevan texto incrustado; el
// 4. tiene una llamada rotulada, y no existe variante en español, por
// lo que se usa la versión EN.
$emifree_dimension_images  = array(
	array(
		'filename' => 'dimension-1.webp',
		'alt'      => 'Dimensiones del ECO AIR, vista 1',
	),
	array(
		'filename' => 'dimension-2.webp',
		'alt'      => 'Dimensiones del ECO AIR, vista 2',
	),
	array(
		'filename' => 'dimension-3.webp',
		'alt'      => 'Dimensiones del ECO AIR, vista 3',
	),
	array(
		'filename' => 'dimension-4-en.webp',
		'alt'      => 'Carcasa del ECO AIR con llamada del indicador analógico de presión diferencial (EN)',
	),
);

// Curvas de rendimiento: los ejes rotulados ("PERFORMANCE CURVE",
// "PRESSURE [Pa]", "VOLUME FLOW [m³/h]") sólo existen en inglés y
// alemán; para el público hispanohablante se usa la variante EN.
$emifree_performance_curves = array(
	array(
		'filename' => 'performance-1200-en.png',
		'alt'      => 'Curva de rendimiento del ECO AIR Cleaner, variante de 1200 m³/h',
		'label'    => '1200 m³/h',
	),
	array(
		'filename' => 'performance-1500-en.png',
		'alt'      => 'Curva de rendimiento del ECO AIR Cleaner, variante de 1500 m³/h',
		'label'    => '1500 m³/h',
	),
);

// Catálogo: edición impresa de noviembre de 2026 (v2) del catálogo
// ECO AIR Cleaner, con los planos del manómetro.
//
// Se ofrece la EDICIÓN ENINGLESA (…_v2_EN.pdf): no existe un catálogo
// en español y la versión alemana no le sirve a un visitante
// hispanohablante. El texto visible de la tarjeta sí está traducido.
$emifree_brochure_url      = get_template_directory_uri() . '/assets/catalog/emifree_eco_air_cleaner_manometer_print_Nov_2026_v2_EN.pdf';
$emifree_applications      = array(
	'Mecanizado CNC',
	'Rectificado',
	'Tornado',
	'Fresado',
	'Electroerosión',
);
$emifree_cta               = 'Solicitar un presupuesto';
$emifree_contact_url       = home_url( '/es/?quote=mechanical#contact' );
?>

<div class="min-h-screen bg-white">

	<?php /* Cabecera de página: enlace de vuelta + migas de pan + hero
		 * de 2 columnas.
		 *
		 * Toda la banda bg-slate-50 lleva id="hero" para que el
		 * 1.er elemento de navegación "Ir arriba" (raíl derecho /
		 * barra sticky) cumpla dos funciones:
		 *   1. Como ancla del scroll-spy: el IntersectionObserver del
		 *      final del archivo vigila #hero y resalta la píldora
		 *      "Ir arriba" mientras cualquier parte de la banda esté
		 *      en pantalla (desde el inicio hasta justo antes del
		 *      bloque de dimensiones).
		 *   2. Como destino del salto "volver arriba": al pulsar
		 *      "Ir arriba" se desplaza a #hero, es decir al inicio de
		 *      la página (la banda del hero es el primer elemento
		 *      del DOM).
		 *
		 * La ancla está a propósito en la banda exterior y no sólo
		 * en el botón del CTA, para que el scroll-spy cubra toda la
		 * zona del hero y no sólo el instante en que el botón cae
		 * justo en la franja de corte del 5 % del observador. */ ?>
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
					<li aria-current="page" class="text-slate-700">Filtración mecánica</li>
				</ol>
			</nav>

			<?php /* La rejilla de 2 columnas alberga el efecto de zoom
			 * al pasar el ratón: `.emifree-magnify-source` es la
			 * fuente `:hover` del panel de zoom de la columna
			 * derecha (sólo en `lg+` — véase `.emifree-zoom-panel`
			 * en tailwind.src.css). */ ?>
			<div class="emifree-magnify-source grid grid-cols-1 md:grid-cols-2 gap-10 lg:gap-16 items-center">

				<?php /* Izquierda: logotipo + galería */ ?>
				<div>
					<img
						src="<?php echo esc_url( $emifree_uri . 'eco_air_final.png' ); ?>"
						alt="Logotipo ECO AIR Cleaner"
						class="w-48 md:w-56 h-auto mb-6"
						decoding="async"
					>

					<div data-emifree-gallery class="rounded-2xl overflow-hidden bg-slate-100 border border-slate-200">
						<?php /* Zona de la imagen principal, sustituida por
						 * el JS inline de abajo.
						 *
						 * En viewports `lg+` el hover sobre esta imagen
						 * desvanece un panel de zoom aparte en la
						 * columna derecha (la ranura del título y la
						 * introducción) — véase `.emifree-zoom-panel`
						 * en tailwind.src.css. La imagen principal nunca
						 * se mueve; el panel muestra la vista
						 * ampliada, con `object-position` gobernado por
						 * la posición del cursor sobre esta imagen
						 * (mediante las variables CSS `--emifree-mx` /
						 * `--emifree-my` del contenedor de la rejilla
						 * de 2 columnas). El patrón clásico de
						 * comercio electrónico taken as a model from
						 * Amazon. */ ?>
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

				<?php /* Derecha: título + CTA + introducción.
					 *
					 * El botón de presupuesto es el call-to-action
					 * principal de la página. El 4.º elemento de
					 * navegación "Ir arriba" (raíl derecho / barra
					 * sticky) se desplaza hasta este punto del hero;
					 * el botón, con un clic más, lleva al formulario
					 * de contacto (/es/#contact).
					 *
					 * La introducción va al final para que el orden de
					 * lectura sea "¿Qué es? → ¿Para qué? → ¿Cómo
					 * pedir? → Detalles" y no al revés. */ ?>
				<div class="relative emifree-zoom-slot min-h-[280px] md:min-h-[320px]">
					<?php /* Derecha: título + CTA + introducción por
					 * defecto, panel de zoom con el hover en `lg+` sobre
					 * la galería. El envoltorio `.emifree-zoom-text` se
					 * desvanece mientras el panel está visible y
					 * vuelve a aparecer cuando el cursor sale de la
					 * galería. El panel es `pointer-events: none` para
					 * que el cursor siga pasando a la galería (sin un
					 * estado de hover "pegado"). */ ?>
					<div class="emifree-zoom-text">
						<p class="text-sm font-semibold uppercase tracking-wider text-blue-700 mb-3">Filtración mecánica</p>
						<h1 class="text-4xl md:text-5xl font-bold text-zinc-900 mb-5 leading-tight">Extracción industrial de niebla de aceite</h1>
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
							Nuestra planta de filtración mecánica utiliza la fuerza centrífuga para separar la niebla de aceite y los vapores de refrigerante directamente en la fuente, en entornos exigentes de mecanizado CNC.
						</p>
					</div>
					<div class="emifree-zoom-panel" aria-hidden="true">
						<?php /* El panel de zoom pinta la misma imagen como
						 * fondo CSS a escala 2,5x, no como un segundo
						 * <img> con object-fit. Con `background-size:
						 * 250%` + `background-position`, gobernados por
						 * el porcentaje del cursor sobre la imagen
						 * principal, la porción visible en este panel
						 * reproduce 1:1 el píxel bajo el cursor. (Un
						 * <img> con object-fit: contain genera bandas
						 * de letterbox en el elemento, de modo que el
						 * porcentaje del cursor describiría sólo una
						 * parte de la imagen real — un background-image
						 * no tiene letterbox, así que la correspondencia
						 * es exacta con independencia de la
						 * proporción de la imagen.)
						 *
						 * `role="img"` + `aria-label` reflejan el alt
						 * de la imagen principal, de modo que un
						 * lector de pantalla que lea el contenido del
						 * panel oiga la misma descripción que con la
						 * foto estática. La semilla `background-image`
						 * inline la sustituye el JS de la galería
						 * cuando el usuario pulsa otra miniatura. */ ?>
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
	<?php /* Raíl derecho en escritorio (lg+) — barra vertical de
		 * píldoras flotantes en el borde derecho de la ventana, con
		 * tratamiento de "extended FAB". Los elementos se apilan de
		 * arriba abajo, para que el raíl se lea solo sin que el ojo
		 * tenga que ir de izquierda a derecha.
		 *
		 * Sólo en escritorio: un raíl derecho mide ~130px de ancho;
		 * en una pantalla móvil de 375px ocuparía el 35 % derecho de
		 * la ventana y taparía el contenido de medidas y
		 * especificaciones. En móvil el raíl se oculta
		 * (`hidden lg:flex`) — el botón flotante "Ir arriba" de
		 * abajo cubre ese caso de uso en ventanas estrechas.
		 *
		 * `padding-bottom: env(safe-area-inset-bottom)` mantiene el
		 * raíl por encima del indicador de inicio en los iPhone con
		 * Home. Tailwind v3 no ofrece utilidades de safe-area, así
		 * que el estilo inline es la solución más mantenible.
		 *
		 * Cada enlace usa la clase `.emifree-product-submenu__link`,
		 * de modo que el IntersectionObserver del final del archivo
		 * resalta la sección activa durante el desplazamiento. */ ?>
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
			<a href="#performance" data-section="performance" class="emifree-product-submenu__link inline-flex items-center justify-center px-4 py-3 rounded-full text-sm font-semibold text-slate-700 hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 transition-colors whitespace-nowrap">
				Curva de rendimiento
			</a>
			<a href="#specs" data-section="specs" class="emifree-product-submenu__link inline-flex items-center justify-center px-4 py-3 rounded-full text-sm font-semibold text-slate-700 hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 transition-colors whitespace-nowrap">
				Especificación
			</a>
			<a href="#brochure" data-section="brochure" class="emifree-product-submenu__link inline-flex items-center justify-center px-4 py-3 rounded-full text-sm font-semibold text-slate-700 hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 transition-colors whitespace-nowrap">
				Catálogo
			</a>
		</nav>
	</div>

	<?php /* Botón flotante "Ir arriba" — la navegación para ventanas
	 * estrechas. El raíl derecho de arriba cubre el escritorio
	 * (lg+); la barra sticky superior en móvil se omite a
	 * propósito, porque ocuparía ~64px de alto en cada posición de
	 * scroll. El botón se oculta sobre el propio hero (por el JS de
	 * abajo), para que no aparezca justo al abrir la página encima
	 * del inicio del contenido.
	 *
	 * `padding-bottom: env(safe-area-inset-bottom)` mantiene el
	 * botón por encima del indicador de inicio del iPhone. Tailwind
	 * v3 no ofrece utilidades de safe-area, así que el estilo inline
	 * es la solución más mantenible. */ ?>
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

	<?php /* Dimensiones: rejilla 2×2 de los planos acotados. */ ?>
	<section id="dimensions" class="scroll-mt-20 py-16 md:py-20">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<h2 class="text-3xl md:text-4xl font-bold text-zinc-900 mb-4">Dimensiones</h2>
			<p class="text-lg text-slate-600 mb-8 max-w-3xl">
				Planos técnicos del ECO AIR Cleaner en las versiones estándar y HEPA. Todas las medidas en milímetros.
			</p>
			<div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
				<?php foreach ( $emifree_dimension_images as $emifree_dim ) : ?>
					<figure class="bg-slate-50 border border-slate-200 rounded-2xl p-6 flex items-center justify-center min-h-[280px]">
						<img
							src="<?php echo esc_url( $emifree_uri . $emifree_dim['filename'] ); ?>"
							alt="<?php echo esc_attr( $emifree_dim['alt'] ); ?>"
							loading="lazy" decoding="async"
							class="max-w-full max-h-[420px] object-contain"
						>
					</figure>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php /* Curva de rendimiento: rejilla 2×1 de las curvas de
	 * pérdida de presión / caudal de las variantes de 1200 m³/h y
	 * 1500 m³/h del ECO AIR Cleaner.
	 *
	 * Las imágenes se renderizan como tarjetas <figure> con la misma
	 * forma que los planos de arriba (tarjeta bg-slate-50, imagen
	 * centrada, max-h-420px, para que ninguna curva domine la fila
	 * si una es más alta que la otra). Cada tarjeta lleva una
	 * pequeña leyenda bajo la imagen ("1200 m³/h" / "1500 m³/h"),
	 * para que el visitante pueda asignar la curva a su variante en
	 * la tabla de especificaciones de abajo sin tener que leer los
	 * ejes.
	 *
	 * La sección usa `bg-slate-50` para alternar con la sección
	 * blanca de dimensiones que la precede — el mismo ritmo visual
	 * que ya usa la página (blanco / slate-50 entre las secciones
	 * existentes). El `scroll-mt-20` evita que el submenú sticky
	 * tape el título tras un salto a un ancla.
	 *
	 * Premium + HEPA no se muestra aquí a propósito — el
	 * convertidor de frecuencia de esa variante permite al cliente
	 * elegir cualquier punto de trabajo entre las dos curvas fijas,
	 * por lo que una curva única induciría a error. La tabla de
	 * especificaciones de abajo ya muestra "—" en la columna
	 * Premium + HEPA de la fila de caudal por el mismo motivo. */ ?>
	<section id="performance" class="scroll-mt-20 py-16 md:py-20 bg-slate-50">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<h2 class="text-3xl md:text-4xl font-bold text-zinc-900 mb-4">Curva de rendimiento</h2>
			<p class="text-lg text-slate-600 mb-8 max-w-3xl">
				Curvas de pérdida de presión / caudal de las dos variantes del ECO AIR Cleaner. La marca roja de cada curva indica el punto de trabajo nominal del equipo.
			</p>
			<div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
				<?php foreach ( $emifree_performance_curves as $emifree_curve ) : ?>
					<figure class="bg-white border border-slate-200 rounded-2xl p-6 flex flex-col items-center justify-center min-h-[280px] shadow-sm">
						<img
							src="<?php echo esc_url( $emifree_uri . $emifree_curve['filename'] ); ?>"
							alt="<?php echo esc_attr( $emifree_curve['alt'] ); ?>"
							loading="lazy" decoding="async"
							class="max-w-full max-h-[420px] object-contain"
						>
						<figcaption class="mt-4 text-sm font-semibold text-zinc-700">
							<?php echo esc_html( $emifree_curve['label'] ); ?>
						</figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php /* Especificación: tabla de 3 columnas.
		 *
		 * Móvil (<sm): la tabla es más ancha que la ventana — con
		 * `min-w-[640px]` en el elemento <table> y `overflow-x-auto`
		 * en el envoltorio para el desplazamiento horizontal. El
		 * aviso "Deslice para ver más columnas" sobre la tabla
		 * (también <sm) indica al usuario que la tabla se puede
		 * desplazar; una máscara degradada en CSS en el borde
		 * derecho del envoltorio insinúa visualmente que hay más
		 * contenido antes de que el usuario desplace.
		 *
		 * sm+ (>=640px): los 640px mínimos encajan sin scroll en la
		 * ventana, así que el aviso se oculta con `sm:hidden`.
		 *
		 * El relleno de las celdas baja a `px-4` (desde `px-6`) en
		 * móvil, para recuperar ~16px de espacio horizontal en una
		 * ventana de 375px. */ ?>
	<section id="specs" class="scroll-mt-20 py-16 md:py-20 bg-slate-50">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<h2 class="text-3xl md:text-4xl font-bold text-zinc-900 mb-4">Especificación</h2>
			<p class="text-lg text-slate-600 mb-8 max-w-3xl">
				Comparación técnica del ECO AIR Cleaner en dos versiones: Advanced y Premium + HEPA. Las variantes opcionales y los accesorios están indicados como corresponde.
			</p>
			<p class="sm:hidden text-sm text-slate-500 mb-3 flex items-center gap-1.5" aria-hidden="true">
				<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
				Deslice para ver más columnas
			</p>
			<div class="overflow-x-auto bg-white rounded-2xl shadow-sm border border-slate-200 emifree-specs-scroll mx-auto max-w-[820px]">
				<table class="w-full text-left min-w-[640px]">
					<thead class="bg-blue-600 text-white">
						<tr>
							<th scope="col" class="px-4 sm:px-6 py-4 font-semibold">Especificación</th>
							<th scope="col" class="px-4 sm:px-6 py-4 font-semibold">Advanced</th>
							<th scope="col" class="px-4 sm:px-6 py-4 font-semibold">Premium + HEPA</th>
						</tr>
					</thead>
					<tbody class="divide-y divide-slate-200 text-slate-700">
						<?php foreach ( $emifree_specs_rows as $emifree_row ) : ?>
							<tr class="even:bg-slate-50">
								<th scope="row" class="px-4 sm:px-6 py-3 font-medium text-zinc-900 align-top">
									<?php echo esc_html( $emifree_row['label'] ); ?>
								</th>
								<td class="px-4 sm:px-6 py-3 align-top tabular-nums"><?php echo esc_html( $emifree_row['advanced'] ); ?></td>
								<td class="px-4 sm:px-6 py-3 align-top tabular-nums"><?php echo esc_html( $emifree_row['premium'] ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	</section>

	<?php /* Catálogo: una sola tarjeta de descarga del catálogo
	 * ECO AIR. */ ?>
	<section id="brochure" class="scroll-mt-20 py-16 md:py-20">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<h2 class="text-3xl md:text-4xl font-bold text-zinc-900 mb-4">Catálogo</h2>
			<p class="text-lg text-slate-600 mb-8 max-w-3xl">
				Descargue el catálogo ECO AIR CLEANER para obtener más información.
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
						<h3 class="text-xl font-semibold text-zinc-900 mb-1 leading-snug">Catálogo ECO AIR Cleaner</h3>
						<div class="flex items-center gap-3 text-sm text-slate-500 mb-3">
							<span>Nov 2026</span>
							<span aria-hidden="true">·</span>
							<span>3,9 MB</span>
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

	<?php /* Franja de enlaces cruzados: 2 tarjetas de producto +
	 * enlace de vuelta. */ ?>
	<div class="mt-8 py-16 border-t border-slate-200 bg-slate-50">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<h2 class="text-2xl font-bold text-zinc-900 mb-6">Otras gamas de productos</h2>
			<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
				<a href="<?php echo esc_url( home_url( '/es/productos/filtracion-electrostatica/' ) ); ?>" class="block p-5 rounded-xl border border-slate-200 bg-white hover:border-blue-200 hover:bg-blue-50 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
					<p class="font-semibold text-zinc-900 mb-1">Filtración electrostática</p>
					<p class="text-sm text-slate-600">Separación de partículas submicrónicas para humo, niebla fina y cargas de olores industriales.</p>
				</a>
				<a href="<?php echo esc_url( home_url( '/es/productos/filtracion-polvos/' ) ); ?>" class="block p-5 rounded-xl border border-slate-200 bg-white hover:border-blue-200 hover:bg-blue-50 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
					<p class="font-semibold text-zinc-900 mb-1">Filtración de polvos</p>
					<p class="text-sm text-slate-600">Soluciones de filtros de cartucho y de manguera para el mecanizado de la madera, el rectificado de metal y materiales a granel.</p>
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

<script type="module">
	// Galería: un clic en una miniatura cambia la imagen principal y
	// el atributo aria-current. Cambio automático cada 5 s; se pausa
	// con hover, foco, prefers-reduced-motion o cuando la galería
	// sale de la pantalla. Los clics manuales reinician el temporizador.
	const emifreeGalleryRotator = 3000;
	const emifreePrefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	document.querySelectorAll('[data-emifree-gallery]').forEach((gallery) => {
		const main = gallery.querySelector('[data-emifree-gallery-main]');
		const zoom = document.querySelector('[data-emifree-zoom-image]');
		const thumbs = gallery.querySelectorAll('[data-emifree-thumb]');
		// El envoltorio de la rejilla de 2 columnas que aloja tanto la
		// galería como el panel de zoom lateral. Las variables CSS del
		// zoom se escriben aquí para que el panel (hermano, no hijo)
		// pueda leerlas. Si falta la clase .emifree-magnify-source se
		// recurre al padre de la galería (defensa frente a cambios
		// futuros del markup).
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
				// Mantener el zoom del panel lateral sincronizado con
				// la imagen estática. El panel es un <div> con un
				// background-image CSS (background-size: 250%,
				// background-position gobernado por el % del cursor
				// mediante las variables CSS del envoltorio de la
				// rejilla); sin este cambio el hover mostraría la
				// foto anterior.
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

		// Clic manual — salto a la miniatura y reinicio del temporizador.
		thumbs.forEach((thumb, idx) => {
			thumb.addEventListener('click', () => {
				showIndex(idx);
				stop();
				start();
			});
		});

		// En pausa con hover / foco; sigue al salir / perder el foco.
		gallery.addEventListener('mouseenter', () => { isHovered = true;  stop(); });
		gallery.addEventListener('mouseleave', () => { isHovered = false; if (!hasFocus && isVisible) { start(); } });
		gallery.addEventListener('focusin',    () => { hasFocus   = true;  stop(); });
		gallery.addEventListener('focusout',   () => { hasFocus   = false; if (!isHovered && isVisible) { start(); } });

		// En pausa en cuanto la galería queda casi toda fuera de la
		// pantalla.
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

		// Zoom: seguir la posición del cursor sobre la imagen
		// principal y escribir la posición relativa (0–100 %) como
		// variables CSS en el envoltorio de la rejilla de 2 columnas.
		// El `.emifree-zoom-panel` vive en la columna derecha, no en
		// la galería, así que las variables deben vivir en un ancestro
		// común: el envoltorio de la rejilla. El `background-position`
		// del panel lee esas variables, de modo que la porción
		// ampliada visible sigue al cursor 1:1.
		//
		// IMPORTANTE: el % del cursor se calcula con el
		// getBoundingClientRect() del elemento <img> real, NO con el
		// del envoltorio `aspect-[4/3]` con relleno. El envoltorio
		// tiene `p-6` de relleno alrededor de la imagen; medir desde
		// el envoltorio haría que (a) el hover sobre el relleno se
		// tratara como una posición válida del cursor (no lo es —
		// ahí no hay imagen), y (b) la correspondencia se desplazara
		// ~6 % por eje (la parte del relleno en el ancho/alto del
		// envoltorio). Ligar los eventos al <img> garantiza además
		// que sólo se disparan cuando el cursor está sobre píxeles
		// reales de la imagen.
		//
		// La visibilidad del panel lateral se controla con la clase
		// `emifree-magnify-source--active` del envoltorio de la
		// rejilla, que `mouseenter` pone y `mouseleave` quita. El
		// CSS usa esa clase (no `:hover` sobre la rejilla, que
		// también se dispararía con el cursor en la columna derecha,
		// donde vive el propio panel). Los dispositivos táctiles (sin
		// mouseenter) se saltan esto por completo — el panel se
		// queda en opacidad 0 gracias al @media (hover: hover) +
		// (min-width: 1024px) de la CSS, de modo que el efecto de
		// zoom nunca aparece a usuarios táctiles ni en viewports md
		// o menores.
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
			// Al salir: se quita la clase activa para que el panel se
			// desvanezca, y se recentran las variables CSS para que al
			// volver a pasar el cursor no aparezca un momento una
			// esquina del panel. Va ligado al <img> (no al
			// envoltorio con relleno), de modo que salir del
			// envoltorio por el relleno no reinicia el estado
			// mientras el cursor sigue sobre píxeles reales.
			main.addEventListener('mouseleave', () => {
				magnifySource.classList.remove('emifree-magnify-source--active');
				magnifySource.style.setProperty('--emifree-mx', '50%');
				magnifySource.style.setProperty('--emifree-my', '50%');
			});
		}

		// La rotación automática arranca al cargar.
		start();
	});

	// Submenú: resaltar la sección activa al entrar en pantalla.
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

	// Botón flotante "Ir arriba": se muestra en cuanto la zona del
	// hero sale del campo de visión y se oculta de nuevo al volver a
	// entrar. Un IntersectionObserver sobre el elemento del hero (en
	// lugar de un listener de scroll) mantiene la lógica de
	// mostrar/ocultar fuera del hilo principal en cada tick de
	// scroll.
	//
	// `rootMargin: '0px 0px -90% 0px'` reduce la zona observada a la
	// franja superior del 10 % de la ventana — el botón aparece en
	// cuanto el hero sale de esa franja, en línea con el modelo
	// mental de "por debajo del pliegue" con el que el usuario busca
	// un botón de vuelta.
	if ('IntersectionObserver' in window) {
		const backToTop = document.querySelector('[data-emifree-back-to-top]');
		const hero = document.getElementById('hero');
		if (backToTop && hero) {
			const heroObserver = new IntersectionObserver((entries) => {
				entries.forEach((entry) => {
					if (entry.isIntersecting) {
						backToTop.classList.add('opacity-0', 'pointer-events-none');
						backToTop.classList.remove('opacity-100');
					} else {
						backToTop.classList.add('opacity-100');
						backToTop.classList.remove('opacity-0', 'pointer-events-none');
					}
				});
			}, { rootMargin: '0px 0px -90% 0px', threshold: 0 });
			heroObserver.observe(hero);
		}
	}
</script>
