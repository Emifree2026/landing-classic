<?php
/**
 * Body content for "PM10 vs. PM2.5 in Industrial Metalworking".
 *
 * Keyword cluster: "PM10 vs PM2.5" + "oil mist filtration" +
 * "MPPS" (most penetrating particle size). Targets the reader who
 * has just received a filter quote and needs to understand why the
 * 0.3 µm range decides which media the system can actually use.
 *
 * Internal links: both product lines, the Technology section, the HEPA
 * guide, and the two sibling articles on pressure loss and on the
 * strategic value of filtration.
 *
 * @see https://emifree.com/blog/pm10-vs-pm2-5-oil-mist/
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'body_html' => <<<HTML
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	<strong>Quick answer:</strong> PM10 and PM2.5 are two different size fractions of the same airborne mist, and they behave completely differently. PM10 is the coarse, inhalable fraction that settles in the throat and upper airways. PM2.5 is the fine, respirable fraction that reaches the alveoli and can cross into the bloodstream. Neither one is captured well by the same filter media, and mist that looks identical in the mist curtain can contain both. For a machining shop, the fraction that matters most for worker health is PM2.5, and it is also the fraction that dictates whether a mechanical, an electrostatic or a HEPA stage is the right answer.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">What Is the Difference Between PM10 and PM2.5?</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	The two labels describe particle aerodynamic diameter, not mass. A cubic metre of shop-floor mist can carry the same total mass whether that mass sits in coarse droplets or in fine aerosol, and the health outcome is completely different. That is why measuring total mist concentration alone gives an incomplete picture: you know how much is in the air, but not where it deposits once it is inhaled.
</p>
<div class="bg-slate-50 border border-slate-200 rounded-lg p-6 mb-6">
	<table class="w-full text-left text-base text-zinc-800">
		<thead>
			<tr class="border-b border-slate-300">
				<th class="py-2 pr-4 font-semibold">Property</th>
				<th class="py-2 pr-4 font-semibold">PM10</th>
				<th class="py-2 font-semibold">PM2.5</th>
			</tr>
		</thead>
		<tbody>
			<tr class="border-b border-slate-200">
				<td class="py-2 pr-4">Definition</td>
				<td class="py-2 pr-4">Inhalable fraction &le; 10 &micro;m</td>
				<td class="py-2">Respirable fraction &le; 2.5 &micro;m</td>
			</tr>
			<tr class="border-b border-slate-200">
				<td class="py-2 pr-4">Deposition site</td>
				<td class="py-2 pr-4">Nose, throat, bronchial tree</td>
				<td class="py-2">Alveoli, then bloodstream</td>
			</tr>
			<tr class="border-b border-slate-200">
				<td class="py-2 pr-4">Indicative share of machining mist</td>
				<td class="py-2 pr-4">10&ndash;70 %</td>
				<td class="py-2">40&ndash;100 %</td>
			</tr>
			<tr class="border-b border-slate-200">
				<td class="py-2 pr-4">Main health effect</td>
				<td class="py-2 pr-4">Irritation, chronic bronchitis, occupational asthma</td>
				<td class="py-2">Systemic cardiovascular and pulmonary damage</td>
			</tr>
			<tr>
				<td class="py-2 pr-4">Hardest to capture</td>
				<td class="py-2 pr-4">No, inertial impaction handles it</td>
				<td class="py-2">Yes, the 0.3 &micro;m MPPS range</td>
			</tr>
		</tbody>
	</table>
</div>

<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	One terminology caveat matters for anyone writing a measurement report: <strong>respirable dust and PM2.5 are close, but they are not the same thing</strong>. Respirable is defined in occupational hygiene by a sampling convention that follows the curve of the human respiratory system, while PM2.5 is an ambient-air mass metric defined by a cut in aerodynamic diameter. The two overlap heavily, but a respirable-dust reading and a PM2.5 reading cannot be substituted for one another in a compliance document. Where this article says PM2.5, it means the fine fraction that reaches the alveoli.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">How Machining Processes Generate PM10 and PM2.5</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	In metalworking operations such as milling, turning, grinding and surface finishing, cutting fluids (water-based emulsions or neat oils) are atomised under high kinetic energy and thermal friction. The two fractions are produced by two different mechanisms, and a shop that runs both will see both at once.
</p>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">PM10: inhalable mist from splash and spray</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Standard spray or flood-cooling systems splash liquid across spinning tools. That rotation and splashing flings fluid outward and breaks it into droplets. These droplets are small enough to enter the throat and upper airways, but they generally stay larger than the dust that reaches deep into the lung. Depending on the setup, dangerous inhalable mist can account for anywhere from 10 % to 70 % of the total mist cloud.
</p>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">PM2.5: fine respirable aerosol from vapourised oil</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Systems that use very little oil (minimal quantity lubrication, MQL) or that run at extremely high speeds generate intense friction and heat. Instead of only splashing, the oil boils into vapour. As that vapour cools in the air it condenses around microscopic metal shavings, creating ultra-fine, oil-coated particles. These are small enough to penetrate deep into the lungs, and they often make up 40 % to 100 % of the total mist in the air. This is the fraction that the rest of this article is about, because it is also the fraction that a conventional filter media handles worst.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Metalworking Fluid Mist Health Risks: Where PM10 and PM2.5 Deposit</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	The depth of aerosol penetration is governed strictly by particle diameter. That single fact explains why a shop cannot treat &ldquo;oil mist&rdquo; as one exposure.
</p>
<ul class="list-disc pl-6 space-y-2 text-lg text-zinc-700 leading-relaxed mb-6">
	<li><strong>PM10 inhalation risks.</strong> Thoracic PM10 particles deposit in the upper respiratory tract and the bronchial passages, causing acute airway irritation, chronic bronchitis, occupational asthma, hypersensitivity pneumonitis and contact dermatitis.</li>
	<li><strong>PM2.5 deep-lung risks.</strong> Fine PM2.5 and submicron particles bypass the bronchial cilia and reach the deep alveolar gas-exchange regions of the lung. They can cross the alveolar-capillary membrane into the bloodstream, contributing to systemic cardiovascular disorders, pulmonary tissue damage and elevated long-term health risks.</li>
</ul>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">PM2.5 Exposure Limits in CNC Machining: TRGS 900, NIOSH and ACGIH</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Health and safety agencies set firm legal caps on how much mist and dust workers may breathe in. The two frameworks below are not equivalent, and the difference matters when you write an exposure assessment.
</p>
<ul class="list-disc pl-6 space-y-2 text-lg text-zinc-700 leading-relaxed mb-6">
	<li><strong>US guidance.</strong> The two figures that matter here are far apart. NIOSH&rsquo;s recommended exposure limit for metalworking fluids is <strong>0.5 milligrams per cubic metre</strong> as an eight-hour time-weighted average, and its health hazard evaluations of machine shops have repeatedly documented effects well below the mass readings that look reassuring. OSHA&rsquo;s permissible exposure limit for oil mist is <strong>5 milligrams per cubic metre</strong>, and ACGIH&rsquo;s threshold limit value for mineral oil mist sits in the same range. The gap between a 0.5 mg/m&sup3; target and a 5 mg/m&sup3; legal ceiling is where most real-world exposure in a machine shop actually lives.</li>
	<li><strong>German standards (TRGS 900).</strong> Set <strong>10 milligrams per cubic metre</strong> for general workplace dust in the inhalable (A) fraction, and <strong>0.1 milligrams per cubic metre</strong> for the respirable (E) fraction. The 10 mg/m&sup3; value is a ceiling for a broad dust category, not a target, and for an oil mist that is largely respirable, the E-fraction limit is the one that applies.</li>
</ul>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">What real shop-floor measurements show</h3>
<ul class="list-disc pl-6 space-y-2 text-lg text-zinc-700 leading-relaxed mb-6">
	<li><strong>Most shops fail standards.</strong> Over <strong>60 % of machining facilities exceed legal limits</strong>, often running <strong>2 to 8 times higher</strong> than safe thresholds.</li>
	<li><strong>Measurable lung damage.</strong> Breathing fine mist, even at relatively low levels around <strong>0.20 milligrams per cubic metre</strong>, causes measurable drops in workers&rsquo; lung capacity and breathing power over the course of a single work shift.</li>
</ul>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Oil Mist Filter MPPS Efficiency: Why the Middle Size Is Hardest to Filter</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Cleaning microscopic oil mist out of factory air is not simply a matter of using a finer mesh. Filters trap particles through different physical effects depending on particle size, which creates a blind spot right in the middle of the range. The table below is the single most useful chart to keep next to a filter quote.
</p>
<div class="bg-slate-50 border border-slate-200 rounded-lg p-6 mb-6">
	<table class="w-full text-left text-base text-zinc-800">
		<thead>
			<tr class="border-b border-slate-300">
				<th class="py-2 pr-4 font-semibold">Particle size</th>
				<th class="py-2 pr-4 font-semibold">Capture mechanism</th>
				<th class="py-2 font-semibold">Typical efficiency</th>
			</tr>
		</thead>
		<tbody>
			<tr class="border-b border-slate-200">
				<td class="py-2 pr-4">Over 1 &micro;m</td>
				<td class="py-2 pr-4">Inertial impaction, mass and momentum drive the droplet straight into the fibres</td>
				<td class="py-2">Over 99 % with standard media</td>
			</tr>
			<tr class="border-b border-slate-200">
				<td class="py-2 pr-4">Around 0.3 &micro;m (MPPS)</td>
				<td class="py-2 pr-4">Neither inertial nor Brownian, so it slips past both mechanisms</td>
				<td class="py-2">The weakest point of any filter</td>
			</tr>
			<tr>
				<td class="py-2 pr-4">Under 0.1 &micro;m</td>
				<td class="py-2 pr-4">Brownian motion, random molecular collisions push them into the fibres</td>
				<td class="py-2">High, and easier to achieve than most people expect</td>
			</tr>
		</tbody>
	</table>
</div>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Particles in the range of roughly <strong>0.1 to 0.3 &micro;m</strong> are the hardest to filter. The exact worst case depends on the filter media,0.3 &micro;m is the figure most often quoted for fibrous media, and electret and membrane media shift it lower. These particles are too small and light to crash directly into the fibres, but too heavy to be thrown around randomly by Brownian motion. Because they slip past both traps, this middle zone is known as the <strong>Most Penetrating Particle Size (MPPS)</strong>. It is also, unfortunately, exactly where a large share of respirable metalworking aerosol sits.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Oil Mist Filtration for Fine PM2.5: How Modern Systems Capture Both Fractions</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Stopping the middle-sized particles without clogging the filter or wasting large amounts of electricity requires more than one mechanism. Modern systems combine them in stages, and the differences between the technologies matter a great deal once you have measured your PM2.5 fraction rather than guessing at it.
</p>
<ul class="list-disc pl-6 space-y-2 text-lg text-zinc-700 leading-relaxed mb-6">
	<li><strong>Multi-layer, oil-shedding filters.</strong> Different fibre densities catch both large and small droplets while letting the captured liquid drain away. This is the working principle behind our <a href="/en/products/mechanical/" class="text-blue-700 hover:text-blue-800 underline">ECO AIR Cleaner</a>, where the self-cleaning spray nozzles keep the media at a stable efficiency instead of letting it blind over as oil builds up. Efficiency right in the MPPS range still depends on the media grade, so ask for that figure rather than for the headline percentage.</li>
	<li><strong>Electrostatic precipitators (ESPs).</strong> Use an electric charge to pull oil droplets out of the airflow and onto collection plates, with no pressure loss across the collector. This is the principle behind the <a href="/en/products/electrostatic/" class="text-blue-700 hover:text-blue-800 underline">EARIA</a> line, and it is what makes very fine aerosol economically capturable in a continuous operation.</li>
	<li><strong>HEPA media (H13/H14).</strong> A final polishing stage that captures 99.95 % and above of the remaining microscopic particles. It is the right answer for the fine fraction, and it is expensive to run at high volumes, our <a href="/en/knowledge/hepa-filters-cnc-industrial-workshops/" class="text-blue-700 hover:text-blue-800 underline">guide to HEPA filters in CNC workshops</a> covers where it pays off and where it does not.</li>
</ul>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">A Practical Checklist for Your Facility</h2>
<ol class="list-decimal pl-6 space-y-3 text-lg text-zinc-700 leading-relaxed mb-6">
	<li>Measure the <strong>respirable PM2.5 fraction</strong>, not just the total mist mass, the two can differ by a factor of five at the same mass reading</li>
	<li>Sample at the <strong>operator breathing zone</</strong>, close to the source, rather than in the aisle</li>
	<li>Check whether the operation generates <strong>vapour</strong> (high speed, MQL) as well as splash, because that determines whether you need an electrostatic stage</li>
	<li>Ask your filter supplier for the <strong>MPPS efficiency figure</strong>, not only the &ldquo;99,9 % at 0,3 &micro;m&rdquo; headline, and confirm which test standard it refers to</li>
	<li>Verify that the system is <strong>self-cleaning</strong>, so efficiency does not decay between service intervals</li>
	<li>Re-measure after any change to the process, the coolant or the extraction geometry</li>
</ol>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Conclusion</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	<strong>Has your facility audited its respirable aerosol (PM2.5) exposure levels recently?</strong> A mist that is predominantly PM10 can be captured by almost any media and still keep a coarse, inhalable load in the breathing zone. A mist that is predominantly PM2.5 needs a filtration concept designed for the most penetrating particle size. The measurement decides which one you have, and it is the cheapest part of the whole project.
</p>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Want the engineering context? The <a href="/en/products/mechanical/" class="text-blue-700 hover:text-blue-800 underline">mechanical oil mist separator</a> and the <a href="/en/products/electrostatic/" class="text-blue-700 hover:text-blue-800 underline">electrostatic collector</a> pages explain how each technology captures the fraction you are breathing, and the <a href="/en/#technology" class="text-blue-700 hover:text-blue-800 underline">Technology section</a> compares them side by side. For the physics of getting the air to the machine in the first place, see <a href="/blog/what-is-air-pressure-loss/" class="text-blue-700 hover:text-blue-800 underline">what air pressure loss is and why it decides capture performance</a>, and for the business case, <a href="/blog/the-strategic-edge-of-clean-air/" class="text-blue-700 hover:text-blue-800 underline">why filtration is a strategic investment rather than an accessory</a>.
</p>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	<a href="/blog/" class="text-blue-700 hover:text-blue-800 underline">&larr; Back to all articles</a>
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Frequently Asked Questions</h2>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">What is the difference between PM10 and PM2.5 in machining?</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	PM10 is the inhalable fraction of airborne mist, 10 micrometres and below, and it deposits in the throat and bronchial passages. PM2.5 is the fine respirable fraction, 2.5 micrometres and below, and it reaches the alveoli and can cross into the bloodstream. Machining produces both at once: PM10 from cutting fluid thrown off by rotating tools, PM2.5 from oil that vaporises under friction and recondenses around microscopic metal shavings.
</p>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">Which particle size is hardest for an oil mist filter to capture?</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Around 0.3 micrometres, the Most Penetrating Particle Size (MPPS). Particles of that size are too small and light to crash into the filter fibres and too heavy to be pushed onto them by Brownian motion, so they slip past both capture mechanisms. The exact worst case depends on the media and is usually quoted between 0.1 and 0.3 micrometres.
</p>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">What is the PM2.5 exposure limit in CNC machining?</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	TRGS 900 sets 0.1 mg/m&sup3; for the respirable fraction (E-dust) and 10 mg/m&sup3; for the inhalable fraction (general workplace dust). NIOSH recommends 0.5 mg/m&sup3; as an eight-hour time-weighted average for metalworking fluids, and the OSHA permissible exposure limit for oil mist is 5 mg/m&sup3;. For a respirable mist the E-fraction value is the one that governs.
</p>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">Is electrostatic or HEPA filtration better for fine oil mist?</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	They solve the same problem by opposite means. An electrostatic precipitator charges the oil droplets and draws them onto collector plates with almost no pressure loss across the collector, while HEPA media capture fine particles mechanically at a high pressure drop. In practice an electrostatic or fine-grade mechanical stage carries the load and HEPA acts as an optional polishing stage.
</p>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">What health risks does metalworking fluid mist cause?</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	PM10 deposits in the upper airways and is associated with irritation, chronic bronchitis, occupational asthma, hypersensitivity pneumonitis and contact dermatitis. PM2.5 reaches the alveoli, can cross the alveolar-capillary membrane into the bloodstream, and contributes to cardiovascular and pulmonary damage. Measurable reductions in lung capacity have been recorded within a single shift at concentrations around 0.2 mg/m&sup3;.
</p>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">How do I measure respirable aerosol in a machine shop?</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Measure the respirable fraction rather than total mist mass, because the two can differ by a factor of five at the same mass reading, and sample in the operator breathing zone close to the source rather than in the aisle. Re-measure after any change to the process, the coolant or the extraction geometry.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">References</h2>
<ul class="list-disc pl-6 space-y-2 text-lg text-zinc-700 leading-relaxed mb-6">
	<li>Boylstein, RJ, Cox-Ganser, JM and Cummings, KJ (2008) <em>Health Hazard Evaluation Report: HETA 2007-0263-3069: Report on Respiratory and Dermal Conditions among Machine Shop Workers</em>, Pittsburg, Kansas: National Institute for Occupational Safety and Health (NIOSH).</li>
	<li>Cook, CK and Mattorano, D. (1996) <em>Health Hazard Evaluation Report: HETA 96-0020-2610: Martin Sprocket and Gear, Inc.</em>, Fort Worth, Texas: National Institute for Occupational Safety and Health (NIOSH).</li>
	<li>Federal Institute for Occupational Safety and Health (BAuA) (2026) <em>TRGS 900: Technical Rules for Hazardous Substances &ndash; Workplace Exposure Limits</em>, Germany: BAuA.</li>
	<li>Gungor, M., Calisir, MD, Toptas, A., Selcuk, S. and Kilic, A. (2025) &lsquo;A Sustainable and Effective Approach to Oil Mist Filtration: Oleophobic Bimodal Structured Filters Based on Acrylic Waste&rsquo;, <em>Journal of Polymer Science</em>, 63(19), pp. 3963&ndash;3977.</li>
	<li>Leith, D., Volckens, J., Boundy, MG and Hands, D. (2003) &lsquo;Control Methods for Mineral Oil Mists&rsquo;, <em>Applied Occupational and Environmental Hygiene</em>, 18(11), pp. 883&ndash;889.</li>
	<li>MDPI Atmosphere Editorial Office (2025) &lsquo;Characteristics, Exposure Limits and Control Technologies for Machining Oil Mist&rsquo;, <em>Atmosphere</em>, 16(242), pp. 1&ndash;27.</li>
	<li>Powders Editorial Board (2023) &lsquo;Advances in Particulate Matter Filtration: Mechanisms, Materials, and Performance&rsquo;, <em>Powders</em>, 2, pp. 270&ndash;280.</li>
	<li>SN Applied Sciences / Qatar University (2023) &lsquo;Mechanisms of Mechanical Filtration and PM2.5 Removal Efficiency in Nanofibrous Filters&rsquo;, <em>SN Applied Sciences</em>, pp. 1&ndash;20.</li>
	<li>TSI Incorporated (2022) <em>Real-Time Monitoring Helps Auto Manufacturer Manage Oil Mist Exposure</em>, Application Note TSI-EXPMN-021-RevB, Shoreview, MN: TSI Incorporated.</li>
</ul>
HTML
);
