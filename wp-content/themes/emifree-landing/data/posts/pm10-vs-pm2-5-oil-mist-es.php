<?php
/**
 * Body content for "PM10 vs. PM2,5 en el mecanizado industrial de metal".
 *
 * Spanish twin of data/posts/pm10-vs-pm2-5-oil-mist.php. The slug is
 * shared with the English and German versions by convention (the
 * EN/DE/ES routes differ only by the /en/, /de/ and /es/ prefixes),
 * the body and the metadata are separate files.
 *
 * Internal links: both product lines, the Technology section, the HEPA
 * guide, and the two sibling articles on pressure loss and on the
 * strategic value of filtration.
 *
 * @see https://emifree.com/es/blog/pm10-vs-pm2-5-oil-mist/
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'body_html' => <<<HTML
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	<strong>Respuesta breve:</strong> PM10 y PM2,5 son dos fracciones de tamaño distintas de la misma niebla transportada por el aire, y se comportan de forma completamente diferente. PM10 es la fracción gruesa, inhalable, que se deposita en la garganta y las vías respiratorias superiores. PM2,5 es la fracción fina, respirable, que llega a los alvéolos y puede pasar a la sangre. Ninguna de las dos la retienen bien los mismos medios filtrantes, y una niebla que en la cortina de niebla parece homogénea puede contener ambas. Para la salud del operario lo que más pesa es la fracción PM2,5, y es precisamente la que decide si la respuesta correcta es una etapa mecánica, electrostática o HEPA.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">¿Qué diferencia a PM10 de PM2,5?</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Las dos denominaciones describen el diámetro aerodinámico de las partículas, no su masa. Un metro cúbico de niebla de taller puede transportar la misma masa total, tanto si esa masa se encuentra en gotas gruesas como en aerosol fino, pero el efecto sobre la salud es completamente distinto. Por eso, medir solo la concentración total de masa de niebla ofrece una imagen incompleta: usted sabe cuánto hay en el aire, pero no dónde se deposita tras la inhalación.
</p>
<div class="bg-slate-50 border border-slate-200 rounded-lg p-6 mb-6">
	<table class="w-full text-left text-base text-zinc-800">
		<thead>
			<tr class="border-b border-slate-300">
				<th class="py-2 pr-4 font-semibold">Propiedad</th>
				<th class="py-2 pr-4 font-semibold">PM10</th>
				<th class="py-2 font-semibold">PM2,5</th>
			</tr>
		</thead>
		<tbody>
			<tr class="border-b border-slate-200">
				<td class="py-2 pr-4">Definición</td>
				<td class="py-2 pr-4">Fracción inhalable &le; 10 &micro;m</td>
				<td class="py-2">Fracción respirable &le; 2,5 &micro;m</td>
			</tr>
			<tr class="border-b border-slate-200">
				<td class="py-2 pr-4">Lugar de deposición</td>
				<td class="py-2 pr-4">Nariz, garganta, árbol bronquial</td>
				<td class="py-2">Alvéolos y, a continuación, torrente sanguíneo</td>
			</tr>
			<tr class="border-b border-slate-200">
				<td class="py-2 pr-4">Porcentaje indicativo en la niebla de mecanizado</td>
				<td class="py-2 pr-4">10&ndash;70 %</td>
				<td class="py-2">40&ndash;100 %</td>
			</tr>
			<tr class="border-b border-slate-200">
				<td class="py-2 pr-4">Principal efecto sobre la salud</td>
				<td class="py-2 pr-4">Irritación, bronquitis crónica, asma profesional</td>
				<td class="py-2">Daño sistémico cardiovascular y pulmonar</td>
			</tr>
			<tr>
				<td class="py-2 pr-4">Más difícil de separar</td>
				<td class="py-2 pr-4">No, la impactación inercial basta</td>
				<td class="py-2">Sí, el rango MPPS de 0,3 &micro;m</td>
			</tr>
		</tbody>
	</table>
</div>

<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Una aclaración terminológica es importante para cualquiera que redacte un informe de medición: <strong>el polvo respirable y el PM2,5 son similares, pero no son lo mismo</strong>. El polvo respirable se define en la higiene del trabajo mediante una convención de toma de muestras que sigue la trayectoria de las vías respiratorias humanas, mientras que el PM2,5 es una métrica de masa del aire ambiente definida por un corte en el diámetro aerodinámico. Ambos se solapan en gran medida, pero una lectura de polvo respirable y una lectura de PM2,5 no son intercambiables en un documento de cumplimiento. Cuando este artículo habla de PM2,5 se refiere a la fracción fina que llega a los alvéolos.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Cómo generan los procesos de mecanizado el PM10 y el PM2,5</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	En las operaciones de mecanizado de metal como el fresado, el torneado, el rectificado y el acabado de superficies, los fluidos de corte (emulsiones acuosas o aceites puros) se atomizan bajo una elevada energía cinética y un fuerte rozamiento térmico. Las dos fracciones se producen mediante dos mecanismos distintos, y una planta que trabaja con ambos los verá de forma simultánea.
</p>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">PM10: niebla inhalable por salpicadura y pulverización</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Los sistemas estándar de refrigeración por pulverización o por inundación lanzan líquido sobre las herramientas en rotación. Esa rotación y salpicadura proyecta el líquido hacia fuera y lo fragmenta en pequeñas gotas. Aunque estas gotas son lo bastante pequeñas para alcanzar la garganta y las vías respiratorias superiores, por lo general se mantienen más grandes que el polvo que penetra hasta lo profundo del pulmón. Según la configuración, esta peligrosa niebla inhalable puede representar entre el 10 % y el 70 % de toda la cortina de niebla.
</p>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">PM2,5: aerosol fino respirable procedente del aceite vaporizado</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Los sistemas que utilizan muy poco aceite (lubricación de cantidad mínima, MQL) o que trabajan a velocidades extremadamente altas generan un rozamiento y un calor intensos. En lugar de solo salpicar, el aceite hierve y se convierte en vapor. Cuando ese vapor se enfría en el aire, condensa alrededor de microscópicas virutas metálicas y forma partículas ultrafinas recubiertas de aceite. Estas partículas son lo bastante pequeñas para penetrar hasta lo profundo del pulmón, hasta los alvéolos, y suelen representar entre el 40 % y el 100 % de la niebla total presente en el aire. De esta fracción trata el resto del artículo, porque es también la que un medio filtrante convencional controla peor.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Riesgos para la salud de la niebla de fluidos de corte: dónde se depositan el PM10 y el PM2,5</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	La profundidad de penetración de los aerosoles depende estrictamente del diámetro de las partículas. Ese único hecho explica por qué una planta no debe tratar la «niebla de aceite» como una exposición única.
</p>
<ul class="list-disc pl-6 space-y-2 text-lg text-zinc-700 leading-relaxed mb-6">
	<li><strong>Riesgos de inhalación del PM10.</strong> Las partículas torácicas de PM10 se depositan en las vías respiratorias superiores y en los bronquios, y provocan irritación aguda de las vías respiratorias, bronquitis crónica, asma profesional, alveolitis alérgica extrínseca y dermatitis de contacto.</li>
	<li><strong>Riesgos del PM2,5 en el pulmón profundo (respirabilidad).</strong> Las partículas finas de PM2,5 y submicrométricas eluden los cilios bronquiales y llegan a las regiones alveolares profundas del pulmón, donde se realiza el intercambio gaseoso. Estas partículas pueden atravesar la membrana alveolocapilar y pasar al torrente sanguíneo, lo que contribuye a las enfermedades cardiovasculares sistémicas, al daño del tejido pulmonar y a un mayor riesgo de salud a largo plazo.</li>
</ul>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Valores límite de PM2,5 en el mecanizado CNC: TRGS 900, NIOSH y ACGIH</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Las autoridades de salud y seguridad establecen límites legales estrictos sobre cuánta niebla y polvo pueden respirar los trabajadores. Los dos marcos normativos que siguen no son equivalentes, y la diferencia es relevante en cuanto usted redacta una evaluación de riesgos.
</p>
<ul class="list-disc pl-6 space-y-2 text-lg text-zinc-700 leading-relaxed mb-6">
	<li><strong>Directrices estadounidenses.</strong> Las dos cifras importantes están muy separadas. El valor límite de exposición recomendado por el NIOSH para los fluidos de corte en el mecanizado de metal es de <strong>0,5 miligramos por metro cúbico</strong> como media ponderada en el tiempo de ocho horas, y sus evaluaciones de riesgos para talleres mecánicos han documentado repetidamente efectos muy por debajo de las lecturas de masa que todavía parecen tranquilizadoras. El valor límite permisible de la OSHA para la niebla de aceite es de <strong>5 miligramos por metro cúbico</strong>, y el valor límite umbral de la ACGIH para la niebla de aceite mineral se sitúa en el mismo orden de magnitud. La distancia entre un valor objetivo de 0,5 mg/m&sup3; y un techo legal de 5 mg/m&sup3; es exactamente el rango en el que vive la exposición real en un taller de mecanizado.</li>
	<li><strong>Normas alemanas (TRGS 900).</strong> Fijan <strong>10 miligramos por metro cúbico</strong> para el polvo general del puesto de trabajo en la fracción inhalable (polvo A) y <strong>0,1 miligramos por metro cúbico</strong> para la fracción respirable (polvo E). El valor de 10 mg/m&sup3; es un techo para una categoría de polvo amplia, no un valor objetivo, y para una niebla de aceite que sea predominantemente respirable se aplica el valor límite de la fracción E.</li>
</ul>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">Lo que muestran las mediciones reales en la planta</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Las mediciones reales muestran que los talleres de mecanizado rara vez alcanzan estos objetivos:
</p>
<ul class="list-disc pl-6 space-y-2 text-lg text-zinc-700 leading-relaxed mb-6">
	<li><strong>La mayoría de las plantas no cumplen los estándares.</strong> Más del <strong>60 % de los centros de mecanizado supera los límites legales</strong> y a menudo opera entre <strong>2 y 8 veces por encima</strong> de los umbrales seguros.</li>
	<li><strong>Daño pulmonar medible.</strong> Respirar niebla fina, incluso en niveles relativamente bajos de alrededor de <strong>0,20 miligramos por metro cúbico</strong>, provoca reducciones medibles de la capacidad pulmonar y del rendimiento respiratorio de los trabajadores durante un único turno.</li>
</ul>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Eficacia MPPS de los filtros de niebla de aceite: por qué el tamaño intermedio es el más difícil de filtrar</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Limpiar la niebla de aceite microscópica del aire de fábrica no es simplemente cuestión de utilizar una malla más fina. Los filtros retienen las partículas mediante distintos efectos físicos que dependen del tamaño de estas, lo que crea un punto ciego justo en la zona intermedia del rango. La siguiente tabla es el gráfico más útil que conviene tener a mano junto a una oferta de filtro.
</p>
<div class="bg-slate-50 border border-slate-200 rounded-lg p-6 mb-6">
	<table class="w-full text-left text-base text-zinc-800">
		<thead>
			<tr class="border-b border-slate-300">
				<th class="py-2 pr-4 font-semibold">Tamaño de partícula</th>
				<th class="py-2 pr-4 font-semibold">Mecanismo de separación</th>
				<th class="py-2 font-semibold">Eficacia habitual</th>
			</tr>
		</thead>
		<tbody>
			<tr class="border-b border-slate-200">
				<td class="py-2 pr-4">Más de 1 &micro;m</td>
				<td class="py-2 pr-4">Impactación inercial: la masa y el momento empujan la gota directamente contra las fibras</td>
				<td class="py-2">Más del 99 % con medios estándar</td>
			</tr>
			<tr class="border-b border-slate-200">
				<td class="py-2 pr-4">Alrededor de 0,3 &micro;m (MPPS)</td>
				<td class="py-2 pr-4">Ni inercia ni movimiento browniano, por lo que se escapa de ambos mecanismos</td>
				<td class="py-2">El punto más débil de cualquier filtro</td>
			</tr>
			<tr>
				<td class="py-2 pr-4">Menos de 0,1 &micro;m</td>
				<td class="py-2 pr-4">Movimiento browniano: las colisiones moleculares aleatorias las impulsan contra las fibras</td>
				<td class="py-2">Alta, y más fácil de alcanzar de lo que espera la mayoría</td>
			</tr>
		</tbody>
	</table>
</div>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Las partículas del rango aproximado de <strong>0,1 a 0,3 &micro;m</strong> son las más difíciles de filtrar. El peor caso exacto depende del medio filtrante: 0,3 &micro;m es el valor que más se cita para los medios fibrosos, y los medios electretos y de membrana lo desplazan hacia valores menores. Son demasiado pequeñas y ligeras para chocar de frente contra las fibras, pero demasiado pesadas para moverse de forma completamente aleatoria. Como se escapan de ambas trampas, esta zona intermedia se conoce como &ldquo;Most Penetrating Particle Size&rdquo; (MPPS / tamaño de partícula con la mayor penetración). Por desgracia, es también exactamente donde se sitúa una parte importante del aerosol de mecanizado respirable.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Filtración de niebla de aceite para PM2,5 fino: cómo capturan ambas fracciones los sistemas modernos</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Detener las partículas de tamaño intermedio sin saturar los filtros ni desperdiciar cantidades masivas de electricidad exige algo más que un solo mecanismo. Los sistemas modernos los combinan en etapas, y las diferencias entre las tecnologías pesan mucho en cuanto usted ha medido su fracción PM2,5 en lugar de estimarla.
</p>
<ul class="list-disc pl-6 space-y-2 text-lg text-zinc-700 leading-relaxed mb-6">
	<li><strong>Filtros multicapa con drenaje de aceite.</strong> Utilizan densidades de fibra distintas para retener tanto las gotas grandes como las pequeñas, dejando que el líquido captado escurra. Este es el principio de funcionamiento de nuestros <a href="/es/productos/filtracion-mecanica/" class="text-blue-700 hover:text-blue-800 underline">ECO AIR Cleaner</a>, donde las boquillas de autolimpieza mantienen el medio en una eficacia estable en lugar de cegarse a medida que se acumula el aceite. La eficacia justo en el rango MPPS sigue dependiendo del grado del medio, así que pida esa cifra y no el porcentaje destacado.</li>
	<li><strong>Precipitadores electrostáticos (ESP).</strong> Utilizan una carga eléctrica para extraer las gotas de aceite del flujo de aire hacia placas de recogida, sin pérdida de presión a través del separador. Este es el principio de la gama <a href="/es/productos/filtracion-electrostatica/" class="text-blue-700 hover:text-blue-800 underline">EARIA</a>, y el motivo por el que el aerosol muy fino es separable de forma económicamente viable en un funcionamiento continuo.</li>
	<li><strong>Medios HEPA (H13/H14).</strong> Constituyen la etapa final de pulido, capaz de separar más del 99,95 % de las partículas microscópicas restantes. Son la respuesta correcta para la fracción fina, y resultan caros de operar a caudales altos; nuestra <a href="/es/conocimiento/filtros-hepa-cnc-talleres-industriales/" class="text-blue-700 hover:text-blue-800 underline">guía de filtros HEPA en talleres de CNC</a> explica dónde compensa y dónde no.</li>
</ul>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Una lista de comprobación práctica para su planta</h2>
<ol class="list-decimal pl-6 space-y-3 text-lg text-zinc-700 leading-relaxed mb-6">
	<li>Mida la <strong>fracción PM2,5 respirable</strong>, no solo la masa total de niebla: ambas pueden diferir en un factor de cinco con la misma lectura de masa</li>
	<li>Tome las muestras en la <strong>zona de respiración del operario</strong>, cerca de la fuente, y no en el pasillo</li>
	<li>Compruebe si la operación genera también <strong>vapor</strong> (altas revoluciones, MQL) además de salpicadura, ya que de ello depende si necesita una etapa electrostática</li>
	<li>Pida a su proveedor de filtros la <strong>cifra de eficacia en el rango MPPS</strong>, no solo el titular de «99,9 % a 0,3 &micro;m», y aclare a qué norma de ensayo se refiere</li>
	<li>Verifique que el sistema sea <strong>autolimpiable</strong>, para que la eficacia no disminuya entre las revisiones de mantenimiento</li>
	<li>Vuelva a medir después de cualquier cambio en el proceso, el refrigerante o la geometría de la aspiración</li>
</ol>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Conclusión</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	<strong>¿Ha auditado recientemente su planta los niveles de exposición a aerosoles respirables (PM2,5)?</strong> Una niebla compuesta predominantemente de PM10 puede separarse con casi cualquier medio y aun así mantener una carga gruesa e inhalable en la zona de respiración. Una niebla compuesta predominantemente de PM2,5 exige un concepto de filtración diseñado para el tamaño de partícula de mayor penetración. La medición decide cuál de los dos casos tiene delante, y es la parte más barata de todo el proyecto.
</p>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	¿Quiere el contexto de ingeniería? Las páginas del <a href="/es/productos/filtracion-mecanica/" class="text-blue-700 hover:text-blue-800 underline">separador mecánico de niebla de aceite</a> y del <a href="/es/productos/filtracion-electrostatica/" class="text-blue-700 hover:text-blue-800 underline">separador electrostático</a> explican cómo separa cada tecnología la fracción que usted respira, y la <a href="/es/#technology" class="text-blue-700 hover:text-blue-800 underline">sección de tecnología</a> las compara una al lado de la otra. Para la física que conduce el aire hasta la máquina, lea <a href="/es/blog/what-is-air-pressure-loss/" class="text-blue-700 hover:text-blue-800 underline">qué es la pérdida de presión del aire y por qué determina el rendimiento de la aspiración</a>, y para el argumento comercial, <a href="/es/blog/the-strategic-edge-of-clean-air/" class="text-blue-700 hover:text-blue-800 underline">por qué la filtración es una inversión estratégica y no un accesorio</a>.
</p>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	<a href="/es/blog/" class="text-blue-700 hover:text-blue-800 underline">&larr; Volver a todos los artículos</a>
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Preguntas frecuentes</h2>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">¿Cuál es la diferencia entre PM10 y PM2,5 en el mecanizado?</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	PM10 es la fracción inhalable de la niebla transportada por el aire, hasta 10 micrómetros, y se deposita en la garganta y los bronquios. PM2,5 es la fracción fina respirable, hasta 2,5 micrómetros, que llega a los alvéolos y puede pasar al torrente sanguíneo. El mecanizado genera ambas a la vez: PM10 por el fluido de corte projetado por las herramientas en rotación, PM2,5 por el aceite que se vaporiza bajo rozamiento y se recondensa alrededor de microscópicas virutas metálicas.
</p>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">¿Qué tamaño de partícula cuesta más separar a un filtro de niebla de aceite?</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Alrededor de 0,3 micrómetros, el tamaño de partícula de mayor penetración (MPPS). Las partículas de ese tamaño son demasiado pequeñas y ligeras para chocar de frente contra las fibras del filtro y demasiado pesadas para ser impulsadas contra ellas por el movimiento browniano, por lo que se escapan de ambos mecanismos de separación. El peor caso exacto depende del medio y suele situarse entre 0,1 y 0,3 micrómetros.
</p>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">¿Cuál es el valor límite de PM2,5 en el mecanizado CNC?</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	La TRGS 900 fija 0,1 mg/m&sup3; para la fracción respirable (polvo E) y 10 mg/m&sup3; para el polvo general del puesto de trabajo. El NIOSH recomienda 0,5 mg/m&sup3; como media ponderada en el tiempo de ocho horas para los fluidos de corte, y el valor límite permisible de la OSHA para la niebla de aceite es de 5 mg/m&sup3;. Para una niebla respirable, el valor que rige es el de la fracción E.
</p>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">¿Qué es mejor para la niebla de aceite fina: el filtro electrostático o el HEPA?</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Ambos resuelven el mismo problema con medios opuestos. Un filtro electrostático carga las gotas de aceite y las atrae hacia las placas de recogida con casi ninguna pérdida de presión a través del separador, mientras que los medios HEPA separan mecánicamente las partículas finas con una pérdida de presión elevada. En la práctica, una etapa electrostática o mecánica de grado fino soporta la mayor parte de la carga, y el HEPA actúa como etapa opcional de pulido.
</p>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">¿Qué riesgos para la salud causa la niebla de fluidos de corte?</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	El PM10 se deposita en las vías respiratorias superiores y se asocia con irritaciones, bronquitis crónica, asma profesional, alveolitis alérgica extrínseca y dermatitis de contacto. El PM2,5 llega a los alvéolos, puede atravesar la membrana alveolocapilar y contribuir al daño cardiovascular y pulmonar. Se han registrado reducciones medibles de la capacidad pulmonar dentro de un solo turno con concentraciones de alrededor de 0,2 mg/m&sup3;.
</p>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">¿Cómo mido los aerosoles respirables en un taller de mecanizado?</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Mida la fracción respirable en lugar de la masa total de niebla, porque ambas pueden diferir en un factor de cinco con la misma lectura de masa, y tome las muestras en la zona de respiración del operario cerca de la fuente, no en el pasillo. Vuelva a medir después de cualquier cambio en el proceso, el refrigerante o la geometría de la aspiración.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Fuentes</h2>
<ul class="list-disc pl-6 space-y-2 text-lg text-zinc-700 leading-relaxed mb-6">
	<li>Boylstein, RJ, Cox-Ganser, JM y Cummings, KJ (2008) <em>Health Hazard Evaluation Report: HETA 2007-0263-3069: Report on Respiratory and Dermal Conditions among Machine Shop Workers</em>, Pittsburg, Kansas: National Institute for Occupational Safety and Health (NIOSH).</li>
	<li>Cook, CK y Mattorano, D. (1996) <em>Health Hazard Evaluation Report: HETA 96-0020-2610: Martin Sprocket and Gear, Inc.</em>, Fort Worth, Texas: National Institute for Occupational Safety and Health (NIOSH).</li>
	<li>Federal Institute for Occupational Safety and Health (BAuA) (2026) <em>TRGS 900: Technical Rules for Hazardous Substances &ndash; Workplace Exposure Limits</em>, Germany: BAuA.</li>
	<li>Gungor, M., Calisir, MD, Toptas, A., Selcuk, S. y Kilic, A. (2025) &lsquo;A Sustainable and Effective Approach to Oil Mist Filtration: Oleophobic Bimodal Structured Filters Based on Acrylic Waste&rsquo;, <em>Journal of Polymer Science</em>, 63(19), pp. 3963&ndash;3977.</li>
	<li>Leith, D., Volckens, J., Boundy, MG y Hands, D. (2003) &lsquo;Control Methods for Mineral Oil Mists&rsquo;, <em>Applied Occupational and Environmental Hygiene</em>, 18(11), pp. 883&ndash;889.</li>
	<li>MDPI Atmosphere Editorial Office (2025) &lsquo;Characteristics, Exposure Limits and Control Technologies for Machining Oil Mist&rsquo;, <em>Atmosphere</em>, 16(242), pp. 1&ndash;27.</li>
	<li>Powders Editorial Board (2023) &lsquo;Advances in Particulate Matter Filtration: Mechanisms, Materials, and Performance&rsquo;, <em>Powders</em>, 2, pp. 270&ndash;280.</li>
	<li>SN Applied Sciences / Qatar University (2023) &lsquo;Mechanisms of Mechanical Filtration and PM2.5 Removal Efficiency in Nanofibrous Filters&rsquo;, <em>SN Applied Sciences</em>, pp. 1&ndash;20.</li>
	<li>TSI Incorporated (2022) <em>Real-Time Monitoring Helps Auto Manufacturer Manage Oil Mist Exposure</em>, Application Note TSI-EXPMN-021-RevB, Shoreview, MN: TSI Incorporated.</li>
</ul>
HTML
);
