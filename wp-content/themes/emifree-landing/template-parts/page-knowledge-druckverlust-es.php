<?php
/**
 * Calculadora de pérdida de presión (ES),
 * /es/conocimiento/calculadora-perdida-presion/.
 *
 * Equivalente español de template-parts/page-knowledge-druckverlust-de.php.
 * Separación estricta por idioma (no una rama de idioma), siguiendo la
 * convención i18n del tema activo.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Cadenas de configuración regional que se pasan al JavaScript.
// Solo se conservan las claves de Quick Calc; las claves del antiguo
// constructor visual (toolbox, properties, results, biblioteca de
// factores K) se eliminaron junto con la interfaz de lienzo el
// 2026-08-25.
$emifree_pd_i18n_es = array(
	'airflow'        => 'Caudal de aire',
	'material'       => 'Material',
	'variant'        => 'Aplicación',
	'quickTitle'     => 'Calculadora de tramos de conducto',
	'quickSubtitle'  => 'Cálculo rápido de la pérdida de presión en tramos de conducto industriales.',
	'addSection'     => 'Añadir tramo',
	'remove'         => 'Eliminar',
	'calculate'      => 'Calcular',
	'fanRec'         => 'Ventilador (2× seguridad)',
	'diameter'       => 'Diámetro',
	'components'     => 'Componentes',
	'addRow'         => '+ Añadir componente',
	// Las tres cabeceras de la tabla de resultados — sin estas claves
	// el JS escribía el nombre de la clave en la tabla.
	'frictionLoss'   => 'Fricción',
	'minorLoss'      => 'Pérdidas menores',
	'totalDrop'      => 'ΔP total',
	'methodology'    => 'Metodología',
	'methodBody'     => '<b>1. Propiedades del aire (condiciones normales, 20°C / nivel del mar):</b> ρ = 1,2 kg/m³, μ = 1,81×10⁻⁵ Pa·s. <br><br><b>2. Magnitudes de flujo por tramo:</b> D = diámetro del tramo (m), A = π·D²/4, V = Q/A, Re = ρ·V·D/μ. <br><br><b>3. Factor de fricción (Swamee–Jain, explícito):</b> f = 0,25 / [log₁₀(ε/3,7D + 5,74/Re⁰·⁹)]². ε según el material: acero galvanizado = 0,15 mm, aluminio = 0,0015 mm, acero negro = 0,045 mm. <br><br><b>4. Pérdida por fricción en tubos rectos (Darcy–Weisbach):</b> ΔP_f = f·(L/D)·½·ρ·V² por fila. <br><br><b>5. Pérdida individual por accesorios (factor K, valores medios de Idelchik / ASHRAE):</b> ΔP_m = K·½·ρ·V² por fila. Valores de K: codo de 90° = 0,18, codo de 45° = 0,20, derivación en T = 1,20, derivación en Y = 0,60, reducción = 0,10. <br><br><b>6. Transición de diámetro de la reducción:</b> Si una fila se marca como reducción, el diámetro efectivo del tramo se actualiza al diámetro de salida de la reducción a partir de esa fila. <br><br><b>7. Corrección por aplicación (K_app):</b> La pérdida total bruta se multiplica por 1,0 (climatización), 1,15 (niebla de aceite, tiene en cuenta el arrastre de la película líquida en la pared del tubo) o 1,25 (polvos, tiene en cuenta la aceleración de partículas y el impacto contra la pared). <br><br><b>8. Resultado final:</b> ΔP_total = (Σ ΔP_f + Σ ΔP_m) × K_app. Presión estática de ventilador recomendada = ΔP_total × 2 (margen de seguridad habitual del sector del 2×).',
	'limitations'    => 'Limitaciones',
	'limitBody'      => 'Solo pérdida de presión de un único tramo, sin equilibrado entre varios ramales, sin selección de ventilador ni corrección por temperatura/altitud. Los factores K presuponen flujo turbulento (Re > 4000). Ajuste los valores de K por componente en la biblioteca si su instalación se aparta de los valores por defecto de ASHRAE.',
);

wp_localize_script( 'emifree-section-pressure-drop', 'EMIFREE_PRESSUREDROP_I18N', $emifree_pd_i18n_es );
?>

<div class="pd-root min-h-screen bg-white">

	<div class="bg-slate-50 border-b border-slate-200">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-8">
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
				<span class="text-zinc-700">Calculadora de pérdida de presión</span>
			</nav>

			<h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-zinc-900 leading-tight mb-3">
				Calculadora de pérdida de presión
			</h1>
			<p class="text-base sm:text-lg text-blue-800 font-medium max-w-3xl mb-2">
				También conocida como: calculadora de pérdida de presión en conductos &middot; calculadora de caída de presión del aire &middot; calculadora de presión estática de climatización &middot; calculadora de &Delta;P de ventilador.
			</p>
			<p class="text-lg text-zinc-600 max-w-3xl">
				Calcule la <strong>pérdida de presión</strong> en conductos de climatización, ventiladores y sistemas de extracción industrial. Herramienta gratuita en línea para la recogida de niebla de aceite, la extracción de polvos y la climatización estándar &mdash; sin registro ni instalación. Basada en la fricción de Darcy&ndash;Weisbach + los factores K de Idelchik / ASHRAE con corrección por aplicación para niebla de aceite y polvos.
			</p>
		</div>
	</div>

	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 relative xl:pr-64">
		<?php get_template_part( 'template-parts/partials/skyscraper-banner' ); ?>
		<div data-pd-tab="quick" class="pd-tab-panel">
			<div class="bg-white border border-slate-200 rounded-2xl p-6">
				<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
					<h2 class="text-lg font-bold text-zinc-900" data-pd-i18n="quickTitle">Calculadora de tramos de conducto</h2>
					<button type="button" data-pd-quick-calc class="self-start sm:self-auto inline-flex items-center gap-2 px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white rounded-lg font-medium text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500" data-pd-i18n="calculate">Calcular</button>
				</div>

				<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 pb-4 border-b border-slate-200">
					<label class="flex flex-col gap-1">
						<span class="text-xs font-medium text-slate-600 uppercase tracking-wider" data-pd-i18n="airflow">Caudal de aire</span>
						<div class="flex">
							<input type="number" name="pd-quick-airflow" min="0" step="any" value="1700" class="flex-1 min-w-0 rounded-l border border-slate-300 px-2 py-1.5 text-sm" inputmode="decimal">
							<span class="inline-flex items-center px-2 rounded-r border border-l-0 border-slate-300 bg-slate-50 text-slate-600 text-xs flex-shrink-0">m³/h</span>
						</div>
					</label>
					<label class="flex flex-col gap-1">
						<span class="text-xs font-medium text-slate-600 uppercase tracking-wider" data-pd-i18n="material">Material</span>
						<select name="pd-quick-material" class="rounded border border-slate-300 px-2 py-1.5 text-sm">
							<option value="galvanized" selected>Acero galvanizado (k=0,15mm)</option>
							<option value="aluminum">Aluminio (k=0,0015mm)</option>
							<option value="blackSteel">Acero negro (k=0,045mm)</option>
						</select>
					</label>
					<label class="flex flex-col gap-1">
						<span class="text-xs font-medium text-slate-600 uppercase tracking-wider" data-pd-i18n="variant">Aplicación</span>
						<select name="pd-quick-variant" class="rounded border border-slate-300 px-2 py-1.5 text-sm">
							<option value="oil-mist" selected>Niebla de aceite</option>
							<option value="dust">Polvos</option>
							<option value="hvac">Climatización</option>
						</select>
					</label>
				</div>

				<div data-pd-quick-sections class="space-y-3"></div>

				<button type="button" data-pd-quick-add-section class="mt-3 inline-flex items-center gap-2 text-sm text-blue-700 hover:text-blue-800 font-medium focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 rounded">
					<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
					<span data-pd-i18n="addSection">Añadir tramo</span>
				</button>

				<div data-pd-quick-result class="hidden mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
					<div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
						<div>
							<div class="text-xs text-slate-600 uppercase tracking-wider" data-pd-i18n="frictionLoss">Fricción</div>
							<div data-pd-quick-friction class="font-mono text-lg font-bold text-zinc-900">0 Pa</div>
						</div>
						<div>
							<div class="text-xs text-slate-600 uppercase tracking-wider" data-pd-i18n="minorLoss">Pérdidas menores</div>
							<div data-pd-quick-minor class="font-mono text-lg font-bold text-zinc-900">0 Pa</div>
						</div>
						<div>
							<div class="text-xs text-slate-600 uppercase tracking-wider" data-pd-i18n="totalDrop">ΔP total</div>
							<div data-pd-quick-total class="font-mono text-xl font-bold text-blue-700">0 Pa</div>
						</div>
						<div>
							<div class="text-xs text-slate-600 uppercase tracking-wider" data-pd-i18n="fanRec">Ventilador (2× seguridad)</div>
							<div data-pd-quick-fan class="font-mono text-lg font-bold text-zinc-700">0 Pa</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<?php /* Lite-embed del vídeo tutorial de la calculadora.
		   Espejo de page-knowledge-pressure-drop.php (líneas 187-249).
		   Hasta el clic no se carga ni el JS de YouTube ni las cookies ni
		   píxeles de seguimiento: el único impacto de red es la carga
		   diferida de la miniatura.
		   Al hacer clic, el manejador sustituye el <a> por un <iframe> con
		   autoplay=1, para que la reproducción empiece de inmediato.

		   Insertado deliberadamente justo debajo de la calculadora (no al
		   final de la página) para que el usuario vea la vista previa de
		   la herramienta nada más introducir valores. El orden de
           los bloques de la plantilla es ahora idéntico al de la página
		   EN: calculadora → vídeo → metodología → FAQ → notas.
		   Véase [[emifree-landing-yt-lite-embed]].

		   - <img loading="lazy"> carga la miniatura solo cuando la tarjeta
		     está cerca de la ventana visible.
		   - Se prefiere maxresdefault.jpg (1280x720); ante un error,
		     onerror recurre a hqdefault.jpg (480x360, siempre presente).
		   - El href del <a> apunta a la URL de YouTube, para que los
		     usuarios sin JS (y con clic derecho → nueva pestaña) puedan
		     abrir el vídeo igualmente. */ ?>
		<section class="mt-10" aria-labelledby="pd-video-es">
			<div class="bg-white border border-slate-200 rounded-2xl p-6">
				<div class="flex items-center gap-3 mb-4">
					<span class="inline-flex w-10 h-10 rounded-full bg-blue-100 text-blue-700 items-center justify-center" aria-hidden="true">
						<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"></path></svg>
					</span>
					<div>
						<h2 id="pd-video-es" class="text-lg font-bold text-zinc-900 leading-tight">Ver el vídeo tutorial</h2>
						<p class="text-sm text-slate-600">Recorrido opcional de 3 minutos por la calculadora y sus campos.</p>
					</div>
				</div>

				<div class="relative w-full overflow-hidden rounded-xl border border-slate-200 bg-slate-900" style="padding-top: 56.25%;">
					<a href="https://www.youtube.com/watch?v=NJvomqKi0ZI"
					   class="emifree-yt-lite absolute inset-0 block group focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 rounded-xl"
					   data-yt-id="NJvomqKi0ZI"
					   data-yt-title="Vídeo tutorial de la calculadora de pérdida de presión"
					   aria-label="Reproducir el vídeo tutorial de la calculadora de pérdida de presión (YouTube)">
						<img
							src="https://img.youtube.com/vi/NJvomqKi0ZI/maxresdefault.jpg"
							alt=""
							loading="lazy"
							decoding="async"
							class="absolute inset-0 w-full h-full object-cover transition-opacity group-hover:opacity-90"
							onerror="this.onerror=null;this.src='https://img.youtube.com/vi/NJvomqKi0ZI/hqdefault.jpg';">
						<span class="absolute inset-0 flex items-center justify-center pointer-events-none" aria-hidden="true">
							<span class="inline-flex w-16 h-16 rounded-full bg-red-600 group-hover:bg-red-700 text-white items-center justify-center shadow-lg ring-2 ring-white/20 transition-all group-hover:scale-110">
								<svg class="w-7 h-7 ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"></path></svg>
							</span>
						</span>
					</a>
				</div>
			</div>
		</section>

		<script>
		// Lite-embed con clic para reproducir. Hasta el clic no se cargan
		// ni el JS de YouTube ni las cookies ni los píxeles de
		// seguimiento: solo la miniatura diferida.
		// Al hacer clic, el manejador sustituye el <a> por un <iframe> con
		// autoplay=1, para que la reproducción empiece de inmediato.
		// Espejo del manejador EN; el selector (.emifree-yt-lite) actúa
		// por igual en la página EN y en la ES.
		document.querySelectorAll( '.emifree-yt-lite' ).forEach( function ( lite ) {
			lite.addEventListener( 'click', function ( e ) {
				// Las clics con modificadores (cmd/ctrl/shift/botón central)
				// abren la URL de YouTube en una pestaña nueva, como de
				// costumbre.
				if ( e.metaKey || e.ctrlKey || e.shiftKey || e.button === 1 ) {
					return;
				}
				e.preventDefault();
				const emifreeId    = this.getAttribute( 'data-yt-id' );
				const emifreeTitle = this.getAttribute( 'data-yt-title' ) || 'YouTube video player';
				const emifreeIframe = document.createElement( 'iframe' );
				emifreeIframe.src              = 'https://www.youtube.com/embed/' + encodeURIComponent( emifreeId ) + '?autoplay=1&rel=0';
				emifreeIframe.title            = emifreeTitle;
				emifreeIframe.className        = 'absolute inset-0 w-full h-full';
				emifreeIframe.frameBorder      = '0';
				emifreeIframe.allow            = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
				emifreeIframe.setAttribute( 'allowfullscreen', '' );
				emifreeIframe.setAttribute( 'referrerpolicy', 'strict-origin-when-cross-origin' );
				this.replaceWith( emifreeIframe );
			} );
		} );
		</script>

		<section class="mt-12 prose max-w-none text-zinc-700">
			<h2 class="text-2xl font-bold text-zinc-900" data-pd-i18n="methodology">Metodología</h2>
			<p data-pd-i18n="methodBody"><b>1. Propiedades del aire (condiciones normales, 20°C / nivel del mar):</b> ρ = 1,2 kg/m³, μ = 1,81×10⁻⁵ Pa·s. <br><br><b>2. Magnitudes de flujo por tramo:</b> D = diámetro del tramo (m), A = π·D²/4, V = Q/A, Re = ρ·V·D/μ. <br><br><b>3. Factor de fricción (Swamee–Jain, explícito):</b> f = 0,25 / [log₁₀(ε/3,7D + 5,74/Re⁰·⁹)]². ε según el material: acero galvanizado = 0,15 mm, aluminio = 0,0015 mm, acero negro = 0,045 mm. <br><br><b>4. Pérdida por fricción en tubos rectos (Darcy–Weisbach):</b> ΔP_f = f·(L/D)·½·ρ·V² por fila. <br><br><b>5. Pérdida individual por accesorios (factor K, valores medios de Idelchik / ASHRAE):</b> ΔP_m = K·½·ρ·V² por fila. Valores de K: codo de 90° = 0,18, codo de 45° = 0,20, derivación en T = 1,20, derivación en Y = 0,60, reducción = 0,10. <br><br><b>6. Transición de diámetro de la reducción:</b> Si una fila se marca como reducción, el diámetro efectivo del tramo se actualiza al diámetro de salida de la reducción a partir de esa fila. <br><br><b>7. Corrección por aplicación (K_app):</b> La pérdida total bruta se multiplica por 1,0 (climatización), 1,15 (niebla de aceite, tiene en cuenta el arrastre de la película líquida en la pared del tubo) o 1,25 (polvos, tiene en cuenta la aceleración de partículas y el impacto contra la pared). <br><br><b>8. Resultado final:</b> ΔP_total = (Σ ΔP_f + Σ ΔP_m) × K_app. Presión estática de ventilador recomendada = ΔP_total × 2 (margen de seguridad habitual del sector del 2×).</p>
			<h3 class="text-xl font-semibold text-zinc-900 mt-6" data-pd-i18n="limitations">Limitaciones</h3>
			<p data-pd-i18n="limitBody">Solo pérdida de presión de un único tramo, sin equilibrado entre varios ramales, sin selección de ventilador ni corrección por temperatura/altitud. Los factores K presuponen flujo turbulento (Re > 4000). Ajuste los valores de K por componente en la biblioteca si su instalación se aparta de los valores por defecto de ASHRAE.</p>
		</section>

		<?php /* Preguntas frecuentes, emparejadas con el FAQPage-JSON-LD del shim. */ ?>
		<section class="mt-12" aria-labelledby="pd-faq-es">
			<h2 id="pd-faq-es" class="text-2xl font-bold text-zinc-900 mb-6">Preguntas frecuentes</h2>
			<div class="space-y-4">
				<details class="group bg-white border border-slate-200 rounded-lg p-5" name="pd-faq-es-group">
					<summary class="flex items-start justify-between cursor-pointer list-none">
						<h3 class="text-lg font-semibold text-zinc-900 pr-4">¿Qué es la pérdida de presión del aire?</h3>
						<svg class="w-5 h-5 text-slate-400 flex-shrink-0 transition-transform group-open:rotate-180 mt-1" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
					</summary>
					<div class="mt-3 text-zinc-700 leading-relaxed">
						<p>La pérdida de presión del aire (también llamada caída de presión o pérdida de presión en el conducto) es la reducción de la presión estática cuando el aire fluye por un tramo de conducto, un accesorio, un filtro u otro componente. Se mide en pascales (Pa) &mdash; es la magnitud más importante al dimensionar un ventilador o un sistema de extracción para climatización, niebla de aceite o polvos. La pérdida de presión tiene dos causas: la <strong>fricción</strong> en las paredes del conducto recto y las <strong>pérdidas menores</strong> (accesorios) en codos, derivaciones, transiciones y filtros.</p>
					</div>
				</details>
				<details class="group bg-white border border-slate-200 rounded-lg p-5" name="pd-faq-es-group">
					<summary class="flex items-start justify-between cursor-pointer list-none">
						<h3 class="text-lg font-semibold text-zinc-900 pr-4">¿Cómo calculo la pérdida de presión del aire en un conducto?</h3>
						<svg class="w-5 h-5 text-slate-400 flex-shrink-0 transition-transform group-open:rotate-180 mt-1" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
					</summary>
					<div class="mt-3 text-zinc-700 leading-relaxed">
						<p>La pérdida de presión del aire es la suma de la pérdida por fricción en tubos rectos (Darcy&ndash;Weisbach, calculada con el factor de fricción de Swamee&ndash;Jain) y las pérdidas por factor K de cada accesorio del tramo (codo de 90&deg; K &asymp; 0,18, codo de 45&deg; K &asymp; 0,20, derivación en T K &asymp; 1,20, derivación en Y K &asymp; 0,60, reducción K &asymp; 0,10). Para la extracción de niebla de aceite multiplique la suma por 1,15, para la extracción de polvos por 1,25 y duplique el resultado como margen de seguridad del ventilador. Esta calculadora hace todo eso automáticamente &mdash; introduzca el caudal de aire, elija el material y la aplicación, añada los tramos de conducto y pulse Calcular.</p>
					</div>
				</details>
				<details class="group bg-white border border-slate-200 rounded-lg p-5" name="pd-faq-es-group">
					<summary class="flex items-start justify-between cursor-pointer list-none">
						<h3 class="text-lg font-semibold text-zinc-900 pr-4">¿Cuál es la diferencia entre pérdida de presión y caída de presión?</h3>
						<svg class="w-5 h-5 text-slate-400 flex-shrink-0 transition-transform group-open:rotate-180 mt-1" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
					</summary>
					<div class="mt-3 text-zinc-700 leading-relaxed">
						<p>No hay diferencia física &mdash; ambos términos describen la misma magnitud (la reducción de la presión estática en Pa). &bdquo;Pérdida de presión&ldquo; es la denominación habitual en español; &bdquo;caída de presión&ldquo; es la traducción literal de &bdquo;pressure drop&ldquo; del estándar ASHRAE en inglés. Los buscadores y la documentación de los fabricantes emplean ambos términos; esta calculadora los trata como equivalentes.</p>
					</div>
				</details>
				<details class="group bg-white border border-slate-200 rounded-lg p-5" name="pd-faq-es-group">
					<summary class="flex items-start justify-between cursor-pointer list-none">
						<h3 class="text-lg font-semibold text-zinc-900 pr-4">¿Cuál es la pérdida de presión normal en un conducto de climatización?</h3>
						<svg class="w-5 h-5 text-slate-400 flex-shrink-0 transition-transform group-open:rotate-180 mt-1" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
					</summary>
					<div class="mt-3 text-zinc-700 leading-relaxed">
						<p>Para un conducto de suministro galvanizado típico de climatización a 1.500 m&sup3;/h, cuenta con aproximadamente <strong>1 Pa por metro de conducto recto</strong> (200 mm de diámetro, f &asymp; 0,02), más 5-12 Pa por codo de 90&deg; y 30-70 Pa por derivación en T. ASHRAE recomienda una tasa de fricción de 0,8-1,2 Pa/m para ramales principales a baja presión. En la extracción industrial de niebla de aceite y polvos, la presión estática total suele situarse entre 800 y 2.500 Pa una vez añadidas las pérdidas de filtro y ciclón &mdash; esta calculadora solo entrega el valor del conducto; añada la pérdida del filtro por separado.</p>
					</div>
				</details>
				<details class="group bg-white border border-slate-200 rounded-lg p-5" name="pd-faq-es-group">
					<summary class="flex items-start justify-between cursor-pointer list-none">
						<h3 class="text-lg font-semibold text-zinc-900 pr-4">¿Qué factor K debo usar para un codo de 90&deg;?</h3>
						<svg class="w-5 h-5 text-slate-400 flex-shrink-0 transition-transform group-open:rotate-180 mt-1" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
					</summary>
					<div class="mt-3 text-zinc-700 leading-relaxed">
						<p>Depende de la geometría del codo. Valores habituales de ASHRAE / Idelchik: <strong>codo de 90&deg; troquelado (r/D = 1,5)</strong> &rarr; K = 0,18; <strong>codo de 90&deg; a chaflán sin aletas</strong> &rarr; K = 1,3; <strong>codo de 90&deg; a chaflán con aleta individual</strong> &rarr; K = 0,5; <strong>codo de 90&deg; de radio liso (r/D = 1,0)</strong> &rarr; K = 0,23. Esta calculadora usa el valor troquelado de r/D = 1,5, es decir 0,18 &mdash; ajuste el factor K en la metodología de arriba si su instalación utiliza otra geometría.</p>
					</div>
				</details>
				<details class="group bg-white border border-slate-200 rounded-lg p-5" name="pd-faq-es-group">
					<summary class="flex items-start justify-between cursor-pointer list-none">
						<h3 class="text-lg font-semibold text-zinc-900 pr-4">¿Cómo dimensiono un ventilador para mi conducto?</h3>
						<svg class="w-5 h-5 text-slate-400 flex-shrink-0 transition-transform group-open:rotate-180 mt-1" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
					</summary>
					<div class="mt-3 text-zinc-700 leading-relaxed">
						<p>Hacen falta dos magnitudes: caudal (m&sup3;/h) y presión estática (Pa). El caudal lo determina la aplicación &mdash; para niebla de aceite, 1.500-2.500 m&sup3;/h por CNC; para polvos, 2.000-5.000 m&sup3;/h por celda. La presión estática es la pérdida de presión del conducto calculada por esta herramienta, <strong>más la pérdida de filtro y ciclón</strong> (típicamente 500-1.500 Pa en un cartucho de filtro de niebla de aceite). La práctica habitual del sector añade un margen de seguridad de 2&times; &mdash; esta calculadora ya lo aplica, de modo que el resultado &bdquo;Ventilador (2&times; seguridad)&ldquo; representa la potencia mínima de su ventilador.</p>
					</div>
				</details>
			</div>
		</section>

		<?php /* Notas importantes, exención de responsabilidad; el usuario debe contrastarlas con especialistas. */ ?>
		<aside class="mt-10 p-6 bg-amber-50 border border-amber-300 rounded-lg" aria-labelledby="pd-important-notes-es">
			<h2 id="pd-important-notes-es" class="text-2xl font-bold text-zinc-900 mb-3">Notas importantes</h2>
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
