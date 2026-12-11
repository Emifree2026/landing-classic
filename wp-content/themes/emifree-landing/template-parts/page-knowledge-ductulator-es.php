<?php
/**
 * Knowledge Ductulator (ES), /es/conocimiento/calculadora-conductos/.
 *
 * Equivalente español de template-parts/page-knowledge-ductulator-de.php.
 * Separación estricta por idioma (no una rama de idioma), siguiendo la
 * convención i18n del tema activo, ver page-blog-de.php.
 *
 * Los nombres de los inputs y los atributos data-duct-* se conservan
 * tal cual: el JavaScript los lee.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$emifree_duct_i18n_es = array(
	'title'           => 'Calculadora de conductos',
	'subtitle'        => 'Dimensione conductos circulares o rectangulares de ventilación a partir del caudal de aire, la pérdida por fricción objetivo o la velocidad objetivo. Aire normal (21 °C, nivel del mar).',
	'mode'            => 'Modo de dimensionamiento',
	'modeFriction'    => 'Pérdida por fricción',
	'modeVelocity'    => 'Velocidad',
	'modeKnown'       => 'Tamaño conocido',
	'airflow'         => 'Caudal de aire',
	'cfm'             => 'CFM',
	'm3h'             => 'm³/h',
	'friction'        => 'Pérdida por fricción objetivo',
	'inwg'            => 'in. w.c. / 100 ft',
	'paM'             => 'Pa / m',
	'velocity'        => 'Velocidad objetivo',
	'fpm'             => 'fpm',
	'mS'              => 'm/s',
	'shape'           => 'Forma del conducto',
	'round'           => 'Circular',
	'rect'            => 'Rectangular',
	'units'           => 'Unidades',
	'imperial'        => 'Imperial',
	'metric'          => 'Métrico',
	'material'        => 'Material',
	'matGalvanized'   => 'Acero galvanizado',
	'matAluminum'     => 'Aluminio',
	'matPvc'          => 'PVC',
	'matFiberglass'   => 'Placa de conducto de fibra de vidrio',
	'matFlex'         => 'Conducto flexible (estirado)',
	'matConcrete'     => 'Hormigón',
	'matCustom'       => 'Definido por el usuario',
	'customRough'     => 'Rugosidad (mm)',
	'diameter'        => 'Diámetro',
	'width'           => 'Anchura',
	'height'          => 'Altura',
	'widthIn'         => 'in',
	'heightIn'        => 'in',
	'snap'            => 'Redondear al tamaño estándar',
	'results'         => 'Resultados',
	'labelDiameter'   => 'Diámetro',
	'labelVelocity'   => 'Velocidad',
	'labelFriction'   => 'Pérdida por fricción',
	'labelReynolds'   => 'Número de Reynolds',
	'labelFf'         => 'Factor de fricción',
	'labelEqDiameter' => 'Ø equivalente',
	'resultEmpty'     => 'Introduzca el caudal de aire para empezar.',
	'schematicEmpty'  => 'Todavía no hay conducto',
	'schematicLabel'  => 'Esquema',
	'disclaimer'      => 'Solo dimensionamiento de un tramo individual. Para sistemas de varios tramos, pérdidas por accesorios, corrección de temperatura/altitud o tablas de conductos, consulte a un ingeniero de climatización. Véase la metodología y las limitaciones más abajo.',
	'backLink'        => 'Volver a Conocimiento',
);

wp_localize_script( 'emifree-section-ductulator', 'EMIFREE_DUCTULATOR_I18N', $emifree_duct_i18n_es );
?>

<div class="duct-root min-h-screen bg-white">

	<?php /* ----- Banda de cabecera ----- */ ?>
	<div class="bg-slate-50 border-b border-slate-200">
		<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-12">
			<a href="<?php echo esc_url( home_url( '/es/' ) ); ?>" class="inline-flex items-center gap-2 text-blue-700 hover:text-blue-800 font-medium mb-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 rounded">
				<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5"></path>
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m12 19-7-7 7-7"></path>
				</svg>
				Volver al inicio
			</a>
			<br>
			<a href="<?php echo esc_url( home_url( '/es/conocimiento/calculadoras/' ) ); ?>" class="inline-flex items-center gap-2 text-blue-700 hover:text-blue-800 font-medium mb-6 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 rounded">
				<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5"></path>
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m12 19-7-7 7-7"></path>
				</svg>
				Volver a las herramientas
			</a>

			<nav aria-label="breadcrumb" class="mb-6 text-sm text-zinc-500">
				<a href="<?php echo esc_url( home_url( '/es/' ) ); ?>" class="hover:text-blue-700">Inicio</a>
				<span class="mx-2" aria-hidden="true">/</span>
				<a href="<?php echo esc_url( home_url( '/es/#knowledge' ) ); ?>" class="hover:text-blue-700">Conocimiento</a>
				<span class="mx-2" aria-hidden="true">/</span>
				<span class="text-zinc-700">Calculadora de conductos</span>
			</nav>

			<h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-zinc-900 leading-tight mb-4">
				Calculadora de conductos
			</h1>
			<p class="text-lg text-zinc-600 max-w-3xl">
				Dimensione conductos circulares o rectangulares de ventilación a partir del caudal de aire, la pérdida por fricción objetivo o la velocidad objetivo. Aire normal (21 °C, nivel del mar).
			</p>
		</div>
	</div>

	<?php /* ----- Cuerpo de la herramienta ----- */ ?>
	<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 relative xl:pr-64">
		<?php get_template_part( 'template-parts/partials/skyscraper-banner' ); ?>
		<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

			<form class="lg:col-span-2 space-y-6 bg-slate-50 border border-slate-200 rounded-2xl p-6" onsubmit="return false;">

					<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
						<label class="block">
							<span class="block text-sm font-medium text-zinc-700 mb-1">Unidades</span>
							<select name="duct-units" class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
								<option value="metric" selected>Métrico (m³/h, Pa/m, m/s)</option>
								<option value="imperial">Imperial (CFM, in.wg, fpm)</option>
							</select>
						</label>
						<label class="block">
							<span class="block text-sm font-medium text-zinc-700 mb-1">Forma del conducto</span>
							<select name="duct-shape" class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
								<option value="round" selected>Circular</option>
								<option value="rect">Rectangular</option>
							</select>
						</label>
					</div>

					<fieldset class="space-y-2">
						<legend class="text-sm font-medium text-zinc-700 mb-1">Modo de dimensionamiento</legend>
						<div class="flex flex-wrap gap-3">
							<label class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-slate-300 bg-white cursor-pointer hover:border-blue-400">
								<input type="radio" name="duct-mode" value="friction" checked class="text-blue-600 focus:ring-blue-500">
								<span class="text-sm">A partir de la pérdida por fricción</span>
							</label>
							<label class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-slate-300 bg-white cursor-pointer hover:border-blue-400">
								<input type="radio" name="duct-mode" value="velocity" class="text-blue-600 focus:ring-blue-500">
								<span class="text-sm">A partir de la velocidad objetivo</span>
							</label>
							<label class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-slate-300 bg-white cursor-pointer hover:border-blue-400">
								<input type="radio" name="duct-mode" value="known" class="text-blue-600 focus:ring-blue-500">
								<span class="text-sm">Tamaño conocido</span>
							</label>
						</div>
					</fieldset>

					<label class="block">
						<span class="block text-sm font-medium text-zinc-700 mb-1">Caudal de aire</span>
						<div class="flex">
							<input type="number" name="duct-q" min="0" step="any" value="1700"
								class="flex-1 rounded-l-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500" inputmode="decimal">
							<span class="inline-flex items-center px-3 rounded-r-lg border border-l-0 border-slate-300 bg-slate-100 text-slate-600 text-sm" data-duct-units="imperial" style="display:none;">CFM</span>
							<span class="inline-flex items-center px-3 rounded-r-lg border border-l-0 border-slate-300 bg-slate-100 text-slate-600 text-sm" data-duct-units="metric">m³/h</span>
						</div>
					</label>

					<label class="block" data-duct-show="friction">
						<span class="block text-sm font-medium text-zinc-700 mb-1">Pérdida por fricción objetivo</span>
						<div class="flex">
							<input type="number" name="duct-friction" min="0" step="any" value="0.85"
								class="flex-1 rounded-l-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500" inputmode="decimal">
							<span class="inline-flex items-center px-3 rounded-r-lg border border-l-0 border-slate-300 bg-slate-100 text-slate-600 text-sm" data-duct-units="imperial" style="display:none;">in. w.c. / 100 ft</span>
							<span class="inline-flex items-center px-3 rounded-r-lg border border-l-0 border-slate-300 bg-slate-100 text-slate-600 text-sm" data-duct-units="metric">Pa / m</span>
						</div>
					</label>

					<label class="block" data-duct-show="velocity" style="display:none;">
						<span class="block text-sm font-medium text-zinc-700 mb-1">Velocidad objetivo</span>
						<div class="flex">
							<input type="number" name="duct-velocity" min="0" step="any" value="7.5"
								class="flex-1 rounded-l-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500" inputmode="decimal">
							<span class="inline-flex items-center px-3 rounded-r-lg border border-l-0 border-slate-300 bg-slate-100 text-slate-600 text-sm" data-duct-units="imperial" style="display:none;">fpm</span>
							<span class="inline-flex items-center px-3 rounded-r-lg border border-l-0 border-slate-300 bg-slate-100 text-slate-600 text-sm" data-duct-units="metric">m/s</span>
						</div>
					</label>

					<label class="block" data-duct-show="known" data-duct-duct="round" style="display:none;">
						<span class="block text-sm font-medium text-zinc-700 mb-1">Diámetro</span>
						<div class="flex">
							<input type="number" name="duct-d-round" min="0" step="any" value="300"
								class="flex-1 rounded-l-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500" inputmode="decimal">
							<span class="inline-flex items-center px-3 rounded-r-lg border border-l-0 border-slate-300 bg-slate-100 text-slate-600 text-sm" data-duct-units="imperial" style="display:none;">in</span>
							<span class="inline-flex items-center px-3 rounded-r-lg border border-l-0 border-slate-300 bg-slate-100 text-slate-600 text-sm" data-duct-units="metric">mm</span>
						</div>
					</label>

					<div class="grid grid-cols-2 gap-4" data-duct-show="known" data-duct-duct="rect" style="display:none;">
						<label class="block">
							<span class="block text-sm font-medium text-zinc-700 mb-1">Anchura</span>
							<div class="flex">
								<input type="number" name="duct-w" min="0" step="any" value="600"
									class="flex-1 rounded-l-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500" inputmode="decimal">
								<span class="inline-flex items-center px-3 rounded-r-lg border border-l-0 border-slate-300 bg-slate-100 text-slate-600 text-sm" data-duct-units="imperial" style="display:none;">in</span>
								<span class="inline-flex items-center px-3 rounded-r-lg border border-l-0 border-slate-300 bg-slate-100 text-slate-600 text-sm" data-duct-units="metric">mm</span>
							</div>
						</label>
						<label class="block">
							<span class="block text-sm font-medium text-zinc-700 mb-1">Altura</span>
							<div class="flex">
								<input type="number" name="duct-h" min="0" step="any" value="300"
									class="flex-1 rounded-l-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500" inputmode="decimal">
								<span class="inline-flex items-center px-3 rounded-r-lg border border-l-0 border-slate-300 bg-slate-100 text-slate-600 text-sm" data-duct-units="imperial" style="display:none;">in</span>
								<span class="inline-flex items-center px-3 rounded-r-lg border border-l-0 border-slate-300 bg-slate-100 text-slate-600 text-sm" data-duct-units="metric">mm</span>
							</div>
						</label>
					</div>

					<label class="block">
						<span class="block text-sm font-medium text-zinc-700 mb-1">Material</span>
						<select name="duct-material" class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
							<option value="galvanized" selected>Acero galvanizado (ε = 0,09 mm)</option>
							<option value="aluminum">Aluminio (ε = 0,04 mm)</option>
							<option value="pvc">PVC (ε = 0,03 mm)</option>
							<option value="fiberglass">Placa de conducto de fibra de vidrio (ε = 0,9 mm)</option>
							<option value="flex">Conducto flexible, estirado (ε = 1,0 mm)</option>
							<option value="concrete">Hormigón (ε = 1,5 mm)</option>
							<option value="custom">Rugosidad definida por el usuario…</option>
						</select>
					</label>

					<label class="block" style="display:none;">
						<span class="block text-sm font-medium text-zinc-700 mb-1">Rugosidad definida por el usuario (mm)</span>
						<input type="number" name="duct-custom-rough" min="0" step="any" value="0.09"
							class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500" inputmode="decimal">
					</label>

					<label class="inline-flex items-center gap-2">
						<input type="checkbox" name="duct-snap" checked class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
						<span class="text-sm text-zinc-700">Redondear al siguiente tamaño estándar</span>
					</label>

					<div class="pt-2 border-t border-slate-200">
						<button type="button" data-duct-reset class="inline-flex items-center gap-2 text-sm text-slate-600 hover:text-blue-700 font-medium focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 rounded">
							<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
								<polyline points="1 4 1 10 7 10"></polyline>
								<path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path>
							</svg>
							Restablecer los valores estándar
						</button>
					</div>

				</form>

				<aside class="space-y-6">
					<div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
						<h2 class="text-lg font-bold text-zinc-900 mb-4">Resultados</h2>
						<div data-duct-result class="space-y-1 text-sm">
							<p class="text-slate-500">Introduzca el caudal de aire para empezar.</p>
						</div>
					</div>

					<div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
						<h2 class="text-lg font-bold text-zinc-900 mb-4">Esquema</h2>
						<svg data-duct-schematic viewBox="0 0 200 140" class="w-full h-36 text-blue-700"
							xmlns="http://www.w3.org/2000/svg" aria-label="Esquema del conducto">
							<text x="100" y="60" text-anchor="middle" fill="#94a3b8" font-size="12">Todavía no hay conducto</text>
						</svg>
					</div>

					<div class="text-xs text-slate-500 leading-relaxed">
						Solo dimensionamiento de un tramo individual. Para sistemas de varios tramos, pérdidas por accesorios, corrección de temperatura/altitud o tablas de conductos, consulte a un ingeniero de climatización. Véase la metodología y las limitaciones más abajo.
					</div>
				</aside>

		</div>

		<section class="mt-16 prose max-w-none text-zinc-700">
			<h2 class="text-2xl font-bold text-zinc-900">Metodología</h2>
			<p>
				La calculadora de conductos implementa un modelo de dimensionamiento de tramo individual con tres modos: tamaño del conducto a partir del caudal de aire + pérdida por fricción objetivo; tamaño del conducto a partir del caudal de aire + velocidad objetivo; o evaluación de un tamaño de conducto existente en cuanto a velocidad, pérdida por fricción y número de Reynolds. Se admiten conductos circulares y rectangulares.
			</p>
			<h3 class="text-xl font-semibold text-zinc-900 mt-8">Pérdida de presión</h3>
			<p>
				La pérdida de presión por unidad de longitud sigue la ecuación de Darcy-Weisbach, <code>ΔP/L = f · (V²/2D) · ρ</code>, donde <em>f</em> es el factor de fricción de Darcy, <em>V</em> la velocidad del aire, <em>D</em> el diámetro del conducto (o el diámetro equivalente en conductos rectangulares) y <em>ρ</em> la densidad del aire.
			</p>
			<h3 class="text-xl font-semibold text-zinc-900 mt-8">Factor de fricción</h3>
			<p>
				Se utiliza la aproximación explícita de Swamee-Jain de la ecuación de Colebrook-White para evitar una solución iterativa interna: <code>f = 0,25 / [log₁₀(ε/(3,7D) + 5,74/Re^0,9)]²</code>. Esta es la fórmula estándar para flujo completamente turbulento y cubre casi todas las velocidades de conducto de climatización.
			</p>
			<h3 class="text-xl font-semibold text-zinc-900 mt-8">Diámetro circular equivalente</h3>
			<p>
				Los conductos rectangulares utilizan el diámetro circular equivalente ASHRAE con la misma pérdida por fricción y la misma capacidad de caudal: <code>De = 1,30 · (ab)^0,625 / (a + b)^0,25</code>.
			</p>
			<h3 class="text-xl font-semibold text-zinc-900 mt-8">Aire normal</h3>
			<p>
				Aire normal asumido: 21 °C a nivel del mar, ρ = 1,204 kg/m³, ν = 1,51×10⁻⁵ m²/s. Sin corrección de temperatura, altitud ni humedad.
			</p>
			<h3 class="text-xl font-semibold text-zinc-900 mt-8">Valor de referencia</h3>
			<p>
				La configuración por defecto es <strong>1700 m³/h</strong> a <strong>0,85 Pa/m</strong> con acero galvanizado y conducto circular. El solucionador devuelve un diámetro de aproximadamente <strong>345 mm</strong> a una velocidad cercana a <strong>5,05 m/s</strong>. Con el redondeo al tamaño estándar activado se redondea a <strong>350 mm</strong> (~4,9 m/s). Esto coincide con las tablas métricas de dimensionamiento estándar de conductos para estas entradas.
			</p>
			<h3 class="text-xl font-semibold text-zinc-900 mt-8">Limitaciones</h3>
			<ul>
				<li>Solo tramos rectos individuales, sin biblioteca de pérdidas por accesorios o codos, sin pérdidas de presión acumuladas a lo largo de un ramal.</li>
				<li>La lista de tamaños estándar es una aproximación razonable, no una especificación de fabricante.</li>
				<li>Los valores de referencia de velocidad (2,5–12,5 m/s) son genéricos; no están ligados a la posición del conducto ni al tipo de edificio.</li>
				<li>Sin advertencia SMACNA para relaciones de aspecto superiores a ~4:1.</li>
			</ul>
		</section>

		<?php /* Notas importantes, exención de responsabilidad; el usuario debe contrastarlas con especialistas. */ ?>
		<aside class="mt-10 p-6 bg-amber-50 border border-amber-300 rounded-lg" aria-labelledby="duct-important-instructions-es">
			<h2 id="duct-important-instructions-es" class="text-2xl font-bold text-zinc-900 mb-3">Notas importantes</h2>
			<p class="text-zinc-800 leading-relaxed mb-3">
				Por favor, contacte con nosotros por correo electrónico en
				<a href="mailto:info@emifree.com" class="text-blue-700 hover:text-blue-800 underline focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 rounded">info@emifree.com</a>,
				si detecta errores, imprecisiones o cualquier otra indicación inaceptable.
			</p>
			<p class="text-zinc-800 leading-relaxed">
				El contenido de esta herramienta puede ser utilizado por cualquier persona física o jurídica <strong>SIN GARANTÍA</strong> y <strong> SIN RESPONSABILIDAD</strong>. La información importante debe verificarse siempre con fuentes alternativas o con especialistas. Deben respetarse estrictamente todas las normas y prácticas nacionales y locales aplicables a este tema.
			</p>
		</aside>
	</div>

</div>
