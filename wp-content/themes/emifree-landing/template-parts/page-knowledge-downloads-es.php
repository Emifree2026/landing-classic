<?php
/**
 * Knowledge sub-page, ES: /es/conocimiento/descargas/
 *
 * Variante española de page-knowledge-downloads-de.php. Lista los
 * catálogos en PDF con una introducción sustancial sobre cómo deben
 * usarse los catálogos y un banner de contacto para documentación
 * especial.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/knowledge.php';

$emifree_knowledge_icons_es = emifree_knowledge_icons();

// Catálogos en español. Las rutas de archivo, los tamaños y los
// distintivos de idioma son idénticos a los de emifree_catalog_pdfs();
// solo se traduce el título visible de cada tarjeta.
$emifree_catalog_uri_es       = get_template_directory_uri() . '/assets/catalog/';
$emifree_catalog_pdfs_es      = array(
	// El catálogo del ECO AIR Cleaner, edición impresa de noviembre
	// de 2026 (v2), con los dibujos de los manómetros. La edición en
	// inglés lleva el sufijo _EN y la alemana no lleva sufijo de
	// idioma; los nombres de archivo se conservan tal como los
	// entregó el cliente.
	array(
		'name'      => 'Catálogo ECO AIR Cleaner — Noviembre 2026',
		'filename'  => 'emifree_eco_air_cleaner_manometer_print_Nov_2026_v2_EN.pdf',
		'size'      => '3.9 MB',
		'lang'      => 'EN',
		'available' => true,
		'url'       => $emifree_catalog_uri_es . 'emifree_eco_air_cleaner_manometer_print_Nov_2026_v2_EN.pdf',
	),
	array(
		'name'      => 'Catálogo ECO AIR Cleaner — Noviembre 2026',
		'filename'  => 'emifree_eco_air_cleaner_manometer_print_Nov_2026_v2.pdf',
		'size'      => '3.5 MB',
		'lang'      => 'DE',
		'available' => true,
		'url'       => $emifree_catalog_uri_es . 'emifree_eco_air_cleaner_manometer_print_Nov_2026_v2.pdf',
	),
	// Folletos del EARIA 1000 entregados por el cliente el 2026-12-04.
	// El archivo alemán se escribe "Broschuere" (sin tilde, ASCII) y
	// termina en _DE, el inglés en _EN_2026; se conservan tal cual.
	array(
		'name'      => 'Folleto del producto EARIA 1000 — 2026',
		'filename'  => 'emifree_EARIA_1000_electrostatic_brochure_EN_2026.pdf',
		'size'      => '5.3 MB',
		'lang'      => 'EN',
		'available' => true,
		'url'       => $emifree_catalog_uri_es . 'emifree_EARIA_1000_electrostatic_brochure_EN_2026.pdf',
	),
	array(
		'name'      => 'Folleto del producto EARIA 1000 — 2026',
		'filename'  => 'emifree_EARIA_1000_Elektrostatische_Filtration_Broschuere_DE.pdf',
		'size'      => '5.2 MB',
		'lang'      => 'DE',
		'available' => true,
		'url'       => $emifree_catalog_uri_es . 'emifree_EARIA_1000_Elektrostatische_Filtration_Broschuere_DE.pdf',
	),
);
?>

<div class="min-h-screen bg-white">

	<div class="bg-slate-50 border-b border-slate-200">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-16">
			<a href="<?php echo esc_url( home_url( '/es/' ) ); ?>" class="inline-flex items-center gap-2 text-blue-700 hover:text-blue-800 font-medium mb-6 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 rounded">
				<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5"></path>
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m12 19-7-7 7-7"></path>
				</svg>
				Volver al inicio
			</a>

			<nav aria-label="Migas de pan" class="mb-6 text-sm text-slate-500">
				<ol class="flex flex-wrap items-center gap-1">
					<li><a href="<?php echo esc_url( home_url( '/es/' ) ); ?>" class="hover:text-blue-700">Inicio</a></li>
					<li aria-hidden="true">/</li>
					<li><a href="<?php echo esc_url( home_url( '/es/#knowledge' ) ); ?>" class="hover:text-blue-700">Conocimiento</a></li>
					<li aria-hidden="true">/</li>
					<li aria-current="page" class="text-slate-700">Descargas</li>
				</ol>
			</nav>

			<h1 class="text-4xl md:text-5xl font-bold text-zinc-900 mb-4">Catálogos</h1>
			<p class="text-xl text-zinc-600 max-w-3xl">
				Descargue los catálogos de producto y las fichas técnicas de Emifree en PDF. El catálogo del ECO AIR Cleaner (inglés y alemán, edición de noviembre de 2026) es la referencia principal de nuestra línea de filtración mecánica autolimpiable, y el folleto del producto EARIA 1000 (inglés y alemán) cubre la línea de producto electrostática.
			</p>
		</div>
	</div>

	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 relative xl:pr-64">
		<?php get_template_part( 'template-parts/partials/skyscraper-banner' ); ?>

		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-12">
			<?php foreach ( $emifree_catalog_pdfs_es as $emifree_pdf ) : ?>
				<?php emifree_knowledge_pdf_card( $emifree_pdf, $emifree_knowledge_icons_es ); ?>
			<?php endforeach; ?>
		</div>

		<div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
			<div>
				<h2 class="text-2xl md:text-3xl font-bold text-zinc-900 mb-4">Cómo utilizar estos catálogos</h2>
				<p class="text-lg text-slate-600 mb-6 leading-relaxed">
					El catálogo del ECO AIR Cleaner es la referencia técnica de nuestra línea de filtración mecánica autolimpiable: caudales de aire, opciones HEPA, variantes de montaje y planos de acotación. Utilícelo en la fase de selección de la instalación, cuando quiera comparar la solución ECO AIR con las alternativas de cartucho o electrostáticas en la misma página.
				</p>
				<p class="text-lg text-slate-600 leading-relaxed">
					Todos los catálogos de abajo están disponibles en inglés y alemán. Si necesita una ficha técnica concreta (por ejemplo, un plano CAD para un montaje especial), nuestro equipo de ingeniería puede crearla a petición.
				</p>
			</div>

			<div class="rounded-3xl p-8 md:p-12 text-white" style="background: linear-gradient(90deg, #1d4ed8 0%, #06b6d4 100%);">
				<h2 class="text-2xl md:text-3xl font-bold mb-4">¿Necesita documentación específica?</h2>
				<p class="text-lg text-blue-100 mb-8">
					¿No encuentra lo que busca? Contacte con nuestro equipo técnico para fichas técnicas individuales, planos CAD o documentación específica para su aplicación.
				</p>
				<a
					href="<?php echo esc_url( home_url( '/es/#contact' ) ); ?>"
					class="inline-flex items-center gap-2 bg-white text-blue-700 px-8 py-4 rounded-full font-semibold hover:bg-blue-50 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2"
				>
					Contactar con el soporte técnico
					<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
						<?php echo $emifree_knowledge_icons_es['arrow-right']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, controlled SVG markup. ?>
					</svg>
				</a>
			</div>
		</div>

		<div class="mt-8 pt-12 border-t border-slate-200">
			<h2 class="text-2xl font-bold text-zinc-900 mb-4">Más contenido del hub de Conocimiento</h2>
			<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
				<a href="<?php echo esc_url( home_url( '/es/conocimiento/perspectivas/' ) ); ?>" class="block p-5 rounded-xl border border-slate-200 hover:border-blue-200 hover:bg-blue-50 transition-colors">
					<p class="font-semibold text-zinc-900 mb-1">Guías técnicas</p>
					<p class="text-sm text-slate-600">Guías técnicas y notas de campo.</p>
				</a>
				<a href="<?php echo esc_url( home_url( '/es/conocimiento/sobre-nosotros/' ) ); ?>" class="block p-5 rounded-xl border border-slate-200 hover:border-blue-200 hover:bg-blue-50 transition-colors">
					<p class="font-semibold text-zinc-900 mb-1">Sobre nosotros</p>
					<p class="text-sm text-slate-600">Nuestra historia, misión y socios.</p>
				</a>
				<a href="<?php echo esc_url( home_url( '/es/conocimiento/calculadoras/' ) ); ?>" class="block p-5 rounded-xl border border-slate-200 hover:border-blue-200 hover:bg-blue-50 transition-colors">
					<p class="font-semibold text-zinc-900 mb-1">Calculadoras gratuitas</p>
					<p class="text-sm text-slate-600">Dimensionamiento de conductos + calculadora de pérdida de presión.</p>
				</a>
			</div>
		</div>

	</div>

</div>
