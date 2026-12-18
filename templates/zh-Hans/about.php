<div class="about">
<h2>关于 W3C 国际化检查器</h2>
<p>从一开始就考虑国际化，日后要让网页适应不同语言时，就能省去许多麻烦。检查器也能帮你发现已经影响网页使用的问题，例如字符编码错误，或类名和 ID 未经过 Unicode 规范化。</p>

<h3 id="TableOfContents">目录</h3>
<div id="toc" class="toc">
	<ol>
		<li><a href="#about">关于本服务</a></li>
		<li><a href="#others">参考资料和其他资源</a></li>
		<li><a href="#credits">致谢</a></li>
	</ol>
</div>

<h3 id="about">关于本服务</h3>
<div class="bd compact">
	<p><a href="<?php echo Conf::get('base_uri') ?>?lang=zh-Hans">W3C 国际化检查器</a>是万维网联盟（W3C）提供的免费服务。检查结果分为两部分。</p>
	<ul style="margin-left:3em;">
		<li>信息表汇总网页的主要国际化设置，包括字符编码、语言声明和文本方向。</li>
		<li>检查报告列出错误、警告和改进建议，并提供相关资料的链接。</li>
	</ul>
	<p>检查器同时分析网页标记和 HTTP 标头，方便你排查问题。对于以 <code>text/html</code> 发送的网页，检查器会根据现代浏览器实际处理 HTML 的方式给出建议，不局限于某一版标准。对于以 <code>application/xhtml+xml</code> 发送的文档，检查器会根据 XML 的处理规则给出字符编码和语言声明方面的建议。</p>
	<p>你可以查看<a href="https://www.w3.org/International/quicktips/doc/checker.en.php" hreflang="en">当前的检查项目</a>。如果发现错误或需要新功能，请在 <a href="https://github.com/w3c/i18n-checker/issues">GitHub 上反馈</a>。</p>
	<p>本软件遵循《<a href="https://www.w3.org/Consortium/Legal/2015/copyright-software-and-document">W3C 软件和文档声明及许可证</a>》。源代码可在 <a href="https://github.com/w3c/i18n-checker">GitHub</a> 上获取。</p>
</div>

<h3 id="others">参考资料和其他资源</h3>
<h4>延伸阅读</h4>
<ul class="bd compact">
	<li>W3C 国际化活动的<a href="https://www.w3.org/International/i18n-drafts/techniques/authoring-html.en.html" hreflang="en">技术索引</a>按任务整理了相关建议和实用资源。检查报告也会链接到这份索引。</li>
	<li>《<a href="https://www.w3.org/International/quicktips/">网页国际化小贴士</a>》概述了网页国际化设计的要点。</li>
	<li>你可以通过<a href="https://www.w3.org/International/">国际化活动首页</a>、<a href="https://www.w3.org/International/log/description">RSS 订阅源</a>或 Twitter 上的 <a href="https://www.twitter.com/webi18n">@webi18n</a> 了解最新动态。</li>
</ul>
<h4>相关活动</h4>
<ul class="bd compact">
	<li><a href="https://www.w3.org/International/">W3C 国际化活动</a>与 W3C 各工作组及其他组织合作，让使用不同语言和文字、来自不同文化背景的人都能使用 Web 技术。活动网站还提供 Web 国际化方面的文章和其他资料。</li>
	<li><a href="https://www.w3.org/International/ig/">国际化兴趣组</a>通过公开邮件列表支持国际化工作组的工作。任何人都可以加入邮件列表，参与讨论。</li>
</ul>
<h4>在线工具和其他验证器</h4>
<div class="bd compact">
	<p>W3C 的<a href="https://www.w3.org/International/">国际化活动网站</a>列出了多种<a href="https://www.w3.org/International/tools/">国际化工具</a>。</p>
	<p>你还可以在 W3C 的<a href="https://www.w3.org/QA/Tools/">质量保证工具箱</a>中找到检查 HTML、XHTML、CSS、RDF、P3P 等文档和查找网页失效链接的工具。</p>
	<p>W3C 也托管了其他<a href="https://www.w3.org/Status">开源软件项目</a>。</p>
</div>
<h3 id="credits">致谢</h3>
<div class="bd compact">
	<p>R. Ishida 在 W3C 负责维护本检查器。Thomas Gambet 协助开发了检查器的基础代码。</p>
</div>
</div>
