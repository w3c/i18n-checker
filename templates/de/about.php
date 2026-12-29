<div class="about">
<h2>Über den W3C-Internationalisierungschecker</h2>
<p>Wer Internationalisierung von Anfang an richtig umsetzt, spart viel Zeit und Mühe, falls Inhalte später einmal sprachabhängig verwendet werden sollen. Der Test deckt auch Probleme auf, die sich sofort auswirken können, etwa bei Zeichencodierungen oder bei nicht normalisierten Klassen- und ID-Namen.</p>

<h3 id="TableOfContents">Inhaltsverzeichnis</h3>
<div id="toc" class="toc">
	<ol>
		<li><a href="#about">Über diesen Dienst</a></li>
		<li><a href="#others">Referenzen und weitere Ressourcen</a></li>
		<li><a href="#credits">Mitwirkende</a></li>
	</ol>
</div>

<h3 id="about">Über diesen Dienst</h3>
<div class="bd compact">
	<p>Der <a href="<?php echo Conf::get('base_uri') ?>?lang=de">W3C-Internationalisierungschecker</a> ist ein kostenloser Dienst des <abbr title="World Wide Web Consortium">W3C</abbr>. Er bietet:</p>
	<ul style="margin-left:3em;">
		<li>eine Tabelle mit den wichtigsten internationalen Einstellungen einer Seite, etwa Zeichencodierung, Sprachdeklarationen und Schreibrichtung</li>
		<li>eine Liste mit Fehlern, Warnungen und hilfreichen Vorschlägen zur Seite, mit Verweisen auf weiterführende Ressourcen</li>
	</ul>
	<p>Die Berichte berücksichtigen sowohl das Markup als auch die HTTP-Header, was besonders bei der Fehlersuche nützlich sein kann. Die Empfehlungen richten sich danach, wie sich Ihre HTML-Seiten (also als <code class="kw" translate="no">text/html</code> ausgelieferte Dateien) in einem modernen Browser verhalten, statt die Seiten nur gegen eine bestimmte Version des Standards zu validieren. Bei Zeichencodierung und Sprachdeklaration sind die Empfehlungen auch auf Dateien abgestimmt, die als <code class="kw" translate="no">application/xhtml+xml</code> ausgeliefert werden.</p>
	<p>Bitte melden Sie Fehler und fehlende Funktionen <a href="https://github.com/w3c/i18n-checker/issues" hreflang="en">auf GitHub</a>. Es gibt auch eine <a href="https://www.w3.org/International/quicktips/doc/checker.en.php" hreflang="en">Liste der aktuellen Prüfungen</a>.</p>
	<p>Diese Software ist unter den Bedingungen der <a href="https://www.w3.org/Consortium/Legal/2015/copyright-software-and-document" hreflang="en"><span lang="en">W3C Software and Document Notice and License</span></a> lizenziert. Der Quellcode ist <a href="https://github.com/w3c/i18n-checker" hreflang="en">auf GitHub</a> verfügbar.</p>
</div>

<h3 id="others">Referenzen und weitere Ressourcen</h3>
<h4>Weiterführende Informationen</h4>
<ul class="bd compact">
	<li>Der <a href="https://www.w3.org/International/i18n-drafts/techniques/authoring-html.en.html" hreflang="en">Technikenindex</a> der Internationalisierungsaktivität des W3C verweist auf Empfehlungen und nützliche Ressourcen, geordnet nach Aufgaben. Die Berichte des Checkers verlinken auf diesen Index.</li>
	<li>Die <a href="https://www.w3.org/International/quicktips/">Kurztipps zur Internationalisierung für das Web</a> fassen die wichtigsten Konzepte des internationalen Webdesigns zusammen.</li>
	<li>Neuigkeiten zur Internationalisierungsaktivität finden Sie auf der <a href="https://www.w3.org/International/">Startseite</a>, in unseren <a href="https://www.w3.org/International/log/description">RSS-Feeds</a> und auf Twitter unter <a href="https://www.twitter.com/webi18n">@webi18n</a>.</li>
</ul>
<h4>Zugehörige Aktivitäten</h4>
<ul class="bd compact">
	<li>Die <a href="https://www.w3.org/International/">Internationalisierungsaktivität des W3C</a> arbeitet mit W3C-Arbeitsgruppen und anderen Organisationen zusammen, damit Webtechnologien für alle funktionieren, unabhängig von Sprache, Schrift und Kultur. Sie stellt auch Artikel und andere Ressourcen zur Internationalisierung im Web bereit.</li>
	<li>Die <a href="https://www.w3.org/International/ig/">Internationalization Interest Group</a> unterstützt über öffentliche Mailinglisten die Arbeit der Internationalisierungsarbeitsgruppen. Alle Interessierten können mitwirken, indem sie sich in die Mailingliste eintragen.</li>
</ul>
<h4>Onlinewerkzeuge und andere Validatoren</h4>
<div class="bd compact">
	<p>Neben diesem Checker bietet das W3C weitere Werkzeuge an, mit denen Sie unter anderem verschiedene Dokumenttypen (HTML, XHTML, CSS, RDF, P3P usw.) prüfen und defekte Links auf Ihren Webseiten finden können. Alle diese Werkzeuge sind in der <a href="https://www.w3.org/QA/Tools/"><abbr title="Quality Assurance" lang="en">QA</abbr>-Toolbox</a> des W3C aufgeführt.</p>
	<p>Das W3C hostet außerdem eine Reihe weiterer <a href="https://www.w3.org/Status">Open-Source-Softwareprojekte</a>.</p>
</div>
<h3 id="credits">Mitwirkende</h3>
<div class="bd compact">
	<p>R. Ishida betreut den Checker beim W3C. Die Codebasis entstand mit Unterstützung von Thomas Gambet.</p>
</div>
</div>