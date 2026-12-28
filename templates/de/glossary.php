<div class="about" id="glossary">
<h2>Glossar</h2>
<p>Diese Seite erklärt einige der Begriffe, die der Checker verwendet.</p>
<dl>
<dt id="directionalControl">Steuerzeichen für die Schreibrichtung</dt>
<dd>
	<p>Zeichen, die im Text stehen und zusammen mit dem Unicode-Bidi-Algorithmus steuern, in welcher Richtung Text angezeigt wird. Mit ihnen lässt sich die Grundrichtung von Text in Schriften wie Arabisch, Hebräisch und Thaana festlegen.</p>
	<p>Die meisten dieser Zeichen werden paarweise verwendet, wie die folgende Tabelle zeigt.</p>
	<table>
		<tr><th>Startzeichen</th><th>Endzeichen</th><th>Erklärung</th></tr>
		<tr><td>RLE/LRE</td><td>PDF</td><td>Legt die Grundrichtung der Zeichen zwischen Start- und Endzeichen auf rechts nach links (RLE) oder links nach rechts (LRE) fest.</td></tr>
		<tr><td>RLI/LRI</td><td>PDI</td><td>Wie oben, isoliert die Zeichenfolge aber vom umgebenden Text, um Übergreifeffekte zu vermeiden.</td></tr>
		<tr><td>FSI</td><td>PDI</td><td>Wie oben, bestimmt die Grundrichtung aber anhand des ersten stark gerichteten Zeichens in der eingeschlossenen Zeichenfolge.</td></tr>
		<tr><td>RLO/LRO</td><td>PDF</td><td>Bewirkt, dass die Zeichen in derselben Reihenfolge wie im Speicher angezeigt werden (also ohne Wirkung des Bidi-Algorithmus), entweder von rechts nach links (RLO) oder von links nach rechts (LRO).</td></tr>
		<tr><td>RLM/LRM</td><td>–</td><td>Stark gerichtete Zeichen (nicht paarweise verwendet).</td></tr>
	</table>
	<p>Weitere Informationen zur Funktionsweise dieser Zeichen finden Sie unter <a href="https://www.w3.org/International/articles/inline-bidi-markup/uba-basics">Grundlagen des Unicode-Bidi-Algorithmus</a> und <a href="https://www.w3.org/International/questions/qa-bidi-unicode-controls">Unicode-Steuerzeichen für Bidi-Text verwenden</a>.</p>
</dd>
<dt id="characterEscape">Zeichen-Escape</dt>
<dd>
	<p>Mit einem <dfn>Zeichen-Escape</dfn> können Sie jedes Unicode-Zeichen im Markup ausschließlich mit ASCII-Zeichen darstellen. Das ist besonders nützlich für unsichtbare oder leicht zu verwechselnde Zeichen wie Richtungssteuerzeichen oder geschützte Leerzeichen.</p>
	<p>HTML unterscheidet drei Arten von Escapes. Die Zahlen stehen für Unicode-Code-Punkte.</p>
	<table>
		<tr><th>Name</th><th>Format</th><th>Beispiel</th></tr>
		<tr><td>Hexadezimale numerische Zeichenreferenz</td><td>&amp;#x…;</td><td><code>&lt;p&gt;Vive la France&amp;#xA0;!&lt;/p&gt;</code></td></tr>
		<tr><td>Dezimale numerische Zeichenreferenz</td><td>&amp;#…;</td><td><code>&lt;p&gt;Vive la France&amp;#160;!&lt;/p&gt;</code></td></tr>
		<tr><td>Benannte Zeichenreferenz</td><td>&amp;…;</td><td><code>&lt;p&gt;Vive la France&amp;nbsp;!&lt;/p&gt;</code></td></tr>
	</table>
	<p>Weitere Informationen finden Sie unter <a href="https://www.w3.org/International/questions/qa-escapes">Zeichen-Escapes in Markup und CSS verwenden</a>.</p>
</dd>
<dt id="controlRanges">Bereiche C0 und C1</dt>
<dd>
	<p>Zwei Bereiche von Steuerzeichen, die aus älteren Codepages stammen.</p>
	<p>Der Bereich C0 steht am Anfang der Codepage und umfasst die folgenden Zeichen.</p>
	<table>
		<tr><th>Hex</th><th>0</th><th>1</th><th>2</th><th>3</th><th>4</th><th>5</th><th>6</th><th>7</th><th>8</th><th>9</th><th>A</th><th>B</th><th>C</th><th>D</th><th>E</th><th>F</th></tr>
		<tr><th>0</th><td>NUL</td><td>SOH</td><td>STX</td><td>ETX</td><td>EOT</td><td>ENQ</td><td>ACK</td><td>BEL</td><td>BS</td><td>HT</td><td>LF</td><td>VT</td><td>FF</td><td>CR</td><td>SO</td><td>SI</td></tr>
		<tr><th>1</th><td>DLE</td><td>DC1</td><td>DC2</td><td>DC3</td><td>DC4</td><td>NAK</td><td>SYN</td><td>ETB</td><td>CAN</td><td>EM</td><td>SUB</td><td>ESC</td><td>FS</td><td>GS</td><td>RS</td><td>US</td></tr>
	</table>
	<p>Darauf folgen die übrigen ASCII-Zeichen, dann der unten gezeigte Bereich C1 und danach weitere Zeichen. Ein Strich steht für Positionen, für die hier keine Abkürzung angegeben ist.</p>
	<table>
		<tr><th>Hex</th><th>0</th><th>1</th><th>2</th><th>3</th><th>4</th><th>5</th><th>6</th><th>7</th><th>8</th><th>9</th><th>A</th><th>B</th><th>C</th><th>D</th><th>E</th><th>F</th></tr>
		<tr><th>8</th><td>–</td><td>–</td><td>BPH</td><td>NBH</td><td>IND</td><td>NEL</td><td>SSA</td><td>ESA</td><td>HTS</td><td>HTJ</td><td>VTS</td><td>PLD</td><td>PLU</td><td>RI</td><td>SS2</td><td>SS3</td></tr>
		<tr><th>9</th><td>DCS</td><td>PU1</td><td>PU2</td><td>STS</td><td>CCH</td><td>MW</td><td>SPA</td><td>EPA</td><td>SOS</td><td>–</td><td>SCI</td><td>CSI</td><td>ST</td><td>OSC</td><td>PM</td><td>APC</td></tr>
	</table>
	<p>HTML verbietet die Verwendung dieser Zeichen mit Ausnahme der Leerraumzeichen HT, LF, FF und CR.</p>
	<p>Weitere Informationen zu diesen Zeichen finden Sie unter <a href="https://www.w3.org/International/questions/qa-controls">HTML, XHTML, XML und Steuerzeichen</a>.</p>
</dd>
</dl>
</div>