<?php
require_once(realpath(dirname(__FILE__).'/../src/class.Conf.php'));
require_once(PATH_SRC.'/class.Language.php');
require_once(PATH_SRC.'/class.Message.php');
header('Content-Type: text/html; charset=UTF-8');
$title = lang('title');
$css[] = "base_ucn.css";
include(PATH_TEMPLATES.'/html/head.php');
if ($template = Language::localizedTemplate('versions')) {
	include($template);
} else {
?>
<div lang="en" class="about">

<h2>Change log for the W3C Internationalization (i18n) Checker</h2>
<p>This page documents changes to the checker. The page <a href="https://www.w3.org/International/quicktips/doc/checker">Internationalization Checker reports</a> lists all checks made, with the report messages and links to tests. New and updated checks listed below link to that page for details.</p>
<p>Please let us know about bugs and missing features using the <a href="https://github.com/w3c/i18n-checker/issues">feedback form</a>. Detailed change logs can be found in the <a href="https://github.com/w3c/i18n-checker/commits/main">GitHub commit list</a>.</p>
<h3 id="v2-2-0">Version 2.2.0</h3>
<div class="bd compact">
	<p>The command-line checker can now <a href="https://github.com/w3c/i18n-checker#check-multiple-files">check multiple files and directories</a> in one run with <code translate="no">--batch</code>. Use <code translate="no">--include</code> and <code translate="no">--exclude</code> to filter directory scans. Add <code translate="no">--json</code> to get results for each file and a summary of the batch.</p>
	<ul style="margin-left:3em;">
		<li>The new <a href="https://github.com/w3c/i18n-checker#github-actions">GitHub Action</a> checks the HTML your workflow builds, flags issues in individual files and adds the results to the job summary.</li>
		<li>The web checker now adjusts fonts and spacing in Simplified and Traditional Chinese paragraphs.</li>
	</ul>
</div>

<h3 id="v2-1-0">Version 2.1.0</h3>
<div class="bd compact">
	<p>The new <a href="https://github.com/w3c/i18n-checker#command-line">command-line checker</a> reads HTML or XHTML from a local file or standard input. You can run it as a single PHAR file with PHP 8. Use <code translate="no">--json</code> for machine-readable results, <code translate="no">--advice</code> for suggested fixes and <code translate="no">--version</code> to see the checker version.</p>
	<ul style="margin-left:3em;">
		<li>The checker flags <a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_ambiguous_date">ambiguous numeric dates</a> displayed in <code translate="no">time</code> elements with a <code translate="no">datetime</code> attribute. For example, readers may interpret <code>03/04/2026</code> as 3 April or 4 March.</li>
		<li>In <a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_rtl_layout">right-to-left layouts</a>, the checker highlights CSS declarations such as <code translate="no">margin-left: 1em</code> that may need to change with the text direction.</li>
		<li>The list of language tags now includes values from <code translate="no">hreflang</code> attributes.</li>
		<li>The web checker is now localized. It uses your browser's language preferences unless you choose a language in the footer.</li>
		<li>The web checker now accepts addresses with non-ASCII characters in the domain name, path or query string.</li>
		<li>Fixed a crash when checking decomposed Hangul syllables in class names and IDs.</li>
		<li>The web checker now runs on PHP 8. You can build separate Docker images for development and production.</li>
	</ul>
</div>

<h3 id="about">Version 2.0.3</h3>

<div class="bd compact">
	<p>Version 2.0.3 of the checker moves away from checking against particular specifications to checking how a page will work in a browser. For the most part, it assumes that pages will be parsed using an HTML5 compliant parser. Pages served as application/xhtml+xml have some significant differences with regards to character encoding and language declarations, however, and these are taken into account if the checker detects that the page being checked is served as XML.</p>
	<p>The following new checks were added. Follow the links for details.</p>
	<ul style="margin-left:3em;">
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_charset_bom_diff_encoding">UTF-8 BOM disagrees with another declaration</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_charset_legacy">Non-preferred name used for legacy character encoding</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_charset_unknown">Character encoding declaration named an unsupported encoding</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_lang_subtag_invalid">A language subtag is invalid</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_lang_grandfathered">A language attribute uses a grandfathered value</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_lang_zhCNTW">A language attribute uses zh-CN or zh-TW</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_lang_http_mismatch">The HTTP Content-Language header does not match the language of the html tag</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_control_escapes">Escaped characters addressing control code range</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_translate_incorrect">Incorrect values used for translate attribute</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_align">The align attribute is used</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_surrogate_escapes">Incorrect character escapes for supplementary characters</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_dir_default">Consider using dir='rtl' on the html tag</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_no_dir">No rtl markup found</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_css_direction">CSS is being used to set direction</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_bdo_auto">bdo tag found with dir attribute set to auto</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_bogus_dir_entities">Invalid directional named character entities found</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_dir_control_codes">Found Unicode code points for directional controls</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_dir_escapes">Found escape sequences for paired directional controls</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_markup_dir_unbalanced">Unpaired directional controls found</a></li>
    </ul>
		<p> The descriptive text was updated for the following check results, mostly to incorporate new recommendations post HTML5, or to accommodate the change in focus mentioned above.</p>
	<ul style="margin-left:3em;">
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_charset_bom_found">UTF-8 BOM found at start of file</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_charset_xml_decl_used">XML declaration used</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_charset_no_effective_charset">No effective character encoding information</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_charset_meta_ineffective">meta encoding declarations don't work with XML</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_charset_incorrect_use_meta">Incorrect use of meta encoding declarations</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_charset_charset_attr">charset attribute used on a or link elements</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_charset_none">No character encoding information</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_lang_missing_html_attr">A tag uses an xml:lang attribute without an associated lang attribute</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_lang_missing_xml_attr">A tag uses a lang attribute without an associated xml:lang attribute</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_lang_malformed_attr">A language attribute value was incorrectly formed</a></li>
	  <li><a href="https://www.w3.org/International/quicktips/doc/checker#rep_lang_content_lang_meta">Content-Language meta element used</a></li>
    </ul>
<p>New rows were added to the information  table:</p>
	<ul style="margin-left:3em;">
	  <li>All language tags: lists all language tags used in the page. If you click on any of the language tags listed, you are taken to the Language Subtag Lookup tool, which provides information about validity of the subtags used, lists their meaning, and provides additional usage tips.</li>
	  <li>Unicode control codes: lists directional controls used in the document, with a frequency count for each. The list is divided to reflect actual characters vs. numeric character references vs. named character references.</li>
	  <li>Notable attributes: lists attributes used that are typically associated with  features needed by an international audience.</li>
	  <li>Notable elements: the same, but for elements.</li>
    </ul>
</div>
<p>This software is licensed under the terms of the <a href="https://www.w3.org/Consortium/Legal/2015/copyright-software-and-document">W3C Software and Document Notice and License</a>.
    The source code is available <a href="https://github.com/w3c/i18n-checker">on GitHub</a>.</p>
</div>

<?php
}
include(PATH_TEMPLATES.'/html/footer.php');
