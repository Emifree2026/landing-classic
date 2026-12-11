<?php
/**
 * Body content for "Pérdida de presión frente a caída de presión"
 * (Spanish).
 *
 * Spanish twin of data/posts/air-pressure-loss-vs-pressure-drop.php.
 * Same HTML shape + Tailwind class set as the English sibling,
 * including the 3-column terminology table. Loaded by the Spanish blog
 * shim (page-blog-post-es.php) via emifree_get_post_body_html_es().
 *
 * @see https://emifree.com/es/blog/air-pressure-loss-vs-pressure-drop/
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'body_html' => <<<HTML
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Respuesta breve: <strong>la pérdida de presión del aire</strong> y <strong>la caída de presión del aire</strong> describen la misma magnitud física &mdash; una reducción de la presión estática, expresada en pascales (Pa) o en pulgadas de columna de agua (in.wg). Si usted contrasta un catálogo alemán VDI 3802 con un manual de ASHRAE Fundamentals y queda confundido, la causa es casi siempre la terminología, no la física.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">¿De dónde proceden los dos términos?</h2>
<div class="bg-slate-50 border border-slate-200 rounded-lg p-6 mb-6">
	<table class="w-full text-left text-base text-zinc-800">
		<thead>
			<tr class="border-b border-slate-300">
				<th class="py-2 pr-4 font-semibold">Término</th>
				<th class="py-2 pr-4 font-semibold">Tradición</th>
				<th class="py-2 font-semibold">Dónde lo encuentra</th>
			</tr>
		</thead>
		<tbody>
			<tr class="border-b border-slate-200"><td class="py-2 pr-4">Pressure drop (caída de presión)</td><td class="py-2 pr-4">Inglés / ASHRAE</td><td class="py-2">ASHRAE Fundamentals, catálogos de proveedores de EE. UU., curvas de ventiladores OEM</td></tr>
			<tr><td class="py-2 pr-4">Pressure loss (pérdida de presión)</td><td class="py-2 pr-4">Inglés (instaladores / sector industrial europeo)</td><td class="py-2">Documentación de instaladores de climatización, especificaciones de proveedores de conductos, catálogos del sector industrial europeo</td></tr>
		</tbody>
	</table>
</div>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Ambos términos se refieren a lo mismo: <em>&Delta;P</em> &mdash; la diferencia de presión entre dos puntos de un tramo de conducto. El símbolo, las unidades y la ecuación subyacente (Darcy&ndash;Weisbach + factor K) son idénticos.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">¿Y la «pérdida de presión estática»?</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	<em>La pérdida de presión estática</em> es la misma magnitud otra vez, con una palabra que la aclara. En un conducto con flujo, la presión total es la suma de la presión estática (el potencial para empujar el aire) y la presión de velocidad (½&middot;&rho;&middot;V&sup2;, la energía cinética del aire en movimiento). La caída de presión es la pérdida de presión <em>estática</em>, porque la velocidad se mantiene aproximadamente constante a lo largo de un tramo de conducto uniforme &mdash; por eso el término más preciso es «pérdida de presión estática», pero «caída de presión» y «pérdida de presión» se usan indistintamente en casi todos los catálogos que va a leer.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">¿Le importa a la calculadora qué término utilice?</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	No. La <a href="/es/conocimiento/calculadora-perdida-presion/" class="text-blue-700 hover:text-blue-800 underline">calculadora de pérdida de presión</a> gratuita utiliza el mismo modelo Darcy&ndash;Weisbach + factor K tanto si usted llama pérdida de presión al resultado, como caída de presión o como pérdida de presión estática. Lo que sí le importa: el caudal (m&sup3;/h), el diámetro del conducto (mm), la longitud recta (m), los tipos de accesorio, el material (galvanizado, aluminio, acero negro) y la aplicación (climatización, niebla de aceite, polvos). Introduzca esos datos y el resultado es su pérdida de presión estática en Pa.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Sinónimos habituales que va a encontrar</h2>
<ul class="list-disc pl-6 space-y-2 text-lg text-zinc-700 leading-relaxed mb-6">
	<li><strong>Pressure drop</strong> (caída de presión; ASHRAE, inglés de EE. UU.)</li>
	<li><strong>Pressure loss</strong> (pérdida de presión; instaladores / inglés europeo)</li>
	<li><strong>Static pressure loss</strong> (pérdida de presión estática; forma precisa)</li>
	<li><strong>&Delta;P</strong> (abreviatura de ingeniería)</li>
	<li><strong>Total pressure loss</strong> (pérdida de presión total; tramo de conducto completo, accesorios incluidos)</li>
	<li><strong>Friction loss</strong> (pérdida por fricción; solo el componente por fricción, sin accesorios)</li>
</ul>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	¿Quiere ver el cálculo completo? Lea el artículo principal <a href="/es/blog/what-is-air-pressure-loss/" class="text-blue-700 hover:text-blue-800 underline">¿Qué es la pérdida de presión?</a> para el desglose de la fórmula, o el ejemplo resuelto <a href="/es/blog/how-to-calculate-air-pressure-loss/" class="text-blue-700 hover:text-blue-800 underline">Cómo calcular la pérdida de presión</a> para un recorrido numérico paso a paso.
</p>
HTML
);
