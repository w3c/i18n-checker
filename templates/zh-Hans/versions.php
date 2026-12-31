<div class="about">
<h2>W3C 国际化检查器更新记录</h2>
<p>《<a href="https://www.w3.org/International/quicktips/doc/checker">国际化检查器报告</a>》列出了所有检查项目、报告消息和测试链接。点击下方新增或更新的检查项目，即可查看详情。</p>
<p>如果发现错误或需要新功能，请在 <a href="https://github.com/w3c/i18n-checker/issues">GitHub 上反馈</a>。详细的改动见 <a href="https://github.com/w3c/i18n-checker/commits/main">GitHub 提交记录</a>。</p>
<h3 id="v2-2-0">版本 2.2.0</h3>
<div class="bd compact">
	<p>命令行工具新增 <code translate="no">--batch</code> 选项，可<a href="https://github.com/w3c/i18n-checker#check-multiple-files" hreflang="en">一次检查多个文件和目录</a>。扫描目录时，可用 <code translate="no">--include</code> 和 <code translate="no">--exclude</code> 筛选文件。加上 <code translate="no">--json</code> 即可获取每个文件的检查结果和整批文件的统计信息。</p>
	<ul style="margin-left:3em;">
		<li>新增的 <a href="https://github.com/w3c/i18n-checker#github-actions" hreflang="en">GitHub Action</a> 可检查工作流生成的 HTML，在相应文件中标注问题，并在作业摘要中汇总检查结果。</li>
		<li>网页版检查器调整了简体中文和繁体中文段落中的字体和文字间距。</li>
	</ul>
</div>

<h3 id="v2-1-0">版本 2.1.0</h3>
<div class="bd compact">
	<p>新增的<a href="https://github.com/w3c/i18n-checker#command-line" hreflang="en">命令行工具</a>可从本地文件或标准输入读取 HTML 或 XHTML 文档。该工具可打包成单个 PHAR 文件，用 PHP 8 运行。使用 <code translate="no">--json</code> 可输出机器可读的检查结果，<code translate="no">--advice</code> 可显示修改建议，<code translate="no">--version</code> 可查看检查器版本。</p>
	<ul style="margin-left:3em;">
		<li>如果带有 <code translate="no">datetime</code> 属性的 <code translate="no">time</code> 元素显示的<a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_ambiguous_date">纯数字日期可能有歧义</a>，检查器会给出提示。例如，读者可能把 <code>03/04/2026</code> 理解为 2026 年 4 月 3 日，也可能理解为 3 月 4 日。</li>
		<li>对于<a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_rtl_layout">从右到左的布局</a>，检查器会指出哪些CSS声明（如 <code translate="no">margin-left: 1em</code>）可能需要随文本方向调整。</li>
		<li>语言标签列表现已包含 <code translate="no">hreflang</code> 属性的值。</li>
		<li>网页版检查器支持简体中文。若未在页脚选择语言，检查器会根据浏览器的语言偏好选择界面语言。</li>
		<li>网页版检查器现在可以接受域名、路径或查询字符串中含有非 ASCII 字符的网址。</li>
		<li>修复了类名和 ID 中以分解形式编码的韩文音节可能导致检查器崩溃的问题。</li>
		<li>网页版检查器现已支持PHP 8。开发者可分别为开发环境和生产环境构建Docker镜像。</li>
	</ul>
</div>

<h3 id="about">版本 2.0.3</h3>
<div class="bd compact">
	<p>从 2.0.3 版起，检查器着重检查网页在浏览器中的实际表现，不再逐项对照特定规范。通常，检查器假定浏览器使用符合 HTML5 规范的解析器处理网页。如果检测到网页以 XML 格式（如 <code>application/xhtml+xml</code>）发送，检查器会考虑 XML 在字符编码和语言声明方面的不同处理方式。</p>
	<p>本版新增了以下检查项目。</p>
	<ul style="margin-left:3em;">
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_charset_bom_diff_encoding"><?php _lang('rep_charset_bom_diff_encoding') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_charset_legacy"><?php _lang('rep_charset_legacy') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_charset_unknown"><?php _lang('rep_charset_unknown') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_lang_subtag_invalid"><?php _lang('rep_lang_subtag_invalid') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_lang_grandfathered"><?php _lang('rep_lang_grandfathered') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_lang_zhCNTW"><?php _lang('rep_lang_zhCNTW') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_lang_http_mismatch"><?php _lang('rep_lang_http_mismatch') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_control_escapes"><?php _lang('rep_markup_control_escapes') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_translate_incorrect"><?php _lang('rep_markup_translate_incorrect') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_align"><?php _lang('rep_markup_align') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_surrogate_escapes"><?php _lang('rep_markup_surrogate_escapes') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_dir_default"><?php _lang('rep_markup_dir_default') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_no_dir"><?php _lang('rep_markup_no_dir') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_css_direction"><?php _lang('rep_markup_css_direction') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_bdo_auto"><?php _lang('rep_markup_bdo_auto') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_bogus_dir_entities"><?php _lang('rep_markup_bogus_dir_entities') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_dir_control_codes"><?php _lang('rep_markup_dir_control_codes') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_dir_escapes"><?php _lang('rep_markup_dir_escapes') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_dir_unbalanced"><?php _lang('rep_markup_dir_unbalanced') ?></a></li>
	</ul>
	<p>以下检查项目的说明也已更新，主要反映 HTML5 发布后的新建议和上述检查方式的变化。</p>
	<ul style="margin-left:3em;">
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_charset_bom_found"><?php _lang('rep_charset_bom_found') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_charset_xml_decl_used"><?php _lang('rep_charset_xml_decl_used') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_charset_no_effective_charset"><?php _lang('rep_charset_no_effective_charset') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_charset_meta_ineffective"><?php _lang('rep_charset_meta_ineffective') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_charset_incorrect_use_meta"><?php _lang('rep_charset_incorrect_use_meta') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_charset_charset_attr"><?php _lang('rep_charset_charset_attr') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_charset_none"><?php _lang('rep_charset_none') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_lang_missing_html_attr"><?php _lang('rep_lang_missing_html_attr') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_lang_missing_xml_attr"><?php _lang('rep_lang_missing_xml_attr') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_lang_malformed_attr"><?php _lang('rep_lang_malformed_attr') ?></a></li>
		<li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_lang_content_lang_meta"><?php _lang('rep_lang_content_lang_meta') ?></a></li>
	</ul>
	<p>信息表中新增了以下几行。</p>
	<ul style="margin-left:3em;">
		<li>所有语言标签：列出网页使用的全部语言标签。点击任一标签，即可在语言子标签查询工具中查看各子标签是否有效、含义及使用建议。</li>
		<li>Unicode 控制字符：列出文档中的方向控制字符及其出现次数，按直接写入的字符、数字字符引用和命名字符引用分类。</li>
		<li>值得关注的属性：列出网页中常用于支持国际化的属性。</li>
		<li>值得关注的元素：列出网页中常用于支持国际化的元素。</li>
	</ul>
</div>
<p>本软件遵循《<a href="https://www.w3.org/Consortium/Legal/2015/copyright-software-and-document">W3C 软件和文档声明及许可证</a>》。源代码可在 <a href="https://github.com/w3c/i18n-checker">GitHub</a> 上获取。</p>
</div>
