<?php
/**
 * Body content for "Cómo calcular la pérdida de presión en un conducto"
 * (Spanish).
 *
 * Spanish twin of data/posts/how-to-calculate-air-pressure-loss.php.
 * Same HTML shape + Tailwind class set as the English sibling, so the
 * three language versions render with the same typography. Loaded by the
 * Spanish blog shim (page-blog-post-es.php) via
 * emifree_get_post_body_html_es().
 *
 * @see https://emifree.com/es/blog/how-to-calculate-air-pressure-loss/
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'body_html' => <<<HTML
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	La pérdida de presión del aire, también llamada caída de presión, es la reducción de la presión estática que se produce cuando el aire circula por conductos, accesorios, filtros y otras restricciones. Afecta al caudal de aire, al dimensionamiento del ventilador y al rendimiento del sistema, y por eso muchos ingenieros usan una <a href="/es/conocimiento/calculadora-perdida-presion/" class="text-blue-700 hover:text-blue-800 underline">calculadora de pérdida de presión</a> para estimarla rápidamente.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">¿Qué es la pérdida de presión del aire?</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	La pérdida de presión del aire representa la energía que se pierde al mover el aire cuando este vence la resistencia dentro de un sistema. A medida que el aire fluye por una red de conductos, el rozamiento contra las paredes del conducto y la turbulencia generada por los cambios de dirección o de velocidad consumen presión estática.
</p>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Las causas habituales de la pérdida de presión del aire son:
</p>
<div class="bg-slate-50 border border-slate-200 rounded-lg p-6 mb-6">
	<ul class="space-y-2 text-base text-zinc-800">
		<li><strong>Fricción superficial:</strong> materiales de conducto lisos o rugosos (p. ej., acero galvanizado frente a conducto flexible).</li>
		<li><strong>Geometría del conducto:</strong> los diámetros más estrechos aumentan la velocidad del aire y la fricción de forma exponencial.</li>
		<li><strong>Accesorios y cambios de dirección:</strong> los codos, las derivaciones en T, las reducciones y los ramales crean pérdidas locales por turbulencia (factores <em>K</em>).</li>
		<li><strong>Componentes del sistema:</strong> los filtros, las compuertas de regulación y las campanas de aspiración introducen caídas de presión importantes.</li>
	</ul>
</div>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Cómo calcular la pérdida de presión del aire</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Para calcular la caída de presión con precisión a lo largo de un sistema, los ingenieros utilizan la <strong>ecuación de Darcy&ndash;Weisbach</strong> combinada con los parámetros de fricción equivalentes (factores <em>K</em>) de los accesorios:
</p>
<div class="bg-slate-50 border border-slate-200 rounded-lg p-6 mb-6 font-mono text-base text-zinc-800">
	<p class="mb-2"><strong>Fricción (por tramo recto):</strong></p>
	<p class="mb-4">&Delta;P<sub>f</sub> = f &middot; (L / D) &middot; (½ &rho; V&sup2;)</p>
</div>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">Donde:</p>
<div class="bg-slate-50 border border-slate-200 rounded-lg p-6 mb-6">
	<ul class="space-y-2 text-base text-zinc-800">
		<li><em>f</em> = factor de fricción (calculado con la ecuación de Swamee&ndash;Jain)</li>
		<li><em>L</em> = longitud del conducto (m)</li>
		<li><em>D</em> = diámetro del conducto (m)</li>
		<li><em>&rho;</em> = densidad del aire (kg/m&sup3;)</li>
		<li><em>V</em> = velocidad del aire (m/s)</li>
	</ul>
</div>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">Para los accesorios, la pérdida menor se calcula con:</p>
<div class="bg-slate-50 border border-slate-200 rounded-lg p-6 mb-6 font-mono text-base text-zinc-800">
	<p class="mb-2"><strong>Pérdida menor (por accesorio):</strong></p>
	<p>&Delta;P<sub>m</sub> = K &middot; (½ &rho; V&sup2;)</p>
</div>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Ejemplo resuelto: cálculo con la calculadora de pérdida de presión gratuita</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	En lugar de calcular manualmente fórmulas complejas de mecánica de fluidos, usted puede calcular la caída de presión exacta de su tramo de conducto con nuestra <a href="/es/conocimiento/calculadora-perdida-presion/" class="text-blue-700 hover:text-blue-800 underline">calculadora de pérdida de presión</a> gratuita. Siga estos pasos sencillos para calcular los requisitos de su sistema:
</p>
<div class="bg-slate-50 border border-slate-200 rounded-lg p-6 mb-6">
	<ol class="space-y-3 list-decimal pl-6 text-base text-zinc-800">
		<li><strong>Introduzca el caudal de aire:</strong> indique el volumen de caudal de aire objetivo en m&sup3;/h (p. ej., 1,700&nbsp;m&sup3;/h).</li>
		<li><strong>Seleccione el material del conducto:</strong> elija entre acero galvanizado, aluminio o acero negro para fijar el factor de rugosidad superficial.</li>
		<li><strong>Seleccione la aplicación:</strong> elija niebla de aceite, polvos o climatización. La calculadora aplica automáticamente el factor de corrección de la aplicación correspondiente (<em>K</em><sub>app</sub>) para tener en cuenta el arrastre contra la pared de las partículas pesadas o de los aerosoles.</li>
		<li><strong>Construya los tramos y componentes del conducto:</strong>
			<ul class="list-disc pl-6 mt-2 space-y-1">
				<li>Añada tramos con distintos rangos de diámetro.</li>
				<li>Añada componentes habituales de conducto, incluidos tramos rectos (longitudes personalizadas), codos de 90&deg; o 45&deg;, derivaciones en T, derivaciones en Y o reducciones.</li>
				<li><em>Nota sobre las reducciones:</em> si inserta una reducción dentro de un tramo, todos los componentes que añada después a ese tramo tomarán por defecto el diámetro de salida de la última reducción añadida.</li>
			</ul>
		</li>
		<li><strong>Calcule los resultados:</strong> pulse <strong>Calcular</strong> para obtener su pérdida por fricción total y su caída de presión total en pascales (Pa).</li>
	</ol>
</div>

<h3 class="text-xl font-bold text-zinc-900 mt-8 mb-4">Resultado y recomendación de selección del ventilador</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Según los datos que introduzca, la calculadora muestra la caída de presión estática calculada (p. ej., 453.9&nbsp;Pa para un tramo de niebla de aceite) y recomienda automáticamente un ventilador adecuado. Teniendo en cuenta los márgenes de seguridad y la resistencia habitual de los filtros (500&ndash;1,500&nbsp;Pa), la herramienta le orienta hacia una potencia nominal de ventilador adecuada&mdash;como <strong>1,500&nbsp;Pa de presión estática a 1,700&nbsp;m&sup3;/h</strong> para la extracción de una sola celda CNC.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Preguntas frecuentes</h2>
<div class="space-y-6 mb-6">
	<div>
		<p class="text-lg font-semibold text-zinc-900 mb-2">¿Cuál es la diferencia entre la pérdida de presión estática y la pérdida de presión total?</p>
		<p class="text-lg text-zinc-700 leading-relaxed">La pérdida de presión estática mide la caída de la fuerza ejercida contra las paredes del conducto (vencer la resistencia), mientras que la pérdida de presión total tiene en cuenta tanto la pérdida de presión estática como las variaciones de la presión dinámica (de velocidad) dentro del sistema.</p>
	</div>
	<div>
		<p class="text-lg font-semibold text-zinc-900 mb-2">¿Qué accesorios de conducto provocan la mayor pérdida de presión?</p>
		<p class="text-lg text-zinc-700 leading-relaxed">Las derivaciones en T, los codos de 90&deg; troquelados y las reducciones escalonadas rápidas generan la mayor turbulencia dinámica y llevan los factores <em>K</em> más altos.</p>
	</div>
	<div>
		<p class="text-lg font-semibold text-zinc-900 mb-2">¿Cuándo debo aplicar un factor de corrección por aplicación (<em>K</em><sub>app</sub>)?</p>
		<p class="text-lg text-zinc-700 leading-relaxed">Los factores de aplicación deben aplicarse siempre que los flujos de aire transporten partículas, polvo pesado o aerosoles en fase líquida (como niebla de aceite, vapor o humos pegajosos) que aumenten el rozamiento con la pared por encima de los valores del aire limpio.</p>
	</div>
</div>

<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	¿Quiere introducir sus propios datos? Utilice nuestra <a href="/es/conocimiento/calculadora-perdida-presion/" class="text-blue-700 hover:text-blue-800 underline">calculadora de pérdida de presión</a> gratuita para hacer sus cálculos al instante, o lea nuestra <a href="/es/blog/what-is-air-pressure-loss/" class="text-blue-700 hover:text-blue-800 underline">guía principal sobre la teoría de la pérdida de presión</a>.
</p>
HTML
);
