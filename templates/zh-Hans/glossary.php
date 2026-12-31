<div class="about" id="glossary">
<h2>术语表</h2>
<p>这里解释了检查器使用的部分术语。</p>
<dl>
<dt id="directionalControl">方向控制字符</dt>
<dd>
	<p>方向控制字符插在文本中，配合 Unicode 双向算法控制文本的显示方向。例如，在使用阿拉伯文、希伯来文或塔纳文的文本中，可以用这些字符设定一段文字的基本方向。</p>
	<p>大多数方向控制字符成对使用，见下表。</p>
	<div class="table-scroll" tabindex="0" role="region" aria-label="方向控制字符">
	<table>
		<tr><th>起始字符</th><th>结束字符</th><th>作用</th></tr>
		<tr><td>RLE / LRE</td><td>PDF</td><td>嵌入一段文字，将其基本方向设为从右到左（RLE）或从左到右（LRE）。</td></tr>
		<tr><td>RLI / LRI</td><td>PDI</td><td>将基本方向设为从右到左（RLI）或从左到右（LRI），并将这段文字与周围的文字隔离，避免彼此影响显示顺序。</td></tr>
		<tr><td>FSI</td><td>PDI</td><td>隔离一段文字，根据其中第一个强方向字符确定基本方向。</td></tr>
		<tr><td>RLO / LRO</td><td>PDF</td><td>覆盖字符本身的方向，强制按存储顺序从右到左（RLO）或从左到右（LRO）显示字符。</td></tr>
		<tr><td>RLM / LRM</td><td>无</td><td>分别表示从右到左和从左到右的强方向字符，单独使用。</td></tr>
	</table>
	</div>
	<p>详见《<a href="https://www.w3.org/International/articles/inline-bidi-markup/uba-basics">Unicode 双向算法基础</a>》和《<a href="https://www.w3.org/International/questions/qa-bidi-unicode-controls">如何在双向文本中使用 Unicode 控制字符</a>》。</p>
</dd>
<dt id="characterEscape">字符转义</dt>
<dd>
	<p>通过<dfn>字符转义</dfn>，你可以在标记中只用 ASCII 字符来表示 Unicode 字符。这种写法特别适合表示方向控制字符、不换行空格等看不见或难以区分的字符。</p>
	<p>HTML 中有三种字符引用。数字字符引用中的数值表示 Unicode 码位。下表用三种写法表示同一个不换行空格。</p>
	<div class="table-scroll" tabindex="0" role="region" aria-label="字符引用写法">
	<table>
		<tr><th>名称</th><th>格式</th><th>示例</th></tr>
		<tr><td>十六进制数字字符引用</td><td>&amp;#x…;</td><td><code>&lt;p&gt;Vive la France&amp;#xA0;!&lt;/p&gt;</code></td></tr>
		<tr><td>十进制数字字符引用</td><td>&amp;#…;</td><td><code>&lt;p&gt;Vive la France&amp;#160;!&lt;/p&gt;</code></td></tr>
		<tr><td>命名字符引用</td><td>&amp;…;</td><td><code>&lt;p&gt;Vive la France&amp;nbsp;!&lt;/p&gt;</code></td></tr>
	</table>
	</div>
	<p>详见《<a href="https://www.w3.org/International/questions/qa-escapes">在标记和 CSS 中使用字符转义</a>》。</p>
</dd>
<dt id="controlRanges">C0 和 C1 控制字符范围</dt>
<dd>
	<p>C0 和 C1 是源自早期代码页的两组控制字符。表中行首和列首的十六进制数字分别表示码位的高位和低位。例如，第 0 行、第 A 列的 LF 对应 U+000A。</p>
	<p>C0 位于 U+0000 至 U+001F。</p>
	<div class="table-scroll" tabindex="0" role="region" aria-label="C0 控制字符">
	<table>
		<tr><th>十六进制</th><th>0</th><th>1</th><th>2</th><th>3</th><th>4</th><th>5</th><th>6</th><th>7</th><th>8</th><th>9</th><th>A</th><th>B</th><th>C</th><th>D</th><th>E</th><th>F</th></tr>
		<tr><th>0</th><td>NUL</td><td>SOH</td><td>STX</td><td>ETX</td><td>EOT</td><td>ENQ</td><td>ACK</td><td>BEL</td><td>BS</td><td>HT</td><td>LF</td><td>VT</td><td>FF</td><td>CR</td><td>SO</td><td>SI</td></tr>
		<tr><th>1</th><td>DLE</td><td>DC1</td><td>DC2</td><td>DC3</td><td>DC4</td><td>NAK</td><td>SYN</td><td>ETB</td><td>CAN</td><td>EM</td><td>SUB</td><td>ESC</td><td>FS</td><td>GS</td><td>RS</td><td>US</td></tr>
	</table>
	</div>
	<p>C0 之后是其余的 ASCII 字符，接着是下表所示的 C1（U+0080 至 U+009F）。横线表示此处未列出缩写。</p>
	<div class="table-scroll" tabindex="0" role="region" aria-label="C1 控制字符">
	<table>
		<tr><th>十六进制</th><th>0</th><th>1</th><th>2</th><th>3</th><th>4</th><th>5</th><th>6</th><th>7</th><th>8</th><th>9</th><th>A</th><th>B</th><th>C</th><th>D</th><th>E</th><th>F</th></tr>
		<tr><th>8</th><td>—</td><td>—</td><td>BPH</td><td>NBH</td><td>IND</td><td>NEL</td><td>SSA</td><td>ESA</td><td>HTS</td><td>HTJ</td><td>VTS</td><td>PLD</td><td>PLU</td><td>RI</td><td>SS2</td><td>SS3</td></tr>
		<tr><th>9</th><td>DCS</td><td>PU1</td><td>PU2</td><td>STS</td><td>CCH</td><td>MW</td><td>SPA</td><td>EPA</td><td>SOS</td><td>—</td><td>SCI</td><td>CSI</td><td>ST</td><td>OSC</td><td>PM</td><td>APC</td></tr>
	</table>
	</div>
	<p>在这两个范围内，HTML 只允许使用制表符（HT）、换行符（LF）、换页符（FF）和回车符（CR）这四个空白字符。</p>
	<p>详见《<a href="https://www.w3.org/International/questions/qa-controls">HTML、XHTML、XML 和控制码</a>》。</p>
</dd>
</dl>
</div>
