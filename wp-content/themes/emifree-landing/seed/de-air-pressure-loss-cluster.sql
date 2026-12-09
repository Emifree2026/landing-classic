-- ============================================================================
-- Emifree Theme, DE air-pressure-loss cluster seed
-- ============================================================================
-- Restores the three DE blog_post entries that back the
-- /de/blog/{what-is,how-to-calculate,air-pressure-loss-vs-pressure-drop}/
-- pillar cluster.
--
-- REWRITTEN 2026-11-18 (was: "REPLACE INTO wp_posts VALUES (24, ...)").
-- The previous version pinned the post IDs to 24/25/26 and used
-- REPLACE INTO, which DELETES whatever row holds that ID before
-- inserting. On production those IDs belong to unrelated content, so
-- importing the old file would have destroyed it. This version:
--   - assigns the post ID automatically, never pins one;
--   - guards on post_name, so re-running is a no-op;
--   - names the wp_posts columns explicitly rather than relying on
--     positional VALUES order;
--   - resolves the postmeta rows through a subquery on post_name.
--
-- Apply via phpMyAdmin on the production host (Import tab) with the
-- database selected, or with the mysql client:
--
--   mysql --default-character-set=utf8mb4 <your-db> < "$LOCAL_WP_THEMES/emifree-landing/seed/de-air-pressure-loss-cluster.sql"
--
-- Idempotency: every statement is guarded by NOT EXISTS, so a second
-- import changes nothing. Delete the rows first if you want a clean
-- re-apply:
--
--   DELETE FROM wp_postmeta WHERE post_id IN (SELECT ID FROM wp_posts WHERE post_type='blog_post' AND post_name IN ('what-is-air-pressure-loss','how-to-calculate-air-pressure-loss','air-pressure-loss-vs-pressure-drop'));
--   DELETE FROM wp_posts WHERE post_type='blog_post' AND post_name IN ('what-is-air-pressure-loss','how-to-calculate-air-pressure-loss','air-pressure-loss-vs-pressure-drop');
--
-- Verify afterwards:
--
--   SELECT ID, post_name, post_status, post_type FROM wp_posts
--    WHERE post_type='blog_post' ORDER BY ID;
-- ============================================================================

SET NAMES utf8mb4;

START TRANSACTION;

-- ---------------------------------------------------------------------
-- what-is-air-pressure-loss
-- ---------------------------------------------------------------------
INSERT INTO `wp_posts` (`post_author`, `post_date`, `post_date_gmt`, `post_content`, `post_title`, `post_excerpt`, `post_status`, `comment_status`, `ping_status`, `post_password`, `post_name`, `to_ping`, `pinged`, `post_modified`, `post_modified_gmt`, `post_content_filtered`, `post_parent`, `guid`, `menu_order`, `post_type`, `post_mime_type`, `comment_count`)
SELECT '1', '2026-08-25 12:00:00', '2026-08-25 12:00:00', '<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	In industriellen Absaug- und Lüftungssystemen gehört <strong>Druckverlust</strong> zu den am häufigsten unterschätzten Ursachen für sinkende Absaugleistung, steigende Energiekosten und vorzeitigen Verschleiß von Filtern und Ventilatoren. Ob im Ölnebelabscheider einer CNC-Werkstatt, in der Staubfiltration einer Schleiferei oder in der allgemeinen Werkshallenlüftung, wer Druckverlust versteht und aktiv kontrolliert, sichert sich spürbar mehr Anlagenverfügbarkeit und geringere Betriebskosten.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Druckverlust einfach erklärt</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Druckverlust (auch Druckabfall oder statischer Druckverlust) beschreibt die Verringerung des Luftdrucks, die entsteht, wenn Luft durch Kanäle, Filter, Abscheider oder andere Anlagenkomponenten strömt. Jeder Meter Rohrleitung, jede Umlenkung und jede Filterstufe setzt der Strömung einen gewissen Widerstand entgegen, gemessen in <strong>Pascal (Pa)</strong> oder <strong>Millibar (mbar)</strong>, in der Regel mit einem Differenzdruckmessgerät oder Manometer.
</p>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Ein gewisser Druckverlust ist normal und unvermeidbar. Kritisch wird es, wenn er <em>übermäßig</em> ansteigt, dann muss der Ventilator deutlich mehr Leistung aufbringen, um dieselbe Luftmenge zu fördern, was Energie kostet und Bauteile belastet.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Warum Druckverlust in der Praxis entscheidend ist</h2>
<ul class="list-disc pl-6 space-y-2 text-lg text-zinc-700 leading-relaxed mb-6">
	<li><strong>Sinkende Erfassungsleistung.</strong> Steigt der Widerstand im System, sinkt die tatsächlich geförderte Luftmenge (m&sup3;/h) an der Erfassungsstelle, Ölnebel, Rauch oder Staub werden nicht mehr zuverlässig abgesaugt.</li>
	<li><strong>Höhere Energiekosten.</strong> Ventilatoren gleichen Druckverlust durch höhere Drehzahl aus. Das bedeutet mehr Stromverbrauch für dieselbe oder sogar schlechtere Absaugleistung.</li>
	<li><strong>Beschleunigter Verschleiß.</strong> Motoren und Ventilatoren, die dauerhaft gegen zu hohen Widerstand arbeiten, altern schneller und fallen häufiger aus.</li>
	<li><strong>Compliance-Risiko.</strong> Reicht die Absaugleistung an der Werkzeugmaschine nicht mehr aus, können Arbeitsplatzgrenzwerte wie der AGW nach TRGS 900 oder Vorgaben der TA Luft nicht mehr zuverlässig eingehalten werden.</li>
	<li><strong>Lärm.</strong> Luft, die durch einen übermäßig verengten oder schlecht ausgelegten Strömungsweg gepresst wird, erzeugt spürbar mehr Betriebsgeräusch.</li>
</ul>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Die zwei Haupttypen von Druckverlust</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	<strong>Reibungsverlust</strong> entsteht durch den Widerstand der Luft an der Innenwand gerader Kanalabschnitte, abhängig von Kanalmaterial, Durchmesser, Luftgeschwindigkeit und Leitungslänge.
</p>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	<strong>Dynamischer Verlust</strong> entsteht überall dort, wo die Strömung umgelenkt oder gestört wird: Bögen, Übergänge, Filterstufen, Klappen und Abzweigungen. In der Praxis machen diese Bauteile häufig einen größeren Anteil am Gesamtdruckverlust aus als die geraden Kanalstrecken selbst.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Häufige Ursachen für übermäßigen Druckverlust in Absauganlagen</h2>
<ul class="list-disc pl-6 space-y-2 text-lg text-zinc-700 leading-relaxed mb-6">
	<li><strong>Zugesetzte Filtermedien</strong>, die häufigste und am einfachsten zu behebende Ursache</li>
	<li><strong>Unterdimensionierte Rohrleitungen</strong>, die zu wenig Querschnitt für die geförderte Luftmenge bieten</li>
	<li><strong>Scharfe 90&deg;-Bögen</strong> statt großzügig ausgeführter Radien</li>
	<li><strong>Zu viele Formstücke</strong> auf kurzer Kanalstrecke</li>
	<li><strong>Verstopfte Koaleszenz- oder Zyklonstufen</strong> in mechanischen Ölnebelabscheidern</li>
	<li><strong>Verschmutzte Ionisatoren oder Sammelplatten</strong> in elektrostatischen Systemen</li>
	<li><strong>Leckagen im Kanalsystem</strong>, die zwar keinen klassischen Druckverlust verursachen, aber die Messwerte verfälschen und konditionierte Luft verschwenden</li>
</ul>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Druckverlust messen und überwachen</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Der Industriestandard zur Bewertung eines Absaugsystems ist die Messung des <strong>externen statischen Gesamtdrucks</strong> an definierten Punkten: vor und nach Filterstufen, über Abscheidern und an zentralen Kanalabschnitten. Ein plötzlicher Druckabfall über einer Filterstufe zeigt zuverlässig an, dass diese gewartet oder gereinigt werden muss.
</p>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Moderne Anlagen gehen einen Schritt weiter: Systeme mit <strong>PROFIBUS- oder PROFINET-Anbindung</strong> ermöglichen eine Echtzeitüberwachung des Druckverlusts direkt im SPS- oder SCADA-System der Fabrik. Damit lässt sich von starren Wartungsintervallen auf eine <strong>vorausschauende Instandhaltung</strong> umstellen, Filter und Filtermedien werden erst dann getauscht oder gereinigt, wenn der tatsächliche Bedarf durch die Messwerte angezeigt wird.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Wie moderne Filtrationstechnologie Druckverlust niedrig hält</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Die effektivste Strategie gegen Druckverlust ist, ihn gar nicht erst entstehen zu lassen. Genau hier setzen die Emifree-Systeme an:
</p>
<ul class="list-disc pl-6 space-y-2 text-lg text-zinc-700 leading-relaxed mb-6">
	<li><strong>Mechanische Filtration (ECO AIR Cleaner):</strong> Integrierte Sprühdüsen reinigen das Sammelsystem im laufenden Betrieb, ohne das Modul zu entfernen, der Druckverlust bleibt über die gesamte Standzeit stabil, statt mit zunehmender Verschmutzung anzusteigen.</li>
	<li><strong>Elektrostatische Filtration (EARIA):</strong> Da Partikel ionisiert und auf Sammelplatten abgeschieden werden statt durch ein Filtermedium gepresst zu werden, bleibt der Druckverlust nahezu konstant niedrig, ein klarer Effizienzvorteil gegenüber klassischen Filtermatten.</li>
	<li><strong>Staubfiltration:</strong> Automatische Druckluft-Abreinigung hält den Druckverlust dauerhaft niedrig und verlängert gleichzeitig die Standzeit der Filterpatronen, auch bei hohen Staubfrachten aus Schleif- oder Holzbearbeitungsprozessen.</li>
</ul>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Praktische Checkliste zur Vermeidung von Druckverlust</h2>
<ol class="list-decimal pl-6 space-y-3 text-lg text-zinc-700 leading-relaxed mb-6">
	<li>Filterzustand regelmäßig über Differenzdruckmessung prüfen, statt nach starrem Kalenderplan zu wechseln</li>
	<li>Kanäle bereits in der Planungsphase korrekt dimensionieren</li>
	<li>Großzügige Bogenradien statt scharfer Umlenkungen vorsehen</li>
	<li>Kanalsystem auf Leckagen prüfen und abdichten</li>
	<li>Auf selbstreinigende Systeme setzen, die ohne Kartuschenwechsel auskommen</li>
	<li>Bei Erweiterungen oder Umbauten das Gesamtsystem neu abgleichen (Balancing)</li>
</ol>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Fazit</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	<strong>Kennt Ihre Anlage ihren aktuellen Druckverlust?</strong> Ein niedriger, stabiler Druckverlust ist direkt mit Absaugleistung, Energieeffizienz und Anlagenverfügbarkeit verknüpft. Wer Druckverlust versteht, misst und aktiv kontrolliert, verhindert die meisten Probleme, lange bevor sie zu Compliance-Verstößen, Energieverschwendung oder Anlagenausfällen führen.
</p>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Eigene Werte berechnen? Der kostenlose <a href="/de/luftdruckverlust-rechner/" class="text-blue-700 hover:text-blue-800 underline">Luftdruckverlust-Rechner</a> erledigt das in einem Klick. Eine Schritt-für-Schritt-Durchrechnung finden Sie im <a href="/de/blog/how-to-calculate-air-pressure-loss/" class="text-blue-700 hover:text-blue-800 underline">Luftdruckverlust-berechnen-Tutorial</a>, und warum &bdquo;Druckverlust&ldquo; und &bdquo;Druckabfall&ldquo; in Lieferantenkatalogen synonym verwendet werden, erklärt der <a href="/de/blog/air-pressure-loss-vs-pressure-drop/" class="text-blue-700 hover:text-blue-800 underline">Begriffsartikel</a>.
</p>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	<a href="/de/blog/" class="text-blue-700 hover:text-blue-800 underline">&larr; Zurück zu allen Artikeln</a>
</p>', 'Was ist Druckverlust? Praxisleitfaden für industrielle Absaugung und Lüftungstechnik', 'Ein technischer Leitfaden zu Druckverlust in industriellen Absaug- und Lüftungssystemen: Ursachen, Messung und wie selbstreinigende Filtration den Druckverlust dauerhaft niedrig hält.', 'publish', 'closed', 'open', '', 'what-is-air-pressure-loss', '', '', '2026-08-31 12:00:00', '2026-08-31 12:00:00', '', '0', '', '0', 'blog_post', '', '0'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `wp_posts` WHERE `post_name` = 'what-is-air-pressure-loss' AND `post_type` = 'blog_post');

INSERT INTO `wp_postmeta` (`post_id`, `meta_key`, `meta_value`)
SELECT p.ID, 'emifree_language', 'de'
FROM `wp_posts` p
WHERE p.`post_name` = 'what-is-air-pressure-loss' AND p.`post_type` = 'blog_post'
  AND NOT EXISTS (SELECT 1 FROM `wp_postmeta` m WHERE m.`post_id` = p.ID AND m.`meta_key` = 'emifree_language');

INSERT INTO `wp_postmeta` (`post_id`, `meta_key`, `meta_value`)
SELECT p.ID, 'emifree_category', 'Technischer Leitfaden'
FROM `wp_posts` p
WHERE p.`post_name` = 'what-is-air-pressure-loss' AND p.`post_type` = 'blog_post'
  AND NOT EXISTS (SELECT 1 FROM `wp_postmeta` m WHERE m.`post_id` = p.ID AND m.`meta_key` = 'emifree_category');

INSERT INTO `wp_postmeta` (`post_id`, `meta_key`, `meta_value`)
SELECT p.ID, 'emifree_read_time', 'ca. 6 Min.'
FROM `wp_posts` p
WHERE p.`post_name` = 'what-is-air-pressure-loss' AND p.`post_type` = 'blog_post'
  AND NOT EXISTS (SELECT 1 FROM `wp_postmeta` m WHERE m.`post_id` = p.ID AND m.`meta_key` = 'emifree_read_time');

INSERT INTO `wp_postmeta` (`post_id`, `meta_key`, `meta_value`)
SELECT p.ID, 'emifree_author', 'Victoria Pedroza'
FROM `wp_posts` p
WHERE p.`post_name` = 'what-is-air-pressure-loss' AND p.`post_type` = 'blog_post'
  AND NOT EXISTS (SELECT 1 FROM `wp_postmeta` m WHERE m.`post_id` = p.ID AND m.`meta_key` = 'emifree_author');

INSERT INTO `wp_postmeta` (`post_id`, `meta_key`, `meta_value`)
SELECT p.ID, 'emifree_author_role', 'Produktmanagerin, Emifree GmbH'
FROM `wp_posts` p
WHERE p.`post_name` = 'what-is-air-pressure-loss' AND p.`post_type` = 'blog_post'
  AND NOT EXISTS (SELECT 1 FROM `wp_postmeta` m WHERE m.`post_id` = p.ID AND m.`meta_key` = 'emifree_author_role');

INSERT INTO `wp_postmeta` (`post_id`, `meta_key`, `meta_value`)
SELECT p.ID, 'emifree_formatted_date', '25. August 2026'
FROM `wp_posts` p
WHERE p.`post_name` = 'what-is-air-pressure-loss' AND p.`post_type` = 'blog_post'
  AND NOT EXISTS (SELECT 1 FROM `wp_postmeta` m WHERE m.`post_id` = p.ID AND m.`meta_key` = 'emifree_formatted_date');

INSERT INTO `wp_postmeta` (`post_id`, `meta_key`, `meta_value`)
SELECT p.ID, 'emifree_hero_image_legacy', 'Air_pressure_loss_guide_.jpeg'
FROM `wp_posts` p
WHERE p.`post_name` = 'what-is-air-pressure-loss' AND p.`post_type` = 'blog_post'
  AND NOT EXISTS (SELECT 1 FROM `wp_postmeta` m WHERE m.`post_id` = p.ID AND m.`meta_key` = 'emifree_hero_image_legacy');

-- ---------------------------------------------------------------------
-- how-to-calculate-air-pressure-loss
-- ---------------------------------------------------------------------
INSERT INTO `wp_posts` (`post_author`, `post_date`, `post_date_gmt`, `post_content`, `post_title`, `post_excerpt`, `post_status`, `comment_status`, `ping_status`, `post_password`, `post_name`, `to_ping`, `pinged`, `post_modified`, `post_modified_gmt`, `post_content_filtered`, `post_parent`, `guid`, `menu_order`, `post_type`, `post_mime_type`, `comment_count`)
SELECT '1', '2026-08-25 12:00:00', '2026-08-25 12:00:00', '<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Dieser Artikel rechnet eine echte <strong>Luftdruckverlust-Berechnung</strong> für eine industrielle Ölnebel-Absaugung durch: 1.700 m&sup3;/h durch 8 m verzinktes 200-mm-Rohr, zwei 90&deg;-Bögen, ein T-Stück und ein Reduzierstück auf 160 mm. Wir verwenden die Darcy&ndash;Weisbach + K-Faktor-Methode aus dem <a href="/de/blog/what-is-air-pressure-loss/" class="text-blue-700 hover:text-blue-800 underline">Was ist Luftdruckverlust?</a>-Pillar-Artikel, wenden die 1,15-Ölnebel-Korrektur an und addieren die 2&times;-Ventilator-Sicherheitsmarge. Unten finden Sie das Ergebnis, oder Sie verwenden direkt unseren kostenlosen <a href="/de/luftdruckverlust-rechner/" class="text-blue-700 hover:text-blue-800 underline">Luftdruckverlust-Rechner</a>.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Schritt 1 &mdash; Eingaben</h2>
<div class="bg-slate-50 border border-slate-200 rounded-lg p-6 mb-6">
	<ul class="space-y-2 text-base text-zinc-800">
		<li><strong>Luftstrom:</strong> Q = 1.700 m&sup3;/h = 0,472 m&sup3;/s</li>
		<li><strong>Kanalmaterial:</strong> verzinkter Stahl (Rauigkeit &epsilon; = 0,15 mm)</li>
		<li><strong>Anwendung:</strong> Ölnebel (Korrekturfaktor K<sub>app</sub> = 1,15)</li>
		<li><strong>Luftdaten:</strong> &rho; = 1,2 kg/m&sup3;, &mu; = 1,81&times;10&#8315;&#8308; Pa&middot;s (20&nbsp;&deg;C, Meereshöhe)</li>
	</ul>
</div>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Schritt 2 &mdash; Abschnitt A: 200 mm gerader Kanal</h2>
<div class="bg-slate-50 border border-slate-200 rounded-lg p-6 mb-6 font-mono text-base text-zinc-800">
	<p>D = 0,200 m &middot; A = &pi;&middot;D&sup2;/4 = 0,0314 m&sup2;</p>
	<p>V = Q/A = 0,472 / 0,0314 = 15,0 m/s</p>
	<p>Re = &rho;&middot;V&middot;D/&mu; = 1,2 &middot; 15,0 &middot; 0,200 / 1,81&times;10&#8315;&#8308; = 199.000</p>
	<p>f (Swamee&ndash;Jain) = 0,0206</p>
	<p>L = 8 m &rArr; &Delta;P<sub>f</sub> = 0,0206 &middot; (8/0,2) &middot; 0,5 &middot; 1,2 &middot; 15,0&sup2; = <strong>111 Pa</strong></p>
</div>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Schritt 3 &mdash; Formstücke in Abschnitt A</h2>
<div class="bg-slate-50 border border-slate-200 rounded-lg p-6 mb-6">
	<table class="w-full text-left text-base text-zinc-800">
		<thead>
			<tr class="border-b border-slate-300">
				<th class="py-2 pr-4 font-semibold">Formstück</th>
				<th class="py-2 pr-4 font-semibold">K-Faktor</th>
				<th class="py-2 pr-4 font-semibold">&Delta;P<sub>m</sub> = K&middot;½&middot;&rho;&middot;V&sup2;</th>
			</tr>
		</thead>
		<tbody>
			<tr class="border-b border-slate-200"><td class="py-2 pr-4">90&deg;-Bogen (tiefgezogen, r/D = 1,5)</td><td class="py-2 pr-4 font-mono">0,18</td><td class="py-2 pr-4 font-mono">24,3 Pa</td></tr>
			<tr class="border-b border-slate-200"><td class="py-2 pr-4">90&deg;-Bogen (tiefgezogen, r/D = 1,5)</td><td class="py-2 pr-4 font-mono">0,18</td><td class="py-2 pr-4 font-mono">24,3 Pa</td></tr>
			<tr><td class="py-2 pr-4">T-Stück (Durchgang)</td><td class="py-2 pr-4 font-mono">1,20</td><td class="py-2 pr-4 font-mono">162,0 Pa</td></tr>
		</tbody>
	</table>
</div>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Zwischensumme Abschnitt A: 111 + 24,3 + 24,3 + 162,0 = <strong>321,6 Pa</strong>.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Schritt 4 &mdash; Abschnitt B: 160 mm nach dem Reduzierstück</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Das Reduzierstück hat K = 0,10. Neue Geschwindigkeit V = 0,472 / (&pi;&middot;0,16&sup2;/4) = 23,4 m/s. Wir nehmen 2 m gerades 160-mm-Rohr am Ausgang für den Filteranschluss an.
</p>
<div class="bg-slate-50 border border-slate-200 rounded-lg p-6 mb-6 font-mono text-base text-zinc-800">
	<p>Re = 1,2 &middot; 23,4 &middot; 0,160 / 1,81&times;10&#8315;&#8308; = 248.000</p>
	<p>f (Swamee&ndash;Jain) = 0,0196</p>
	<p>Reibung: &Delta;P<sub>f</sub> = 0,0196 &middot; (2/0,16) &middot; 0,5 &middot; 1,2 &middot; 23,4&sup2; = <strong>40,2 Pa</strong></p>
	<p>Reduzierstück K-Verlust: &Delta;P<sub>m</sub> = 0,10 &middot; 0,5 &middot; 1,2 &middot; 23,4&sup2; = <strong>32,9 Pa</strong></p>
</div>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Schritt 5 &mdash; Ölnebel-Korrektur anwenden</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Rohtotal: 321,6 + 40,2 + 32,9 = 394,7 Pa. Mit K<sub>app</sub> = 1,15 für Ölnebel (berücksichtigt die Reibung des Flüssigkeitsfilms an der Rohrwand): <strong>&Delta;P<sub>gesamt</sub> = 453,9 Pa</strong>.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Schritt 6 &mdash; Ventilator-Empfehlung</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Branchenüblich ist eine 2&times;-Sicherheitsmarge: Ventilator-Statikdruck = 2 &middot; 453,9 = <strong>~910 Pa</strong> bei 1.700 m&sup3;/h. Den Filterpatronen-Druckverlust addieren Sie oben drauf (typisch 500&ndash;1.500 Pa bei einer Ölnebel-Filterpatrone) &mdash; das ergibt die Gesamt-Ventilatorleistung. Eine reale Auslegung hier wäre also 1.500 Pa bei 1.700 m&sup3;/h &mdash; eine gängige Größe für eine einzelne CNC-Zelle.
</p>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Wollen Sie eigene Werte eingeben? Der kostenlose <a href="/de/luftdruckverlust-rechner/" class="text-blue-700 hover:text-blue-800 underline">Luftdruckverlust-Rechner</a> erledigt alle sechs Schritte automatisch. Die theoretische Grundlage finden Sie im <a href="/de/blog/what-is-air-pressure-loss/" class="text-blue-700 hover:text-blue-800 underline">Was ist Luftdruckverlust?</a>-Pillar-Artikel.
</p>', 'Luftdruckverlust im Kanal berechnen: Ausführliches Rechenbeispiel mit Darcy-Weisbach', 'Schritt-für-Schritt-Rechenbeispiel für den Luftdruckverlust eines 1.700 m³/h-Stahlkanalstrangs mit zwei 90°-Bögen, T-Stück und Reduzierstück, nach Darcy-Weisbach + ASHRAE K-Faktoren.', 'publish', 'closed', 'open', '', 'how-to-calculate-air-pressure-loss', '', '', '2026-09-01 12:45:00', '2026-09-01 12:45:00', '', '0', '', '0', 'blog_post', '', '0'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `wp_posts` WHERE `post_name` = 'how-to-calculate-air-pressure-loss' AND `post_type` = 'blog_post');

INSERT INTO `wp_postmeta` (`post_id`, `meta_key`, `meta_value`)
SELECT p.ID, 'emifree_language', 'de'
FROM `wp_posts` p
WHERE p.`post_name` = 'how-to-calculate-air-pressure-loss' AND p.`post_type` = 'blog_post'
  AND NOT EXISTS (SELECT 1 FROM `wp_postmeta` m WHERE m.`post_id` = p.ID AND m.`meta_key` = 'emifree_language');

INSERT INTO `wp_postmeta` (`post_id`, `meta_key`, `meta_value`)
SELECT p.ID, 'emifree_category', 'Rechentutorial'
FROM `wp_posts` p
WHERE p.`post_name` = 'how-to-calculate-air-pressure-loss' AND p.`post_type` = 'blog_post'
  AND NOT EXISTS (SELECT 1 FROM `wp_postmeta` m WHERE m.`post_id` = p.ID AND m.`meta_key` = 'emifree_category');

INSERT INTO `wp_postmeta` (`post_id`, `meta_key`, `meta_value`)
SELECT p.ID, 'emifree_read_time', '6 Min. Lesezeit'
FROM `wp_posts` p
WHERE p.`post_name` = 'how-to-calculate-air-pressure-loss' AND p.`post_type` = 'blog_post'
  AND NOT EXISTS (SELECT 1 FROM `wp_postmeta` m WHERE m.`post_id` = p.ID AND m.`meta_key` = 'emifree_read_time');

INSERT INTO `wp_postmeta` (`post_id`, `meta_key`, `meta_value`)
SELECT p.ID, 'emifree_author', 'Victoria Pedroza'
FROM `wp_posts` p
WHERE p.`post_name` = 'how-to-calculate-air-pressure-loss' AND p.`post_type` = 'blog_post'
  AND NOT EXISTS (SELECT 1 FROM `wp_postmeta` m WHERE m.`post_id` = p.ID AND m.`meta_key` = 'emifree_author');

INSERT INTO `wp_postmeta` (`post_id`, `meta_key`, `meta_value`)
SELECT p.ID, 'emifree_author_role', 'Produktmanagerin, Emifree GmbH'
FROM `wp_posts` p
WHERE p.`post_name` = 'how-to-calculate-air-pressure-loss' AND p.`post_type` = 'blog_post'
  AND NOT EXISTS (SELECT 1 FROM `wp_postmeta` m WHERE m.`post_id` = p.ID AND m.`meta_key` = 'emifree_author_role');

INSERT INTO `wp_postmeta` (`post_id`, `meta_key`, `meta_value`)
SELECT p.ID, 'emifree_formatted_date', '25. August 2026'
FROM `wp_posts` p
WHERE p.`post_name` = 'how-to-calculate-air-pressure-loss' AND p.`post_type` = 'blog_post'
  AND NOT EXISTS (SELECT 1 FROM `wp_postmeta` m WHERE m.`post_id` = p.ID AND m.`meta_key` = 'emifree_formatted_date');

INSERT INTO `wp_postmeta` (`post_id`, `meta_key`, `meta_value`)
SELECT p.ID, 'emifree_hero_image_legacy', 'Calculating_air_pressure_loss_duct_.jpeg'
FROM `wp_posts` p
WHERE p.`post_name` = 'how-to-calculate-air-pressure-loss' AND p.`post_type` = 'blog_post'
  AND NOT EXISTS (SELECT 1 FROM `wp_postmeta` m WHERE m.`post_id` = p.ID AND m.`meta_key` = 'emifree_hero_image_legacy');

-- ---------------------------------------------------------------------
-- air-pressure-loss-vs-pressure-drop
-- ---------------------------------------------------------------------
INSERT INTO `wp_posts` (`post_author`, `post_date`, `post_date_gmt`, `post_content`, `post_title`, `post_excerpt`, `post_status`, `comment_status`, `ping_status`, `post_password`, `post_name`, `to_ping`, `pinged`, `post_modified`, `post_modified_gmt`, `post_content_filtered`, `post_parent`, `guid`, `menu_order`, `post_type`, `post_mime_type`, `comment_count`)
SELECT '1', '2026-08-25 12:00:00', '2026-08-25 12:00:00', '<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	<strong>Kurzantwort:</strong> Luftdruckverlust und Druckabfall bezeichnen dieselbe physikalische Größe &ndash; eine Verringerung des statischen Drucks, angegeben in Pascal (Pa) oder Zoll Wassersäule (in. wg). Wer eine deutsche VDI-3802-Tabelle mit einem ASHRAE-Fundamentals-Handbuch abgleicht und dabei ins Stolpern gerät, stößt fast immer auf ein terminologisches, nicht auf ein physikalisches Problem.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Woher stammen die beiden Begriffe?</h2>
<div class="bg-slate-50 border border-slate-200 rounded-lg p-6 mb-6">
	<table class="w-full text-left text-base text-zinc-800">
		<thead>
			<tr class="border-b border-slate-300">
				<th class="py-2 pr-4 font-semibold">Begriff</th>
				<th class="py-2 pr-4 font-semibold">Herkunft</th>
				<th class="py-2 font-semibold">Wo er verwendet wird</th>
			</tr>
		</thead>
		<tbody>
			<tr class="border-b border-slate-200"><td class="py-2 pr-4">Druckabfall</td><td class="py-2 pr-4">Englisch / ASHRAE</td><td class="py-2">ASHRAE Fundamentals, US-amerikanische Herstellerkataloge, OEM-Ventilatorkennlinien</td></tr>
			<tr><td class="py-2 pr-4">Druckverlust</td><td class="py-2 pr-4">Englisch (Installateur-Sprachgebrauch / europäische Industrie)</td><td class="py-2">HVAC-Installationsunterlagen, Kanalbau-Spezifikationen, europäische Industriekataloge</td></tr>
		</tbody>
	</table>
</div>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Beide Begriffe beschreiben denselben Sachverhalt: &Delta;P &ndash; die Druckdifferenz zwischen zwei Punkten eines Kanalabschnitts. Symbol, Einheit und die zugrunde liegende Gleichung (Darcy-Weisbach-Gleichung in Verbindung mit dem K-Faktor) sind identisch.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Und was ist mit &bdquo;statischem Druckverlust&ldquo;?</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	&bdquo;Statischer Druckverlust&ldquo; bezeichnet erneut dieselbe Größe, lediglich um ein präzisierendes Wort ergänzt. In einem durchströmten Kanal setzt sich der Gesamtdruck aus dem statischen Druck (dem Potenzial, Luft zu fördern) und dem Geschwindigkeitsdruck (½&middot;&rho;&middot;V&sup2;, der kinetischen Energie der strömenden Luft) zusammen. Der Druckabfall betrifft dabei den statischen Druck, da die Strömungsgeschwindigkeit innerhalb eines gleichbleibenden Kanalquerschnitts näherungsweise konstant bleibt. Der fachlich präzisere Begriff lautet daher &bdquo;statischer Druckverlust&ldquo; &ndash; in der Praxis werden &bdquo;Druckabfall&ldquo; und &bdquo;Druckverlust&ldquo; jedoch in nahezu jedem Katalog synonym verwendet.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Spielt es für den Rechner eine Rolle, welchen Begriff ich verwende?</h2>
<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Nein. Der kostenlose <a href="/de/luftdruckverlust-rechner/" class="text-blue-700 hover:text-blue-800 underline">Luftdruckverlust-Rechner</a> verwendet dasselbe Berechnungsmodell nach Darcy-Weisbach mit K-Faktor &ndash; unabhängig davon, ob das Ergebnis als Druckverlust, Druckabfall oder statischer Druckverlust bezeichnet wird. Relevant sind ausschließlich folgende Eingabegrößen: Luftvolumenstrom (m³/h), Kanaldurchmesser (mm), gerade Kanallänge (m), Art der Formstücke, Werkstoff (verzinkter Stahl, Aluminium, Schwarzstahl) sowie Anwendungsbereich (Lüftungs- und Klimatechnik, Ölnebelabsaugung, Staubabsaugung). Aus diesen Angaben ergibt sich der statische Druckverlust in Pa.
</p>

<h2 class="text-2xl font-bold text-zinc-900 mt-10 mb-4">Gebräuchliche Synonyme</h2>
<ul class="list-disc pl-6 space-y-2 text-lg text-zinc-700 leading-relaxed mb-6">
	<li><strong>Druckabfall</strong> (ASHRAE, US-amerikanisches Englisch)</li>
	<li><strong>Druckverlust</strong> (Installateur-Sprachgebrauch / europäisches Englisch)</li>
	<li><strong>Statischer Druckverlust</strong> (präzise Bezeichnung)</li>
	<li><strong>&Delta;P</strong> (technische Kurzschreibweise)</li>
	<li><strong>Gesamtdruckverlust</strong> (gesamter Kanalabschnitt inklusive Formstücke)</li>
	<li><strong>Reibungsverlust</strong> (ausschließlich reibungsbedingter Anteil, ohne Formstücke)</li>
</ul>

<p class="text-lg text-zinc-700 leading-relaxed mb-6">
	Sie möchten die vollständige Berechnung nachvollziehen? Lesen Sie den Grundlagenartikel <a href="/de/blog/what-is-air-pressure-loss/" class="text-blue-700 hover:text-blue-800 underline">Was ist Luftdruckverlust?</a> für die Herleitung der Formel, oder das durchgerechnete Beispiel <a href="/de/blog/how-to-calculate-air-pressure-loss/" class="text-blue-700 hover:text-blue-800 underline">Luftdruckverlust berechnen &ndash; Schritt für Schritt</a> für eine numerische Anleitung.
</p>', 'Luftdruckverlust vs. Druckabfall: Ist das dasselbe?', 'Luftdruckverlust (auch Druckabfall, statischer Druckverlust oder ΔP) ist die Abnahme des statischen Drucks beim Strömen durch Kanäle, Formstücke und Filter, Druckabfall und Druckverlust bezeichnen exakt dieselbe Größe.', 'publish', 'closed', 'open', '', 'air-pressure-loss-vs-pressure-drop', '', '', '2026-09-01 12:00:00', '2026-09-01 12:00:00', '', '0', '', '0', 'blog_post', '', '0'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `wp_posts` WHERE `post_name` = 'air-pressure-loss-vs-pressure-drop' AND `post_type` = 'blog_post');

INSERT INTO `wp_postmeta` (`post_id`, `meta_key`, `meta_value`)
SELECT p.ID, 'emifree_language', 'de'
FROM `wp_posts` p
WHERE p.`post_name` = 'air-pressure-loss-vs-pressure-drop' AND p.`post_type` = 'blog_post'
  AND NOT EXISTS (SELECT 1 FROM `wp_postmeta` m WHERE m.`post_id` = p.ID AND m.`meta_key` = 'emifree_language');

INSERT INTO `wp_postmeta` (`post_id`, `meta_key`, `meta_value`)
SELECT p.ID, 'emifree_category', 'Technische Referenz'
FROM `wp_posts` p
WHERE p.`post_name` = 'air-pressure-loss-vs-pressure-drop' AND p.`post_type` = 'blog_post'
  AND NOT EXISTS (SELECT 1 FROM `wp_postmeta` m WHERE m.`post_id` = p.ID AND m.`meta_key` = 'emifree_category');

INSERT INTO `wp_postmeta` (`post_id`, `meta_key`, `meta_value`)
SELECT p.ID, 'emifree_read_time', '5 Min. Lesezeit'
FROM `wp_posts` p
WHERE p.`post_name` = 'air-pressure-loss-vs-pressure-drop' AND p.`post_type` = 'blog_post'
  AND NOT EXISTS (SELECT 1 FROM `wp_postmeta` m WHERE m.`post_id` = p.ID AND m.`meta_key` = 'emifree_read_time');

INSERT INTO `wp_postmeta` (`post_id`, `meta_key`, `meta_value`)
SELECT p.ID, 'emifree_author', 'Victoria Pedroza'
FROM `wp_posts` p
WHERE p.`post_name` = 'air-pressure-loss-vs-pressure-drop' AND p.`post_type` = 'blog_post'
  AND NOT EXISTS (SELECT 1 FROM `wp_postmeta` m WHERE m.`post_id` = p.ID AND m.`meta_key` = 'emifree_author');

INSERT INTO `wp_postmeta` (`post_id`, `meta_key`, `meta_value`)
SELECT p.ID, 'emifree_author_role', 'Produktmanagerin, Emifree GmbH'
FROM `wp_posts` p
WHERE p.`post_name` = 'air-pressure-loss-vs-pressure-drop' AND p.`post_type` = 'blog_post'
  AND NOT EXISTS (SELECT 1 FROM `wp_postmeta` m WHERE m.`post_id` = p.ID AND m.`meta_key` = 'emifree_author_role');

INSERT INTO `wp_postmeta` (`post_id`, `meta_key`, `meta_value`)
SELECT p.ID, 'emifree_formatted_date', '25. August 2026'
FROM `wp_posts` p
WHERE p.`post_name` = 'air-pressure-loss-vs-pressure-drop' AND p.`post_type` = 'blog_post'
  AND NOT EXISTS (SELECT 1 FROM `wp_postmeta` m WHERE m.`post_id` = p.ID AND m.`meta_key` = 'emifree_formatted_date');

INSERT INTO `wp_postmeta` (`post_id`, `meta_key`, `meta_value`)
SELECT p.ID, 'emifree_hero_image_legacy', 'Air_pressure_loss_versus_drop_202608251416.jpeg'
FROM `wp_posts` p
WHERE p.`post_name` = 'air-pressure-loss-vs-pressure-drop' AND p.`post_type` = 'blog_post'
  AND NOT EXISTS (SELECT 1 FROM `wp_postmeta` m WHERE m.`post_id` = p.ID AND m.`meta_key` = 'emifree_hero_image_legacy');

COMMIT;
