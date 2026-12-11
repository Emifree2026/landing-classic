<?php
/**
 * Knowledge sub-page, ES: /es/conocimiento/calculadoras/
 *
 * Variante española de page-knowledge-tools-de.php. Página de
 * collect de las herramientas de ingeniería gratuitas. Las páginas de
 * detalle de cada herramienta siguen siendo las respuestas canónicas
 * para sus consultas de cola larga (mitigación de canibalización).
 *
 * La introducción sustantiva "Elija la herramienta adecuada" convierte
 * esta página en un hub real y no en un duplicado de las páginas de
 * herramientas.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$emifree_tools_icons_es = array(
	'calculator' => '<rect x="4" y="2" width="16" height="20" rx="2"></rect><line x1="8" y1="6" x2="16" y2="6"></line><line x1="8" y1="10" x2="10" y2="10"></line><line x1="13" y1="10" x2="16" y2="10"></line><line x1="8" y1="14" x2="10" y2="14"></line><line x1="13" y1="14" x2="16" y2="14"></line><line x1="8" y1="18" x2="16" y2="18"></line>',
	'flow'       => '<path d="M5 12h14"></path><path d="M12 5l7 7-7 7"></path>',
);

$emifree_tools_list_es = array(
	// Las rutas de las calculadoras son las URLs registradas en el
	// árbol español bajo /es/conocimiento/: el dimensionador de
	// conductos vive en /es/conocimiento/calculadora-conductos/ y la
	// calculadora de pérdida de presión en
	// /es/conocimiento/calculadora-perdida-presion/. Usar un slug
	// equivocado enviaría a los usuarios a la portada o a un 404;
	// estas rutas dan acceso a la calculadora real.
	array(
		'slug'        => 'calculadora-conductos',
		'title'       => 'Calculadora de dimensionamiento de conductos',
		'description' => 'Dimensione conductos circulares o rectangulares de climatización a partir del caudal de aire, la tasa de fricción o la velocidad. Darcy-Weisbach + Swamee-Jain + diámetro equivalente ASHRAE. Métrica e imperial.',
		'icon'        => 'calculator',
		'url'         => home_url( '/es/conocimiento/calculadora-conductos/' ),
		'when_to_use' => 'Utilice esta herramienta cuando deba elegir la sección transversal de un conducto para un caudal de aire dado y una tasa de fricción objetivo por metro (o por 100 pies). La salida incluye equivalentes circulares y rectangulares para compararlos con las secciones existentes.',
	),
	array(
		'slug'        => 'calculadora-perdida-presion',
		'title'       => 'Calculadora de pérdida de presión',
		'description' => 'Calcule la pérdida de presión total (Pa) de un tramo de conducto. Pérdidas por fricción en tubos rectos + pérdidas por factor K en codos, derivaciones en T y reducciones. Darcy-Weisbach + ASHRAE. Con corrección por niebla de aceite y polvos.',
		'icon'        => 'flow',
		'url'         => home_url( '/es/conocimiento/calculadora-perdida-presion/' ),
		'when_to_use' => 'Utilice esta herramienta cuando ya tenga la geometría del conducto y necesite saber qué presión estática debe vencer el ventilador, incluidas las pérdidas en codos, derivaciones en T y reducciones, así como las correcciones por niebla de aceite y polvos en caudales cargados.',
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
					<li aria-current="page" class="text-slate-700">Calculadoras gratuitas</li>
				</ol>
			</nav>

			<h1 class="text-4xl md:text-5xl font-bold text-zinc-900 mb-4">Calculadoras gratuitas</h1>
			<p class="text-xl text-zinc-600 max-w-3xl">
				Dos calculadoras gratuitas en el navegador para la ingeniería de climatización y de la filtración de aire. Ambas implementan la ecuación de fricción de Darcy-Weisbach con la fórmula explícita de Swamee-Jain para el factor de fricción, los mismos métodos que en ASHRAE Fundamentals y VDI 3802. Sin registro ni instalación; las fórmulas son visibles en cada página para que puedan comprobarse.
			</p>
		</div>
	</div>

	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 relative xl:pr-64">
		<?php get_template_part( 'template-parts/partials/skyscraper-banner' ); ?>

		<section class="mb-12">
			<h2 class="text-2xl md:text-3xl font-bold text-zinc-900 mb-4">Elija la herramienta adecuada</h2>
			<p class="text-lg text-slate-600 mb-4 leading-relaxed">
				La mayoría de los cálculos de climatización y de filtración de aire se reducen a dos preguntas: <strong>¿Qué sección transversal debería tener el conducto?</strong> y <strong>¿Qué pérdida de presión resulta de ello?</strong> Estas preguntas están relacionadas, pero corresponden a fases de diseño distintas, y Emifree ofrece una calculadora propia para cada una.
			</p>
			<p class="text-lg text-slate-600 leading-relaxed">
				La <strong>calculadora de dimensionamiento de conductos</strong> es para la <em>fase de selección de la instalación</em>: usted tiene un caudal objetivo (m3/h o CFM) y un presupuesto de tasa de fricción (Pa/m o in.wg por 100 pies) y necesita saber qué sección especificar. La <strong>calculadora de pérdida de presión</strong> es para la <em>fase de diseño del sistema</em>: usted ya tiene la geometría del conducto y necesita conocer la presión estática total que debe vencer el ventilador, incluidas las pérdidas por factor K en codos, derivaciones en T y reducciones, más los factores de corrección por niebla de aceite y polvos en caudales cargados.
			</p>
		</section>

		<div class="flex items-center gap-2 mb-8 text-zinc-700">
			<svg class="w-5 h-5 text-blue-700" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3h6l3 5v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V8l3-5z"></path>
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6"></path>
			</svg>
			<h2 class="text-2xl font-bold">Herramientas disponibles</h2>
		</div>

		<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
			<?php foreach ( $emifree_tools_list_es as $emifree_tool ) : ?>
				<a href="<?php echo esc_url( $emifree_tool['url'] ); ?>" class="group block bg-slate-50 hover:bg-blue-50 border border-slate-200 hover:border-blue-200 rounded-2xl p-6 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
					<div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center mb-4 group-hover:bg-blue-200 transition-colors">
						<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
							<?php echo $emifree_tools_icons_es[ $emifree_tool['icon'] ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, controlled SVG markup. ?>
						</svg>
					</div>
					<p class="text-lg font-bold text-zinc-900 group-hover:text-blue-800 leading-snug">
						<?php echo esc_html( $emifree_tool['title'] ); ?>
					</p>
					<p class="text-sm text-zinc-600 mt-2"><?php echo esc_html( $emifree_tool['description'] ); ?></p>
					<p class="text-sm text-slate-700 mt-3 leading-relaxed">
						<strong>Recomendación de uso:</strong> <?php echo esc_html( $emifree_tool['when_to_use'] ); ?>
					</p>
					<span class="inline-flex items-center gap-1 mt-4 text-sm font-medium text-blue-700 group-hover:gap-2 transition-all">
						Abrir la herramienta
						<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14"></path>
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m12 5 7 7-7 7"></path>
						</svg>
					</span>
				</a>
			<?php endforeach; ?>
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
				<a href="<?php echo esc_url( home_url( '/es/conocimiento/descargas/' ) ); ?>" class="block p-5 rounded-xl border border-slate-200 hover:border-blue-200 hover:bg-blue-50 transition-colors">
					<p class="font-semibold text-zinc-900 mb-1">Catálogos</p>
					<p class="text-sm text-slate-600">Catálogo ECO AIR, fichas técnicas.</p>
				</a>
			</div>
		</div>

	</div>

</div>
