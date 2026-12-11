<?php
/**
 * Product page body, ES: /es/productos/filtracion-polvos/
 *
 * Variante española de template-parts/page-products-dust-de.php.
 * Misma estructura, mismo orden de secciones; sólo cambian las
 * cadenas y los enlaces internos.
 *
 * Los datos (galería e introducción del hero) están en línea en este
 * archivo: el helper compartido inc/products-page-helpers.php sólo
 * tiene ramas 'en' y 'de' y lo edita el integrador, así que el
 * español no puede salir de él. En cuanto el helper acepte 'es',
 * estas tablas pueden volver a llamarse desde aquí.
 *
 * Estructura del hero (refleja la plantilla electrostática):
 *   - Inicio de página: enlace de vuelta + migas de pan + hero de
 *     2 columnas
 *   - Columna izquierda: galería de producto de 3 fotos con tira de
 *     miniaturas
 *   - Columna derecha: etiqueta de cabecera, H1, CTA "Solicitar un
 *     presupuesto", introducción de 4 puntos
 *
 * Como la variante EN: sin navegación de subsecciones, sin botón
 * "Ir arriba", sin observadores de sección, sin panel de zoom. Se
 * ampliará cuando se añadan más secciones.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/products-page-helpers.php';

$emifree_uri         = get_template_directory_uri() . '/assets/products/dust/';

// Galería: mismas fotos que la versión DE, con textos alternativos
// en español.
$emifree_gallery     = array(
	array(
		'filename' => 'dust-1.webp',
		'alt'      => 'Unidad de filtrado de polvos Emifree, vista de tres cuartos con panel de control y brazo de extracción',
	),
	array(
		'filename' => 'dust-2.webp',
		'alt'      => 'Unidad de filtrado de polvos Emifree, vista completa del armario con conducto lateral y depósito de recogida',
	),
	array(
		'filename' => 'dust-3.webp',
		'alt'      => 'Unidad de filtrado de polvos Emifree, vista frontal con ciclón integrado y baliza de aviso',
	),
);

// Introducción del hero: 4 características del producto.
$emifree_hero_intro  = array(
	array(
		'label' => 'Funcionamiento continuo 24/7',
		'body'  => 'Turbina de alto rendimiento para el uso industrial ininterrumpido.',
	),
	array(
		'label' => 'Regulación inteligente del caudal',
		'body'  => 'El convertidor de frecuencia (FC) optimiza el flujo de aire y ahorra energía.',
	),
	array(
		'label' => 'Limpieza sin tiempo de parada',
		'body'  => 'La limpieza automática con aire comprimido prolonga significativamente la vida útil del filtro.',
	),
	array(
		'label' => 'Extracción versátil',
		'body'  => 'Captura humos de soldadura, polvo de rectificado y partículas en suspensión complejas.',
	),
);
$emifree_cta         = 'Solicitar un presupuesto';
$emifree_contact_url = home_url( '/es/?quote=dust#contact' );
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
					<li><a href="<?php echo esc_url( home_url( '/es/productos/filtracion-polvos/' ) ); ?>" class="hover:text-blue-700">Filtración de polvos</a></li>
				</ol>
			</nav>

			<div class="grid grid-cols-1 md:grid-cols-2 gap-10 lg:gap-16 items-center">

				<?php /* Izquierda: galería */ ?>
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

				<?php /* Derecha: título + CTA + introducción */ ?>
				<div class="relative min-h-[280px] md:min-h-[320px]">
					<p class="text-sm font-semibold uppercase tracking-wider text-blue-700 mb-3">Filtración de polvos</p>
					<h1 class="text-4xl md:text-5xl font-bold text-zinc-900 mb-5 leading-tight">Detenga el polvo en la fuente</h1>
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

</div>

<?php /* JS mínimo de galería: un clic en la miniatura cambia la imagen
 * principal y el aro de la miniatura activa. Sin zoom, sin rotación
 * automática, sin observadores — la página crece hacia el patrón
 * completo (mecánica / electrostática) cuando se añadan más
 * secciones. */ ?>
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
