<?php
/**
 * Knowledge sub-page, ES: /es/conocimiento/perspectivas/
 *
 * Variante española de page-knowledge-insights-de.php. Lista el feed
 * completo del blog en español (array PHP heredado + entradas CPT,
 * más recientes primero) y termina con un CTA "Ver todos los
 * artículos" de vuelta a /es/blog/.
 *
 * Introducción sustantiva para que la página no sea solo una lista de
 * artículos, sino que explique a los visitantes de búsqueda qué
 * temas encontrarán aquí.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/knowledge.php';
require_once get_template_directory() . '/inc/blog-cards.php';

$emifree_es_blog_posts = function_exists( 'emifree_blog_posts_es' )
	? emifree_blog_posts_es()
	: array();
$emifree_es_all_posts   = emifree_get_all_blog_posts_merged( 'es', $emifree_es_blog_posts );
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
					<li aria-current="page" class="text-slate-700">Guías técnicas</li>
				</ol>
			</nav>

			<h1 class="text-4xl md:text-5xl font-bold text-zinc-900 mb-4">Guías técnicas</h1>
			<p class="text-xl text-zinc-600 max-w-3xl">
				Guías de ingeniería, referencias de dimensionamiento y notas de campo sobre la filtración industrial de aire, la separación de niebla de aceite y el dimensionamiento de conductos de climatización. Las entradas tratan la selección de filtros, la terminología de la pérdida de presión (pérdida de presión frente a caída de presión), la metodología del dimensionamiento de conductos y casos de éxito del mecanizado CNC, el sector del automóvil y la industria pesada.
			</p>
		</div>
	</div>

	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 relative xl:pr-64">
		<?php get_template_part( 'template-parts/partials/skyscraper-banner' ); ?>
		<?php if ( empty( $emifree_es_all_posts ) ) : ?>
			<p class="text-slate-600">Todavía no hay artículos publicados. Vuelva pronto o consulte el <a href="<?php echo esc_url( home_url( '/es/blog/' ) ); ?>" class="text-blue-700 hover:text-blue-800 font-medium">archivo del blog</a> completo.</p>
		<?php else : ?>
			<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
				<?php foreach ( $emifree_es_all_posts as $emifree_post ) : ?>
					<?php emifree_featured_blog_card( $emifree_post, 'es' ); ?>
				<?php endforeach; ?>
			</div>

			<div class="text-center">
				<a
					href="<?php echo esc_url( home_url( '/es/blog/' ) ); ?>"
					class="inline-flex items-center gap-2 bg-white border-2 border-blue-700 text-blue-700 px-8 py-3 rounded-full font-semibold hover:bg-blue-700 hover:text-white transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2"
				>
					Ver todos los artículos
					<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14"></path>
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m12 5 7 7-7 7"></path>
					</svg>
				</a>
			</div>
		<?php endif; ?>

		<?php /* Enlaces cruzados de vuelta al hub de Conocimiento */ ?>
		<div class="mt-16 pt-12 border-t border-slate-200">
			<h2 class="text-2xl font-bold text-zinc-900 mb-4">Más contenido del hub de Conocimiento</h2>
			<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
				<a href="<?php echo esc_url( home_url( '/es/conocimiento/sobre-nosotros/' ) ); ?>" class="block p-5 rounded-xl border border-slate-200 hover:border-blue-200 hover:bg-blue-50 transition-colors">
					<p class="font-semibold text-zinc-900 mb-1">Sobre nosotros</p>
					<p class="text-sm text-slate-600">Nuestra historia, misión y socios.</p>
				</a>
				<a href="<?php echo esc_url( home_url( '/es/conocimiento/calculadoras/' ) ); ?>" class="block p-5 rounded-xl border border-slate-200 hover:border-blue-200 hover:bg-blue-50 transition-colors">
					<p class="font-semibold text-zinc-900 mb-1">Calculadoras gratuitas</p>
					<p class="text-sm text-slate-600">Dimensionamiento de conductos + calculadora de pérdida de presión.</p>
				</a>
				<a href="<?php echo esc_url( home_url( '/es/conocimiento/descargas/' ) ); ?>" class="block p-5 rounded-xl border border-slate-200 hover:border-blue-200 hover:bg-blue-50 transition-colors">
					<p class="font-semibold text-zinc-900 mb-1">Catálogos</p>
					<p class="text-sm text-slate-600">Catálogo ECO AIR, fichas técnicas.</p>
				</a>
			</div>
		</div>
	</div>

</div>
