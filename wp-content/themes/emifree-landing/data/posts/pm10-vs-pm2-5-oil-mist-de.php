<?php
/**
 * Body content for "PM10 vs. PM2,5 in der industriellen Metallbearbeitung".
 *
 * German twin of data/posts/pm10-vs-pm2-5-oil-mist.php. The slug is
 * shared with the English version by convention (the EN/DE routes
 * differ only by the /de/ prefix), the body and the metadata are
 * separate files.
 *
 * Internal links: both product lines, the Technology section, the HEPA
 * guide, and the two sibling articles on pressure loss and on the
 * strategic value of filtration.
 *
 * @see https://emifree.com/de/blog/pm10-vs-pm2-5-oil-mist/
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'body_html' => <<<HTML
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	<strong>Kurzfassung:</strong> PM10 und PM2,5 sind zwei unterschiedliche Größenfraktionen desselben luftgetragenen Nebels, und sie verhalten sich völlig verschieden. PM10 ist die grobe, einatembare Fraktion, die im Rachen und in den oberen Atemwegen abgelagert wird. PM2,5 ist die feine, alveolengängige Fraktion, die bis in die Alveolen gelangt und die Blut-Luft-Schranke überwinden kann. Beide Fraktionen werden von denselben Filtermedien nicht gleich gut abgeschieden, und ein Nebel, der in der Nebelwand einheitlich wirkt, kann beide enthalten. Für die Arbeitsplatzgesundheit zählt vor allem PM2,5, und genau diese Fraktion entscheidet, ob mechanische, elektrostatische oder HEPA-Technik die richtige Antwort ist.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Was unterscheidet PM10 von PM2,5?</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Beide Bezeichnungen beschreiben den aerodynamischen Durchmesser der Partikel, nicht ihre Masse. Ein Kubikmeter Werkshallennebel kann dieselbe Gesamtmasse tragen, unabhängig davon, ob diese Masse in groben Tropfen oder in feinem Aerosol vorliegt, die gesundheitliche Auswirkung ist jedoch eine völlig andere. Deshalb ist die alleinige Messung der Gesamtmassenkonzentration unvollständig: Sie wissen, wie viel in der Luft ist, aber nicht, wo es nach dem Einatmen abgelagert wird.
</p>
<div class="bg-slate-50 border border-slate-200 rounded-lg p-6 mb-6">
	<table class="w-full text-left text-base text-zinc-800">
		<thead>
			<tr class="border-b border-slate-300">
				<th class="py-2 pr-4 font-semibold">Eigenschaft</th>
				<th class="py-2 pr-4 font-semibold">PM10</th>
				<th class="py-2 font-semibold">PM2,5</th>
			</tr>
		</thead>
		<tbody>
			<tr class="border-b border-slate-200">
				<td class="py-2 pr-4">Definition</td>
				<td class="py-2 pr-4">Einatembare Fraktion &le; 10 &micro;m</td>
				<td class="py-2">Alveolengängige Fraktion &le; 2,5 &micro;m</td>
			</tr>
			<tr class="border-b border-slate-200">
				<td class="py-2 pr-4">Ablagerungsort</td>
				<td class="py-2 pr-4">Nase, Rachen, Bronchialbaum</td>
				<td class="py-2">Alveolen, anschließend Blutkreislauf</td>
			</tr>
			<tr class="border-b border-slate-200">
				<td class="py-2 pr-4">Indikativer Anteil am Zerspanungsnebel</td>
				<td class="py-2 pr-4">10&ndash;70 %</td>
				<td class="py-2">40&ndash;100 %</td>
			</tr>
			<tr class="border-b border-slate-200">
				<td class="py-2 pr-4">Wesentliche Gesundheitsfolge</td>
				<td class="py-2 pr-4">Reizung, chronische Bronchitis, berufsbedingtes Asthma</td>
				<td class="py-2">Systemische Herz-Kreislauf- und Lungenschäden</td>
			</tr>
			<tr>
				<td class="py-2 pr-4">Am schwersten abzuscheiden</td>
				<td class="py-2 pr-4">Nein, Trägheitsabscheidung genügt</td>
				<td class="py-2">Ja, der MPPS-Bereich um 0,3 &micro;m</td>
			</tr>
		</tbody>
	</table>
</div>

<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Ein Hinweis zur Terminologie ist für jeden wichtig, der ein Messprotokoll schreibt: <strong>einatembarer Staub und PM2,5 sind einander ähnlich, aber nicht identisch</strong>. Der einatembare Staub wird in der Arbeitsmedizin über eine Probenahmekonvention definiert, die dem Verlauf der menschlichen Atemwege folgt, während PM2,5 eine Massengröße der Außenluft ist, definiert über einen Schnitt im aerodynamischen Durchmesser. Beide überlappen stark, lassen sich in einem Beurteilungsdokument aber nicht gegeneinander austauschen. Wo dieser Artikel PM2,5 sagt, meint er die feine Fraktion, die bis in die Alveolen gelangt.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Wie Zerspanungsprozesse PM10 und PM2,5 erzeugen</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Beim Fräsen, Drehen, Schleifen und in der Oberflächenbearbeitung der Metallbearbeitung zerstäuben Kühlschmierstoffe (wassergemischte Emulsionen oder reine Schneidöle) unter hoher kinetischer Energie und thermischer Reibung. Die beiden Fraktionen entstehen über zwei unterschiedliche Mechanismen, und ein Betrieb, der beide Verfahren fährt, erzeugt beide Fraktionen gleichzeitig.
</p>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">PM10: einatembarer Nebel aus Spritzen und Sprühen</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Standard-Sprüh- oder Überflutungskühlsysteme spritzen Flüssigkeit auf rotierende Werkzeuge. Durch diese Rotation und das Spritzen wird die Flüssigkeit nach außen geschleudert und in kleine Tröpfchen zerrissen. Obwohl diese Tröpfchen klein genug sind, um in den Rachen und die oberen Atemwege einzudringen, bleiben sie in der Regel größer als der tief in die Lunge eindringende Staub. Je nach Anlagenkonfiguration kann dieser gefährliche, einatembare Nebel zwischen 10 % und 70 % der gesamten Nebelwolke ausmachen.
</p>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">PM2,5: feines, alveolengängiges Aerosol aus verdampftem Öl</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Systeme, die sehr wenig Öl verwenden (Minimalmengenschmierung, MMS) oder bei extrem hohen Geschwindigkeiten arbeiten, erzeugen intensive Reibung und Hitze. Anstatt nur zu spritzen, verdampft das Öl tatsächlich. Wenn der Dampf in der Luft abkühlt, kondensiert er um mikroskopisch kleine Metallspäne und bildet ultrafeine, ölummantelte Partikel. Diese Partikel sind winzig genug, um tief in die Lunge bis in die Alveolen einzudringen, und machen oft 40 % bis 100 % des gesamten Nebels in der Luft aus. Um diese Fraktion geht es im weiteren Artikel, denn sie ist zugleich die, die ein konventionelles Filtermedium am schlechtesten beherrscht.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Gesundheitsrisiken von Kühlschmierstoff-Nebel: Wo PM10 und PM2,5 ablagern</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Die physiologische Eindringtiefe der Aerosole wird strikt vom Partikeldurchmesser bestimmt. Allein dieser eine Umstand erklärt, warum ein Betrieb &ldquo;Ölnebel&rdquo; nicht als eine einzige Exposition behandeln darf.
</p>
<ul class="list-disc pl-6 space-y-2 text-lg text-zinc-700 leading-relaxed mb-6">
	<li><strong>PM10 Inhalationsrisiken.</strong> Thorakale PM10-Partikel lagern sich in den oberen Atemwegen und Bronchialgängen ab und verursachen akute Atemwegsreizungen, chronische Bronchitis, berufsbedingtes Asthma, exogen-allergische Alveolitis (Hypersensitivitätspneumonitis) und Kontaktdermatitis.</li>
	<li><strong>PM2,5 Risiken der tieferen Atemwege (Alveolengängigkeit).</strong> Feine PM2,5- und Submikron-Partikel umgehen die Flimmerhärchen (Zilien) der Bronchien und gelangen in die tiefen, dem Gasaustausch dienenden Alveolarbereiche der Lunge. Diese Partikel können die Blut-Luft-Schranke (alveolokapilläre Membran) überwinden und in den Blutkreislauf gelangen, was zu systemischen Herz-Kreislauf-Erkrankungen, Lungengewebeschäden und erhöhten langfristigen Gesundheitsrisiken beiträgt.</li>
</ul>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">PM2,5-Grenzwerte in der CNC-Zerspanung: TRGS 900, NIOSH und ACGIH</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Arbeitsschutzbehörden legen strenge gesetzliche Obergrenzen dafür fest, wie viel Nebel und Staub Arbeitnehmer sicher einatmen dürfen. Die beiden Regelwerke sind nicht gleichbedeutend, und der Unterschied ist relevant, sobald Sie eine Gefährdungsbeurteilung schreiben.
</p>
<ul class="list-disc pl-6 space-y-2 text-lg text-zinc-700 leading-relaxed mb-6">
	<li><strong>US-Sicherheitsrichtlinien.</strong> Die beiden maßgeblichen Zahlen liegen weit auseinander. Der empfohlene Grenzwert des NIOSH für Kühlschmierstoffe in der Metallbearbeitung beträgt <strong>0,5 Milligramm pro Kubikmeter</strong> als achtstündiger Zeitmittelwert, und die Health Hazard Evaluations des NIOSH zu Maschinenwerkstätten dokumentieren wiederholt Wirkungen, die deutlich unterhalb jener Massenmessungen liegen, die noch unbedenklich wirken. Der zulässige Grenzwert der OSHA für Ölnebel beträgt <strong>5 Milligramm pro Kubikmeter</strong>; der Grenzwert der ACGIH für Mineralölnebel liegt in derselben Größenordnung. Die Lücke zwischen einem Zielwert von 0,5 mg/m&sup3; und einem rechtlichen Höchstwert von 5 mg/m&sup3; ist genau der Bereich, in dem die reale Belastung in einem Zerspanungsbetrieb tatsächlich liegt.</li>
	<li><strong>Deutsche Normen (TRGS 900).</strong> Legen <strong>10 Milligramm pro Kubikmeter</strong> für den allgemeinen Arbeitsplatzstaub in der einatembaren Fraktion (A-Staub) und <strong>0,1 Milligramm pro Kubikmeter</strong> für die alveolengängige Fraktion (E-Staub) fest. Der Wert von 10 mg/m&sup3; ist eine Obergrenze für eine breite Staubkategorie und kein Zielwert, und bei einem Ölnebel, der überwiegend alveolengängig ist, gilt der Grenzwert der E-Fraktion.</li>
</ul>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">Die Realität in der Fertigungshalle</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Tatsächliche Messungen zeigen, dass reale Zerspanungsbetriebe diese Ziele selten erreichen:
</p>
<ul class="list-disc pl-6 space-y-2 text-lg text-zinc-700 leading-relaxed mb-6">
	<li><strong>Die meisten Betriebe verfehlen die Standards.</strong> Über <strong>60 % der Zerspanungsbetriebe überschreiten die gesetzlichen Grenzwerte</strong> und liegen oft <strong>2- bis 8-mal höher</strong> als die sicheren Schwellenwerte.</li>
	<li><strong>Messbare Lungenschäden.</strong> Das Einatmen von feinem Nebel (selbst bei relativ niedrigen Werten um <strong>0,20 Milligramm pro Kubikmeter</strong>) verursacht im Laufe einer einzigen Arbeitsschicht messbare Rückgänge der Lungenkapazität und der Atemleistung der Mitarbeiter.</li>
</ul>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">MPPS-Wirkungsgrad bei Ölnebelfiltern: Warum die Mitte am schwersten zu filtern ist</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Die Reinigung der Fabrikluft von mikroskopisch kleinem Ölnebel bedeutet nicht einfach nur, ein feineres Netz zu verwenden. Luftfilter fangen Partikel durch unterschiedliche physikalische Effekte ab, abhängig von der Partikelgröße. Dadurch entsteht genau in der Mitte ein &ldquo;blinder Fleck&rdquo;. Die folgende Übersicht ist die nützlichste Tabelle, die Sie neben einem Filterangebot bereithalten sollten.
</p>
<div class="bg-slate-50 border border-slate-200 rounded-lg p-6 mb-6">
	<table class="w-full text-left text-base text-zinc-800">
		<thead>
			<tr class="border-b border-slate-300">
				<th class="py-2 pr-4 font-semibold">Partikelgröße</th>
				<th class="py-2 pr-4 font-semibold">Abscheidemechanismus</th>
				<th class="py-2 font-semibold">Typischer Wirkungsgrad</th>
			</tr>
		</thead>
		<tbody>
			<tr class="border-b border-slate-200">
				<td class="py-2 pr-4">Über 1 &micro;m</td>
				<td class="py-2 pr-4">Trägheitsabscheidung, Masse und Impuls treiben den Tropfen direkt in die Fasern</td>
				<td class="py-2">Über 99 % mit Standardmedien</td>
			</tr>
			<tr class="border-b border-slate-200">
				<td class="py-2 pr-4">Um 0,3 &micro;m (MPPS)</td>
				<td class="py-2 pr-4">Weder Trägheit noch Brownsche Bewegung, daher schlüpfen sie an beiden Mechanismen vorbei</td>
				<td class="py-2">Die schwächste Stelle jedes Filters</td>
			</tr>
			<tr>
				<td class="py-2 pr-4">Unter 0,1 &micro;m</td>
				<td class="py-2 pr-4">Brownsche Bewegung, zufällige Molekülstöße stoßen sie in die Fasern</td>
				<td class="py-2">Hoch, und leichter zu erreichen als die meisten erwarten</td>
			</tr>
		</tbody>
	</table>
</div>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Partikel im Bereich von etwa <strong>0,1 bis 0,3 &micro;m</strong> sind am schwersten zu filtern. Der genaue ungünstigste Fall hängt vom Filtermedium ab,0,3 &micro;m ist der Wert, der für faserige Medien am häufigsten genannt wird, bei Elektret- und Membranmedien verschiebt er sich nach unten. Sie sind zu klein und leicht, um direkt auf die Fasern zu prallen, aber zu schwer, um sich völlig zufällig hin und her zu bewegen. Da sie durch beide Fallen schlüpfen, ist diese mittlere Zone als &ldquo;Most Penetrating Particle Size&rdquo; (MPPS / Partikelgröße mit der höchsten Durchdringung) bekannt. Leider liegt genau dort auch ein großer Teil des alveolengängigen Zerspanungs aerosols.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Ölnebelfiltration für feines PM2,5: Wie moderne Systeme beide Fraktionen abscheiden</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Um diese mittelgroßen Partikel zu stoppen, ohne die Filter zu verstopfen oder massiv Strom zu verschwenden, kombinieren moderne Systeme mehrere Mechanismen in Stufen. Die Unterschiede zwischen den Technologien wiegen schwer, sobald Sie Ihre PM2,5-Fraktion gemessen statt geschätzt haben.
</p>
<ul class="list-disc pl-6 space-y-2 text-lg text-zinc-700 leading-relaxed mb-6">
	<li><strong>Mehrschichtige, ölabscheidende Filter.</strong> Verwenden unterschiedliche Faserdichten, um sowohl große als auch kleine Tröpfchen abzufangen, während die abgeschiedene Flüssigkeit gleichzeitig abfließen kann. Dies ist das Wirkprinzip unseres <a href="/de/produkte/mechanische-filtration/" class="text-blue-700 hover:text-blue-800 underline">ECO AIR Cleaners</a>, dessen integrierte Sprühdüsen das Medium bei stabilem Wirkungsgrad halten, statt es mit aufgebautem Öl zuzusetzen. Der Wirkungsgrad genau im MPPS-Bereich hängt dennoch vom Medium ab, fragen Sie deshalb nach dieser Kennzahl und nicht nach der Schlagzeilenzahl.</li>
	<li><strong>Elektrostatische Abscheider (Elektrofilter / ESPs).</strong> Nutzen eine elektrische Ladung, um Öltröpfchen aus dem Luftstrom auf Sammelplatten zu ziehen, ohne Druckverlust über dem Abscheider. Dies ist das Prinzip der <a href="/de/produkte/elektrostatische-filtration/" class="text-blue-700 hover:text-blue-800 underline">EARIA</a>-Baureihe, und der Grund, warum sehr feines Aerosol im Dauerbetrieb wirtschaftlich abscheidbar ist.</li>
	<li><strong>HEPA-Filter (H13/H14).</strong> Dienen als finale Filterstufe, um über 99,95 % der verbleibenden mikroskopischen Partikel abzuscheiden. Sie sind die richtige Antwort für die feine Fraktion, im Dauerbetrieb aber teuer, unser <a href="/de/wissen/hepa-filter-cnc-industrielle-werkstaetten/" class="text-blue-700 hover:text-blue-800 underline">Leitfaden zu HEPA-Filtern in CNC-Werkstätten</a> zeigt, wo sich das rechnet und wo nicht.</li>
</ul>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Praktische Checkliste für Ihren Betrieb</h2>
<ol class="list-decimal pl-6 space-y-3 text-lg text-zinc-700 leading-relaxed mb-6">
	<li>Messen Sie die <strong>alveolengängige PM2,5-Fraktion</strong>, nicht nur die Gesamtmasse des Nebels, beide können bei identischem Messwert um den Faktor fünf auseinanderliegen</li>
	<li>Messen Sie in der <strong>Atembereichszone</strong> dicht an der Quelle, nicht im Gang</li>
	<li>Prüfen Sie, ob der Prozess neben Spritzen auch <strong>Dampf</strong> erzeugt (hohe Drehzahl, MMS), denn davon hängt ab, ob eine elektrostatische Stufe erforderlich ist</li>
	<li>Fragen Sie Ihren Filterlieferanten nach dem <strong>Wirkungsgrad im MPPS-Bereich</strong>, nicht nur nach der &ldquo;99,9 % bei 0,3 &micro;m&rdquo;-Angabe, und klären Sie, auf welche Prüfnorm sich diese bezieht</li>
	<li>Prüfen Sie, ob das System <strong>selbstreinigend</strong> ist, damit der Wirkungsgrad zwischen den Wartungsintervallen nicht abfällt</li>
	<li>Messen Sie nach jeder Änderung an Prozess, Kühlschmierstoff oder Absauggeometrie erneut</li>
</ol>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Fazit</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	<strong>Hat Ihr Betrieb in letzter Zeit die Belastungswerte durch alveolengängige Aerosole (PM2,5) überprüft?</strong> Ein überwiegend aus PM10 bestehender Nebel wird von nahezu jedem Medium abgeschieden und hält trotzdem eine grobe, einatembare Fraktion in der Atembereichszone. Ein überwiegend aus PM2,5 bestehender Nebel verlangt ein Filtrationskonzept, das für die Partikelgröße mit der höchsten Durchdringung ausgelegt ist. Die Messung entscheidet, welchen Fall Sie vor sich haben, und sie ist der billigste Teil des gesamten Projekts.
</p>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Den technischen Zusammenhang finden Sie auf den Produktseiten: der <a href="/de/produkte/mechanische-filtration/" class="text-blue-700 hover:text-blue-800 underline">mechanische Ölnebelabscheider</a> und der <a href="/de/produkte/elektrostatische-filtration/" class="text-blue-700 hover:text-blue-800 underline">elektrostatische Abscheider</a> erklären, wie jede Technik die eingeatmete Fraktion abscheidet, und die <a href="/de/#technology" class="text-blue-700 hover:text-blue-800 underline">Technologie-Seite</a> stellt beide gegenüber. Für die Physik der Luftführung bis zur Maschine lesen Sie <a href="/de/blog/what-is-air-pressure-loss/" class="text-blue-700 hover:text-blue-800 underline">was Luftdruckverlust ist und warum er die Absaugleistung bestimmt</a>, und für den wirtschaftlichen Nutzen <a href="/de/blog/the-strategic-edge-of-clean-air/" class="text-blue-700 hover:text-blue-800 underline">warum Filtration eine strategische Investition und kein Zubehör ist</a>.
</p>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	<a href="/de/blog/" class="text-blue-700 hover:text-blue-800 underline">&larr; Zurück zu allen Artikeln</a>
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Häufige Fragen</h2>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">Was ist der Unterschied zwischen PM10 und PM2,5 in der Zerspanung?</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	PM10 ist die einatembare Fraktion des luftgetragenen Nebels bis 10 Mikrometern; sie lagert sich im Rachen und in den Bronchialgängen ab. PM2,5 ist die feine alveolengängige Fraktion bis 2,5 Mikrometern; sie gelangt bis in die Alveolen und kann in den Blutkreislauf übergehen. Die Zerspanung erzeugt beide gleichzeitig: PM10 aus Kühlschmierstoff, der von rotierenden Werkzeugen abgeschleudert wird, PM2,5 aus Öl, das unter Reibung verdampft und um mikroskopische Metallspäne kondensiert.
</p>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">Welche Partikelgröße ist für einen Ölnebelfilter am schwersten abzuscheiden?</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Um 0,3 Mikrometer, die Partikelgröße mit der höchsten Durchdringung (MPPS). Partikel dieser Größe sind zu klein und leicht, um in die Filterfasern zu prallen, und zu schwer, um durch Brownsche Bewegung auf sie getrieben zu werden; sie schlüpfen daher an beiden Abscheide-Mechanismen vorbei. Der genaue ungünstigste Fall hängt vom Medium ab und wird üblicherweise zwischen 0,1 und 0,3 Mikrometern angegeben.
</p>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">Wie hoch ist der PM2,5-Grenzwert in der CNC-Zerspanung?</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	TRGS 900 setzt 0,1 mg/m&sup3; für die alveolengängige Fraktion (E-Staub) und 10 mg/m&sup3; für den allgemeinen Arbeitsplatzstaub. NIOSH empfiehlt 0,5 mg/m&sup3; als achtstündigen Zeitmittelwert für Kühlschmierstoffe, der OSHA-Grenzwert für Ölnebel beträgt 5 mg/m&sup3;. Bei einem alveolengängigen Nebel ist der Grenzwert der E-Fraktion der maßgebliche.
</p>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">Was ist besser für feinen Ölnebel: Elektrofilter oder HEPA?</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Beide lösen dasselbe Problem mit entgegengesetzten Mitteln. Ein Elektrofilter lädt die Öltröpfchen auf und zieht sie mit nahezu keinem Druckverlust auf Sammelplatten, während HEPA-Medien die feinen Partikel mechanisch bei hohem Druckverlust abscheiden. In der Praxis trägt eine elektrostatische oder feinporige mechanische Stufe die Hauptlast, und HEPA wirkt als optionale Polierstufe.
</p>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">Welche Gesundheitsrisiken verursacht Kühlschmierstoff-Nebel?</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	PM10 lagert sich in den oberen Atemwegen ab und wird mit Reizungen, chronischer Bronchitis, berufsbedingtem Asthma, exogen-allergischer Alveolitis und Kontaktdermatitis in Verbindung gebracht. PM2,5 gelangt in die Alveolen, kann die alveolokapilläre Membran überwinden und trägt zu Herz-Kreislauf- und Lungenschäden bei. Messbare Rückgänge der Lungenkapazität wurden innerhalb einer einzigen Schicht bei Konzentrationen um 0,2 mg/m&sup3; festgestellt.
</p>

<h3 class="text-xl font-semibold text-zinc-900 mt-8 mb-3">Wie messe ich alveolengängige Aerosole in einem Zerspanungsbetrieb?</h3>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Messen Sie die alveolengängige Fraktion und nicht die Gesamtmasse des Nebels, beide können bei identischem Messwert um den Faktor fünf auseinanderliegen, und messen Sie in der Atembereichszone dicht an der Quelle statt im Gang. Messen Sie nach jeder Änderung an Prozess, Kühlschmierstoff oder Absauggeometrie erneut.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Quellen</h2>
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
