<?php
$language = parse_ini_file(__DIR__.'/../langs/en.properties');
function pr ($text) {
	$result = '';
	$array = (array)$text;
		foreach ($array as $val)
		$result .= '<p>'.$val.'</p>';
		return $result;
	}
$scheme = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
$scriptName = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', $_SERVER['SCRIPT_NAME']) : '/doc/checker.en.php';
$base = rtrim(dirname(dirname($scriptName)), '/');
if ($base === '.') { $base = ''; }
$testpath = 'href="../www/check?uri=' . urlencode($scheme.'://'.$host.$base.'/tests/generate.php?test=');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Internationalization Checker reports</title>
<meta name="description" content="Lists information about checks run by the i18n-checker.">
<script>
var f = { }

// AUTHORS should fill in these assignments:
f.directory = 'quicktips/doc/' // the path to this file, not including /International or the file name
f.filename = 'checker' // the file name WITHOUT extensions
f.authors = 'Richard Ishida, W3C' // author(s) and affiliations
f.previousauthors = '' // as above
f.modifiers = 'Fuqiao Xue, W3C' // people making substantive changes, and their affiliation
f.searchString = 'article-checker' // blog search string - usually the filename without extensions
f.firstPubDate = '2011-07-08' // date of the first publication of the document (after review)
f.lastSubstUpdate = { date:'2026-12-18', time:'14:19'}  // date and time of latest substantive changes to this document
f.status = 'published'  // should be one of draft, review, published, notreviewed or obsolete
f.path = 'https://www.w3.org/International/' // what you need to prepend to a URL to get to the /International directory

// AUTHORS AND TRANSLATORS should fill in these assignments:
f.thisVersion = { date:'2026-12-18', time:'08:00'} // date and time of latest edits to this document/translation
f.contributors = '' // people providing useful contributions or feedback during review or at other times
// make sure to translate the information in the meta description element
// also make sure that the lang attribute on the html tag is correct!
f.sources = '' // describes sources of information

// TRANSLATORS should fill in these assignments:
f.translators = 'xxxNAME, ORG' // translator(s) and their affiliation - a elements allowed, but use double quotes for attributes

f.breadcrumb = 'characters'

f.additionalLinks = ''
</script>
<script src="checker-data/translations.js"> </script>
<script src="https://www.w3.org/International/javascript/doc-structure/article-dt.js"></script>
<script src="https://www.w3.org/International/javascript/boilerplate-text/boilerplate-en.js"></script>
<!--TRANSLATORS must change -en in the line just above to the subtag for their language! -->
<script>
// The document history lives in the i18n-checker repository, not i18n-drafts.
s.historyOfDocumentChanges = 'For the history of document changes, see the <a href="https://www.w3.org/blog/International/tag/article-checker/">news feed</a> for substantive changes, and the <a href="https://github.com/w3c/i18n-checker/commits/main/doc/checker.en.php">Github commit list</a> for all changes since Jan 2016.';
</script>
<script src="https://www.w3.org/International/javascript/doc-structure/article-2022.js"></script>
<script src="https://www.w3.org/International/javascript/articletoc-2022.js"></script>
<script>
// Feedback links for this page should go to the i18n-checker repository.
g.survey = g.survey.replace('https://github.com/w3c/i18n-drafts/issues/new', 'https://github.com/w3c/i18n-checker/issues/new');
</script>
<link rel="stylesheet" href="https://www.w3.org/International/style/article-2022.css">
<link rel="copyright" href="#copyright">
<style>
.unlinked {
	font-size: 150%;
	color: red;
	line-height: 1.5;
}
.message h4 {
	margin-left: 0;
	margin-bottom: 0;
	margin-right: 0;
	margin-top: .5em;
}
.message p {
	margin-left: 5.5%;
	margin-right: 0;
	margin-bottom: 0.5em;
	margin-top: 0.5em;
}
.message li {
	margin-top: 0;
	margin-bottom: 0;
}
.formats {
	color: #F63;
}
.formats:before {
	content: '[ ';
}
.formats:after {
	content: ' ]';
}
.message li p {
	margin-left: 0;
	margin-right: 0;
}
.type {
	font-size: 65%;
	margin-left: 5px;
	width: 250px;
}
.message {
	border: 1px solid #CCC;
	border-radius: 20px;
	margin-left: 7.5%;
	margin-right: 32%;
	padding: 30px;
	margin-bottom: 3em;
	position: relative;
}
.message h3 {
	margin-left: 0;
	margin-right: 0;
	margin-top: 0;
}
.message ol, .message ul  {
	padding-left: 0;
	margin-left: 3em;
	margin-right: 0;
	}
.message .insidenote {
	margin-top: -2em;
	font-style:italic;
}
</style>
</head>

<body>
<header>
  <nav id="mainNavigation"></nav><script>document.getElementById('mainNavigation').innerHTML = mainNavigation</script>

  <h1>Internationalization Checker reports</h1>
</header>

<div id="audience">
  <p><span class="leadin">Intended audience:</span> this article is mainly intended for people developing the internationalization checker, but can also be used by those interested in tracking source references quickly for a particular report. </p>
  <div id="updateInfo"></div><script>document.getElementById('updateInfo').innerHTML = g.updated</script>
</div>

<p>This page lists all the report messages used by the <a href="https://validator.w3.org/i18n-checker/">W3C Internationalization Checker</a>. As well as the text of the report and the severity of the report (with variants), it lists the conditions which trigger that report. It also lists references to articles or specifications that provide authoritative sources for the report.</p>
  <p>Text such as <samp>%1</samp> indicates the location of a list or item of information that will be generated at run time when a page is checked.</p>
  <p>The checker assumes that pages served as <code class="kw" translate="no">text/html</code> are parsed by the browser as HTML5. There are sometimes alternative tests or wording for pages served as <code class="kw" translate="no">application/xhtml+xml</code>, or for XHTML 1.0 pages that might be processed outside the browser as XML.</p>
  <p>This page will be updated from time to time, as new features are added to the checker or existing features are refined.</p>


<section id="httpheader">
  <h2>Character encoding: HTTP header</h2>
  
  
  <section class="message" id="rep_charset_no_in_doc">
    <?php $checkId='rep_charset_no_in_doc'; ?>
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_charset_no_in_doc-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/warning.png" alt="Warning:" /> The only encoding information is in the HTTP header.</li>
      </ul>
    </section>
    <section id="rep_charset_no_in_doc-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_charset_no_in_doc-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_charset_no_in_doc-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_charset_no_in_doc-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-encoding-declarations#httpheadwhat">Declaring character encodings in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html-polyglot/#character-encoding">Polyglot, 3. Specifying a Document's Character Encoding</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/charmod/#C034">Character Model for the World Wide Web, 4.4.1 Mandating a unique character encoding, C034</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section id="rep_charset_no_in_doc-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="noindoc"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
</section>


<section id="bom">
  <h2>Character encoding: BOM</h2>
  
  <section class="message" id="rep_charset_bom_found">
    <?php $checkId='rep_charset_bom_found'; ?>
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_charset_bom_found-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/comment.png" alt="Comment:" /> The page has a UTF-8 BOM at the top.</li>
      </ul>
    </section>
    <section id="rep_charset_bom_found-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_charset_bom_found-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_charset_bom_found-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_charset_bom_found-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-byte-order-mark">The byte-order mark (BOM) in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html-polyglot/#character-encoding">Polyglot, 3. Specifying a Document's Character Encoding</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section id="rep_charset_bom_found-notes">
      <h4>Notes</h4>
      <ol>
        <li>
          <p>No need to test for UTF-8 BOM with non-UTF-8 encoding, since that's picked up by the multiple encoding test.</p>
        </li>
      </ol>
    </section>
    <section id="rep_charset_bom_found-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="bomfound"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum="bomfound2"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  
  
  <section class="message" id="rep_charset_bom_diff_encoding">
    <?php $checkId='rep_charset_bom_diff_encoding'; ?>
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_charset_bom_diff_encoding-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> The page has a UTF-8 BOM at the top and a non-UTF-8 encoding declaration elsewhere.</li>
      </ul>
    </section>
    <section id="rep_charset_bom_diff_encoding-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_charset_bom_diff_encoding-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_charset_bom_diff_encoding-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_charset_bom_diff_encoding-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-byte-order-mark">The byte-order mark (BOM) in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html-polyglot/#character-encoding">Polyglot, 3. Specifying a Document's Character Encoding</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section id="rep_charset_bom_diff_encoding-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="bomdiffencoding"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum="bomdiffencoding2"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum="bomdiffencoding3"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum="bomdiffencoding4"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  <section class="message" id="rep_charset_bom_in_content">
    <?php $checkId='rep_charset_bom_in_content'; ?>
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_charset_bom_in_content-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/warning.png" alt="Warning:" /> The page has a UTF-8 BOM below the top of the page.</li>
      </ul>
    </section>
    <section id="rep_charset_bom_in_content-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_charset_bom_in_content-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_charset_bom_in_content-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_charset_bom_in_content-sources">
      <h4>Sources</h4>
      <ol>
        <li>
          <p class="link"><a href="https://www.w3.org/International/questions/qa-byte-order-mark">The byte-order mark (BOM) in HTML</a> <span class="type">article</span></p>
        </li>
      </ol>
    </section>
    <section id="rep_charset_bom_in_content-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="203"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  <section class="message" id="rep_charset_no_visible_charset">
    <?php $checkId='rep_charset_no_visible_charset'; ?>
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_charset_no_visible_charset-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/warning.png" alt="Warning:" /> The page has no xml declaration and no <code class="kw" translate="no">meta</code> declaration, and a utf-8  BOM has been detected.</li>
        <li>NOTE: For non-HTML5 pages, utf-16 bom could also be part of the condition, but this was dropped to align advice for legacy formats with HTML5.</li>
      </ul>
    </section>
    <section id="rep_charset_no_visible_charset-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_charset_no_visible_charset-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_charset_no_visible_charset-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_charset_no_visible_charset-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-encoding-declarations#quicklookup">Declaring character encodings in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html-polyglot/#character-encoding">Polyglot Markup: HTML-Compatible XHTML Documents, 3. Specifying a Document's Character Encoding</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section id="rep_charset_no_visible_charset-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="204"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
</section>


<section id="xmldecl">
  <h2>Character encoding: XML declaration</h2>
  
  
  <section class="message" id="rep_charset_xml_decl_used">
    <?php $checkId='rep_charset_xml_decl_used'; ?>
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_charset_xml_decl_used-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> <span class="formats">html, xhtml</span> The page has an XML declaration.</li>
      </ul>
    </section>
    <section id="rep_charset_xml_decl_used-explanation">
      <h4>Explanation</h4>
      <p class="formats">html</p>
      <?php echo pr($language[$checkId.'_expl_html5']); ?>
      <p class="formats">xhtml</p>
      <?php echo pr($language[$checkId.'_expl_xhtml']); ?>
    </section>
    <section id="rep_charset_xml_decl_used-what-to-do">
      <h4>What to do</h4>
      <p class="formats">html</p>
      <?php echo pr($language[$checkId.'_todo_html']); ?>
      <p class="formats">xhtml</p>
      <?php echo pr($language[$checkId.'_todo_xhtml']); ?>
    </section>
    <section id="rep_charset_xml_decl_used-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_charset_xml_decl_used-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-encoding-declarations">Declaring character encodings in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/syntax.html#writing">HTML Standard: Writing HTML documents</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html-polyglot/#PI-and-xml">Polyglot Markup: HTML-Compatible XHTML Documents, 2. Processing Instructions and the XML Declaration</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/xhtml1/#C_1">XHTML 1.0, C.1. Processing Instructions and the XML Declaration</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/xhtml1/#C_9">XHTML 1.0, C.9. Character Encoding</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/xml/#charencoding">XML 1.0, 4.3.3 Character Encoding in Entities</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section id="rep_charset_xml_decl_used-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="205"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  
  
  <section class="message" id="rep_charset_no_effective_charset">
    <?php $checkId='rep_charset_no_effective_charset'; ?>
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_charset_no_effective_charset-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> <span class="formats">html</span> The page has an XML declaration and no other character encoding declaration.</li>
      </ul>
    </section>
    <section id="rep_charset_no_effective_charset-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_charset_no_effective_charset-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_charset_no_effective_charset-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_charset_no_effective_charset-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-encoding-declarations">Declaring character encodings in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/semantics.html#charset">HTML Standard: Specifying the document's character encoding</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/syntax.html#writing">HTML Standard: Writing HTML documents</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html-polyglot/#PI-and-xml">Polyglot Markup: HTML-Compatible XHTML Documents, 2. Processing Instructions and the XML Declaration</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/xhtml1/#C_1">XHTML 1.0, C.1. Processing Instructions and the XML Declaration</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/xhtml1/#C_9">XHTML 1.0, C.9. Character Encoding</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section id="rep_charset_no_effective_charset-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="206"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
</section>


<section id="meta">
  <h2>Character encoding: meta declaration</h2>
  <section class="message" id="rep_charset_pragma">
    <?php $checkId='rep_charset_pragma'; ?>
    <!--meta character encoding declaration uses http-equiv -->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_charset_pragma-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/comment.png" alt="Comment:" /> <span class="formats">html</span> The page contains a <code class="kw" translate="no">meta</code> element with  an <code class="kw" translate="no">http-equiv</code> attribute in the Encoding declaration state.</li>
      </ul>
    </section>
    <section id="rep_charset_pragma-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_charset_pragma-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_charset_pragma-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_charset_pragma-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-encoding-declarations">Declaring character encodings in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/semantics.html#attr-meta-http-equiv-content-type">HTML Standard: Pragma directives</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section id="rep_charset_pragma-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="207"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  
  
  <section class="message" id="rep_charset_meta_ineffective">
    <?php $checkId='rep_charset_meta_ineffective'; ?>
    <!-- meta encoding declarations don't work with XML -->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_charset_meta_ineffective-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/comment.png" alt="Comment:" /> <span class="formats">xml</span> The page contains a <code class="kw" translate="no">meta</code> element with a <code class="kw" translate="no">charset</code> attribute or a <code class="kw" translate="no">meta</code> element with an <code class="kw" translate="no">http-equiv</code> attribute in the Encoding declaration state.</li>
      </ul>
    </section>
    <section id="rep_charset_meta_ineffective-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_charset_meta_ineffective-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_charset_meta_ineffective-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_charset_meta_ineffective-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-encoding-declarations">Declaring character encodings in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/semantics.html#charset">HTML Standard: Specifying the document's character encoding</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/xhtml1/#C_9">XHTML 1.0, C.9. Character Encoding</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section id="rep_charset_meta_ineffective-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="208"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum="209"; ?>
        <a target="_blank" <?php echo $testpath; ?>209%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath; ?>209%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath; ?>209%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath; ?>209%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath; ?>209%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>

  <section class="message" id="rep_charset_incorrect_use_meta">
    <?php $checkId='rep_charset_incorrect_use_meta'; ?>
    <!-- Incorrect use of meta encoding declarations -->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_charset_incorrect_use_meta-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> <span class="formats">xml</span> The page contains <em>only</em> a <code class="kw" translate="no">meta</code> element with a <code class="kw" translate="no">charset</code> attribute or a <code class="kw" translate="no">meta</code> element with an <code class="kw" translate="no">http-equiv</code> attribute in the Encoding declaration state, and the encoding specified is not utf8/utf16.</li>
      </ul>
    </section>
    <section id="rep_charset_incorrect_use_meta-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_charset_incorrect_use_meta-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_charset_incorrect_use_meta-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_charset_incorrect_use_meta-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-encoding-declarations">Declaring character encodings in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html-polyglot/#character-encoding">Polyglot Markup, 3. Specifying a Document's Character Encoding</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/xml/#charencoding">XML 1.0, 4.3.3 Character Encoding in Entities</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section id="rep_charset_incorrect_use_meta-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="incorrectusemeta"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum="incorrectusemeta2"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  <section class="message" id="rep_charset_multiple_meta">
    <?php $checkId='rep_charset_multiple_meta'; ?>
    <!-- Multiple encoding declarations using the meta tag -->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_charset_multiple_meta-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> The page contains more than one <code class="kw" translate="no">meta</code> element used to declare character encoding.</li>
      </ul>
    </section>
    <section id="rep_charset_multiple_meta-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_charset_multiple_meta-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_charset_multiple_meta-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_charset_multiple_meta-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-encoding-declarations">Declaring character encodings in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/semantics.html#the-meta-element">HTML Standard: The meta element</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/parsing.html#the-input-stream">HTML Standard: The input stream</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section id="rep_charset_multiple_meta-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="211"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum="212"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum="214"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  <section class="message" id="rep_charset_utf16_meta">
      <?php $checkId='rep_charset_utf16_meta'; ?>
      <!-- Meta character encoding declaration used in UTF-16 page -->
      <h3><?php echo $language[$checkId]; ?></h3>
      <section id="rep_charset_utf16_meta-conditions">
        <h4>Conditions and severity</h4>
        <div class="insidenote">[<?php echo $checkId; ?>]</div>
        <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> <span class="formats">html</span> The page is encoded as UTF-16 and has a <code class="kw" translate="no">meta</code> encoding declaration specifying UTF-16.</li>
      </ul>
      </section>
      <section id="rep_charset_utf16_meta-explanation">
        <h4>Explanation</h4>
        <?php echo pr($language[$checkId.'_expl']); ?>
      </section>
      <section id="rep_charset_utf16_meta-what-to-do">
        <h4>What to do</h4>
        <?php echo pr($language[$checkId.'_todo']); ?>
      </section>
      <section id="rep_charset_utf16_meta-further-reading">
        <h4>Further reading</h4>
        <?php echo pr($language[$checkId.'_link']); ?>
      </section>
      <section id="rep_charset_utf16_meta-sources">
        <h4>Sources</h4>
        <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-encoding-declarations">Declaring character encodings in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/semantics.html#charset">HTML Standard: Specifying the document's character encoding</a> <span class="type">specification</span></p>
        </li>
      </ol>
      </section>
  </section>
  <section class="message" id="rep_charset_bogus_utf16">
      <?php $checkId='rep_charset_bogus_utf16'; ?>
      <!-- UTF-16 encoding declaration in a non-UTF-16 document -->
      <h3><?php echo $language[$checkId]; ?></h3>
      <section id="rep_charset_bogus_utf16-conditions">
        <h4>Conditions and severity</h4>
        <div class="insidenote">[<?php echo $checkId; ?>]</div>
        <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> The page is not encoded as UTF-16, but a <code class="kw" translate="no">meta</code> encoding declaration specifies UTF-16.</li>
      </ul>
      </section>
      <section id="rep_charset_bogus_utf16-explanation">
        <h4>Explanation</h4>
        <?php echo pr($language[$checkId.'_expl']); ?>
      </section>
      <section id="rep_charset_bogus_utf16-what-to-do">
        <h4>What to do</h4>
        <?php echo pr($language[$checkId.'_todo']); ?>
      </section>
      <section id="rep_charset_bogus_utf16-further-reading">
        <h4>Further reading</h4>
        <?php echo pr($language[$checkId.'_link']); ?>
      </section>
      <section id="rep_charset_bogus_utf16-sources">
        <h4>Sources</h4>
        <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-encoding-declarations">Declaring character encodings in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/parsing.html#the-input-stream">HTML Standard: The input stream</a> <span class="type">specification</span></p>
        </li>
      </ol>
      </section>
      <section class="tests" id="rep_charset_bogus_utf16-tests">
        <h4>Tests</h4>
        <p>
          <?php $testnum="51"; ?>
          <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
        <p>
          <?php $testnum="52"; ?>
          <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      </section>
  </section>
  <section class="message" id="rep_charset_utf16lebe">
      <?php $checkId='rep_charset_utf16lebe'; ?>
      <!-- UTF-16LE or UTF-16BE found in a character encoding declaration -->
      <h3><?php echo $language[$checkId]; ?></h3>
      <section id="rep_charset_utf16lebe-conditions">
        <h4>Conditions and severity</h4>
        <div class="insidenote">[<?php echo $checkId; ?>]</div>
        <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> A <code class="kw" translate="no">utf-16be</code> or <code class="kw" translate="no">utf-16le</code> encoding declaration is used in a <code class="kw" translate="no">meta</code> tag, an xml declaration, or a http header.</li>
      </ul>
      </section>
      <section id="rep_charset_utf16lebe-explanation">
        <h4>Explanation</h4>
        <?php echo pr($language[$checkId.'_expl']); ?>
      </section>
      <section id="rep_charset_utf16lebe-what-to-do">
        <h4>What to do</h4>
        <?php echo pr($language[$checkId.'_todo']); ?>
      </section>
      <section id="rep_charset_utf16lebe-further-reading">
        <h4>Further reading</h4>
        <?php echo pr($language[$checkId.'_link']); ?>
      </section>
      <section id="rep_charset_utf16lebe-sources">
        <h4>Sources</h4>
        <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-encoding-declarations">Declaring character encodings in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/xml/#charencoding">XML 1.0, 4.3.3 Character Encoding in Entities</a> <span class="type">specification</span></p>
        </li>
      </ol>
      </section>
  </section>
  <section class="message" id="rep_charset_1024_limit">
    <?php $checkId='rep_charset_1024_limit'; ?>
    <!-- Character encoding declaration in a meta tag not within 1024 bytes of the file start -->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_charset_1024_limit-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> <span class="formats">html</span> The first <code class="kw" translate="no">meta</code> element with encoding declaration doesn't fit entirely within the first 1024 bytes of the file.</li>
      </ul>
    </section>
    <section id="rep_charset_1024_limit-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_charset_1024_limit-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_charset_1024_limit-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_charset_1024_limit-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-encoding-declarations">Declaring character encodings in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/parsing.html#determining-the-character-encoding">HTML Standard: Determining the character encoding</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_charset_1024_limit-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="215"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum="216"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
</section>


<section id="charset">
  <h2>Character encoding: charset attribute</h2>
  
  
  <section class="message" id="rep_charset_charset_attr">
    <?php $checkId='rep_charset_charset_attr'; ?>
    <!-- charset attribute used on a or link elements -->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_charset_charset_attr-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> <span class="formats">html</span> A <code class="kw" translate="no">charset</code> attribute is used on a <code class="kw" translate="no">link</code> or an <code class="kw" translate="no">a</code> element.</li>
      </ul>
    </section>
    <section id="rep_charset_charset_attr-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_charset_charset_attr-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_charset_charset_attr-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_charset_charset_attr-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-encoding-declarations#httpheadwhat">Declaring character encodings in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/obsolete.html#non-conforming-features">HTML Standard: Non-conforming features</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_charset_charset_attr-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="217"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum="218"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum="219"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
</section>


<section id="charother">
  <h2>Character encoding: other</h2>
  
  
  <section class="message" id="rep_charset_none">
    <?php $checkId='rep_charset_none'; ?>
    <!-- No character encoding information -->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_charset_none-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> <span class="formats">html</span> No encoding information found at all.</li>
      </ul>
    </section>
    <section id="rep_charset_none-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_charset_none-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_charset_none-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_charset_none-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-encoding-declarations">Declaring character encodings in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/semantics.html#charset">HTML Standard: Specifying the document's character encoding</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html401/charset.html#h-5.2.2">HTML 4.01, 5.2.2 Specifying the character encoding</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/charmod/#C034">Character Model for the World Wide Web, 4.4.1 Mandating a unique character encoding, C034</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_charset_none-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="220"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  <section class="message" id="rep_charset_no_encoding_xml">
    <?php $checkId='rep_charset_no_encoding_xml'; ?>
    <!-- No in-document encoding declaration found -->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_charset_no_encoding_xml-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/warning.png" alt="Warning:" /> <span class="formats">xml</span> No encoding information found at all.</li>
      </ul>
    </section>
    <section id="rep_charset_no_encoding_xml-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_charset_no_encoding_xml-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_charset_no_encoding_xml-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_charset_no_encoding_xml-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-encoding-declarations">Declaring character encodings in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html-polyglot/#character-encoding">Polyglot Markup: HTML-Compatible XHTML Documents, 3. Specifying a Document's Character Encoding</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/charmod/#C034">Character Model for the World Wide Web, 4.4.1 Mandating a unique character encoding, C034</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_charset_no_encoding_xml-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="221"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  <section class="message" id="rep_charset_no_utf8">
    <?php $checkId='rep_charset_no_utf8'; ?>
    <!-- Non-UTF-8 character encoding declared -->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_charset_no_utf8-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/warning.png" alt="Warning:" /> Any type of character encoding declaration found that doesn't declare the encoding to be UTF-8.</li>
      </ul>
    </section>
    <section id="rep_charset_no_utf8-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_charset_no_utf8-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_charset_no_utf8-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_charset_no_utf8-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-choosing-encodings">Choosing &amp; applying a character encoding</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/semantics.html#charset">HTML Standard: Specifying the document's character encoding</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html-polyglot/#character-encoding">Polyglot Markup: 3. Specifying a Document's Character Encoding</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_charset_no_utf8-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum=222; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum=223; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum=224; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum=225; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  
  
  <section class="message" id="rep_charset_legacy">
    <?php $checkId='rep_charset_legacy'; ?>
    <!-- Non-preferred name used for legacy character encoding  -->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_charset_legacy-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/warning.png" alt="Warning:" /> Any type of character encoding declaration found with a name that isn't the preferred name in the Encoding spec.</li>
      </ul>
    </section>
    <section id="rep_charset_legacy-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_charset_legacy-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_charset_legacy-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_charset_legacy-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-choosing-encodings">Choosing &amp; applying a character encoding</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/semantics.html#charset">HTML Standard: Specifying the document's character encoding</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href='https://encoding.spec.whatwg.org/#names-and-labels'>Encoding Spec: Names and labels</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_charset_legacy-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum=226; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum=227; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum=228; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum=229; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  
  
  <section class="message" id="rep_charset_unknown">
    <?php $checkId='rep_charset_unknown'; ?>
    <!-- Non-preferred name used for legacy character encoding  -->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_charset_unknown-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> Any type of character encoding declaration found with a name that isn't listed in the Encoding spec.</li>
      </ul>
    </section>
    <section id="rep_charset_unknown-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_charset_unknown-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_charset_unknown-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_charset_unknown-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-choosing-encodings">Choosing &amp; applying a character encoding</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/semantics.html#charset">HTML Standard: Specifying the document's character encoding</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href='https://encoding.spec.whatwg.org/#names-and-labels'>Encoding Spec: Names and labels</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_charset_unknown-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum=230; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum=231; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  <section class="message" id="rep_charset_conflict">
    <?php $checkId='rep_charset_conflict'; ?>
    <!-- Conflicting character encoding declarations -->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_charset_conflict-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> Character encoding declarations in the page disagree with each other.</li>
      </ul>
    </section>
    <section id="rep_charset_conflict-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_charset_conflict-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_charset_conflict-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_charset_conflict-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-encoding-declarations">Declaring character encodings in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/charmod/#C034">Character Model for the World Wide Web, 4.4.1 Mandating a unique character encoding, C034</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html-polyglot/#character-encoding">Polyglot Markup: HTML-Compatible XHTML Documents, 3. Specifying a Document's Character Encoding</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_charset_conflict-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="allfullup"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
</section>


<section id="langattr">
  <h2>Language: attributes</h2>
  
  
  <section class="message" id="rep_lang_missing_html_attr">
    <?php $checkId='rep_lang_missing_html_attr'; ?>
    <!-- A tag uses an xml:lang attribute without an associated lang attribute-->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_lang_missing_html_attr-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> <span class="formats">html</span> In any tag there is an <code class="kw" translate="no">xml:lang</code> attribute but no <code class="kw" translate="no">lang</code> attribute.</li>
      </ul>
    </section>
    <section id="rep_lang_missing_html_attr-explanation">
      <h4>Explanation</h4>
      <p class="formats">html5</p>
      <?php echo pr($language[$checkId.'_expl_html']); ?>
      <p class="formats">xhtml</p>
      <?php echo pr($language[$checkId.'_expl_xhtml']); ?>
    </section>
    <section id="rep_lang_missing_html_attr-what-to-do">
      <h4>What to do</h4>
      <p class="formats">html5</p>
      <?php echo pr($language[$checkId.'_todo_html']); ?>
      <p class="formats">xhtml</p>
      <?php echo pr($language[$checkId.'_todo_xhtml']); ?>
    </section>
    <section id="rep_lang_missing_html_attr-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language['rep_lang_missing_attr_link']); ?>
    </section>
    <section id="rep_lang_missing_html_attr-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/tutorials/language-decl/">Declaring Language in XHTML and HTML</a><span class="type">tutorial</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/dom.html#the-lang-and-xml:lang-attributes">HTML Standard: The lang and xml:lang attributes</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html-polyglot/#language-attributes">Polyglot markup, 7.2 Language Attributes</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/xhtml1/#C_7">XHTML 1.0, C.7. The lang and xml:lang Attributes</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/xhtml11/doctype.html#s_doctype">XHTML 1.1, 3. The XHTML 1.1 Document Type</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_lang_missing_html_attr-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="missinghtmlattr"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  
  
  <section class="message" id="rep_lang_missing_xml_attr">
    <!-- A tag uses a lang attribute without an associated xml:lang attribute -->
    <?php $checkId='rep_lang_missing_xml_attr'; ?>
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_lang_missing_xml_attr-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> <span class="formats">xml</span> In any tag there is a <code class="kw" translate="no">lang</code> attribute but no <code class="kw" translate="no">xml:lang</code> attribute.</li>
        <li><img src="media/images/warning.png" alt="Warning:" /> <span class="formats">xhtml</span> as above.</li>
      </ul>
    </section>
    <section id="rep_lang_missing_xml_attr-explanation">
      <h4>Explanation</h4>
      <p class="formats">xml</p>
      <?php echo pr($language[$checkId.'_expl_xml']); ?>
      <p class="formats">xhtml</p>
      <?php echo pr($language[$checkId.'_expl_xhtml']); ?>
    </section>
    <section id="rep_lang_missing_xml_attr-what-to-do">
      <h4>What to do</h4>
      <p class="formats">xml</p>
      <?php echo pr($language[$checkId.'_todo_xml']); ?>
      <p class="formats">xhtml</p>
      <?php echo pr($language[$checkId.'_todo_xhtml']); ?>
    </section>
    <section id="rep_lang_missing_xml_attr-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language['rep_lang_missing_attr_link']); ?>
    </section>
    <section id="rep_lang_missing_xml_attr-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/tutorials/language-decl/">Declaring Language in XHTML and HTML</a><span class="type">tutorial</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html-polyglot/#language-attributes">Polyglot markup, 7.2 Language Attributes</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/xhtml1/#C_7">XHTML 1.0, C.7. The lang and xml:lang Attributes</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/xhtml11/doctype.html#s_doctype">XHTML 1.1, 3. The XHTML 1.1 Document Type</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/REC-xml/#sec-lang-tag">XML 1.0, 2.12 Language Identification</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_lang_missing_xml_attr-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="missingxmlattr"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  <section class="message" id="rep_lang_conflict">
    <?php $checkId='rep_lang_conflict'; ?>
    <!-- A lang attribute value did not match an xml:lang value when they appeared together on the same tag. -->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_lang_conflict-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> In any tag the <code class="kw" translate="no">lang</code> and <code class="kw" translate="no">xml:lang</code> attributes don't match.</li>
      </ul>
    </section>
    <section id="rep_lang_conflict-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_lang_conflict-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_lang_conflict-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_lang_conflict-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/tutorials/language-decl/">Declaring Language in XHTML and HTML</a><span class="type">tutorial</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/dom.html#the-lang-and-xml:lang-attributes">HTML Standard: The lang and xml:lang attributes</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html-polyglot/#language-attributes">Polyglot markup, 7.2 Language Attributes</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/xhtml1/#C_7">XHTML 1.0, C.7. The lang and xml:lang Attributes</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/xhtml11/doctype.html#s_doctype">XHTML 1.1, 3. The XHTML 1.1 Document Type</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_lang_conflict-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="langconflict"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum="langconflict2"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  <section class="message" id="rep_lang_no_lang_attr">
    <?php $checkId='rep_lang_no_lang_attr'; ?>
    <!-- The html tag has no language attribute -->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_lang_no_lang_attr-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/warning.png" alt="Warning:" /> The <code class="kw" translate="no">html</code> tag has no <code class="kw" translate="no">xml:lang</code> attribute and no <code class="kw" translate="no">lang</code> attribute.</li>
      </ul>
    </section>
    <section id="rep_lang_no_lang_attr-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_lang_no_lang_attr-what-to-do">
      <h4>What to do</h4>
      <p class="formats">html</p>
      <?php echo pr($language[$checkId.'_todo_html']); ?>
      <p class="formats">xhtml</p>
      <?php echo pr($language[$checkId.'_todo_xhtml']); ?>
      <p class="formats">xml</p>
      <?php echo pr($language[$checkId.'_todo_xml']); ?>
    </section>
    <section id="rep_lang_no_lang_attr-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_lang_no_lang_attr-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/tutorials/language-decl/">Declaring Language in XHTML and HTML</a><span class="type">tutorial</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/dom.html#the-lang-and-xml:lang-attributes">HTML Standard: The lang and xml:lang attributes</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html-polyglot/#language-attributes">Polyglot markup, 7.2 Language Attributes</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html401/struct/dirlang.html#h-8.1">HTML 4.01, 8.1 Specifying the language of content: the lang attribute</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/xhtml1/#C_7">XHTML 1.0, C.7. The lang and xml:lang Attributes</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/xhtml11/doctype.html#s_doctype">XHTML 1.1, 3. The XHTML 1.1 Document Type</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/REC-xml/#sec-lang-tag">XML 1.0, 2.12 Language Identification</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_lang_no_lang_attr-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="nolangattr"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  <section class="message" id="rep_lang_html_no_effective_lang">
    <?php $checkId='rep_lang_html_no_effective_lang'; ?>
    <!-- The language declaration in the html tag will have no effect -->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_lang_html_no_effective_lang-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/warning.png" alt="Warning:" /> <span class="formats">html</span> The <code class="kw" translate="no">html</code> tag has no <code class="kw" translate="no">lang</code> attribute, but has an <code class="kw" translate="no">xml:lang</code> attribute.</li>
        <li><img src="media/images/warning.png" alt="Warning:" /> <span class="formats">xml</span> The <code class="kw" translate="no">html</code> tag has no <code class="kw" translate="no">xml:lang</code> attribute, but has a <code class="kw" translate="no">lang</code> attribute.</li>
      </ul>
    </section>
    <section id="rep_lang_html_no_effective_lang-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_lang_html_no_effective_lang-what-to-do">
      <h4>What to do</h4>
      <p class="formats">html</p>
      <?php echo pr($language[$checkId.'_todo_html']); ?>
      <p class="formats">xhtml</p>
      <?php echo pr($language[$checkId.'_todo_xhtml']); ?>
      <p class="formats">xml</p>
      <?php echo pr($language[$checkId.'_todo_xml']); ?>
    </section>
    <section id="rep_lang_html_no_effective_lang-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_lang_html_no_effective_lang-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/tutorials/language-decl/">Declaring Language in XHTML and HTML</a><span class="type">tutorial</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/dom.html#the-lang-and-xml:lang-attributes">HTML Standard: The lang and xml:lang attributes</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html-polyglot/#language-attributes">Polyglot markup, 7.2 Language Attributes</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html401/struct/dirlang.html#h-8.1">HTML 4.01, 8.1 Specifying the language of content: the lang attribute</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/xhtml1/#C_7">XHTML 1.0, C.7. The lang and xml:lang Attributes</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/xhtml11/doctype.html#s_doctype">XHTML 1.1, 3. The XHTML 1.1 Document Type</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/REC-xml/#sec-lang-tag">XML 1.0, 2.12 Language Identification</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_lang_html_no_effective_lang-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="htmlnoeffectivelang"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum="htmlnoeffectivelang2"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  
  
  <section class="message" id="rep_lang_malformed_attr">
    <?php $checkId='rep_lang_malformed_attr'; ?>
    <!-- A language attribute value was incorrectly formed -->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_lang_malformed_attr-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> Any tag that has an <code class="kw" translate="no">xml:lang</code>, <code class="kw" translate="no">lang</code>, or <code class="kw" translate="no">hreflang</code> attribute with a value that is not just a-zA-Z0-9 plus hyphen.</li>
        <li>Also, any tag whose language tag has subtags with invalid lengths or order (for example, an initial subtag with more than three characters).</li>
      </ul>
    </section>
    <section id="rep_lang_malformed_attr-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_lang_malformed_attr-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_lang_malformed_attr-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_lang_malformed_attr-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/tutorials/language-decl/">Declaring Language in XHTML and HTML</a><span class="type">tutorial</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.rfc-editor.org/rfc/bcp/bcp47.txt">BCP 47: Tags for Identifying Languages</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/dom.html#the-lang-and-xml:lang-attributes">HTML Standard: The lang and xml:lang attributes</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html-polyglot/#language-attributes">Polyglot markup, 7.2 Language Attributes</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html401/struct/dirlang.html#h-8.1">HTML 4.01, 8.1 Specifying the language of content: the lang attribute</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/REC-xml/#sec-lang-tag">XML 1.0, 2.12 Language Identification</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_lang_malformed_attr-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="malformedattr"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum="malformedattr2"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
        <p><?php $testnum="malformedattr3"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  
  
  <section class="message" id="rep_lang_subtag_invalid">
    <?php $checkId='rep_lang_subtag_invalid'; ?>
    <!-- A language subtag is invalid -->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_lang_subtag_invalid-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> A language subtag in a <code class="kw" translate="no">lang</code>, <code class="kw" translate="no">xml:lang</code>, or <code class="kw" translate="no">hreflang</code> attribute is invalid.</li>
      </ul>
    </section>
    <section id="rep_lang_subtag_invalid-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_lang_subtag_invalid-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_lang_subtag_invalid-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_lang_subtag_invalid-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/tutorials/language-decl/">Declaring Language in XHTML and HTML</a><span class="type">tutorial</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.rfc-editor.org/rfc/bcp/bcp47.txt">BCP 47: Tags for Identifying Languages</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/dom.html#the-lang-and-xml:lang-attributes">HTML Standard: The lang and xml:lang attributes</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html-polyglot/#language-attributes">Polyglot markup, 7.2 Language Attributes</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html401/struct/dirlang.html#h-8.1">HTML 4.01, 8.1 Specifying the language of content: the lang attribute</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/REC-xml/#sec-lang-tag">XML 1.0, 2.12 Language Identification</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_lang_subtag_invalid-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="subtagInvalid"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  <section class="message" id="rep_lang_grandfathered">
    <?php $checkId='rep_lang_grandfathered'; ?>
    <!-- A language attribute uses a grandfathered value -->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_lang_grandfathered-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> A language attribute uses a grandfathered value.</li>
      </ul>
    </section>
    <section id="rep_lang_grandfathered-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_lang_grandfathered-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_lang_grandfathered-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_lang_grandfathered-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/tutorials/language-decl/">Declaring Language in XHTML and HTML</a><span class="type">tutorial</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.rfc-editor.org/rfc/bcp/bcp47.txt">BCP 47: Tags for Identifying Languages</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_lang_grandfathered-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="grandfathered"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  <section class="message" id="rep_lang_zhCNTW">
    <?php $checkId='rep_lang_zhCNTW'; ?>
    <!-- A language attribute uses zh-CN or zh-TW -->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_lang_zhCNTW-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/comment.png" alt="Info:" /> A language attribute uses <code class="kw" translate="no">zh-CN</code> or <code class="kw" translate="no">zh-TW</code>.</li>
      </ul>
    </section>
    <section id="rep_lang_zhCNTW-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_lang_zhCNTW-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_lang_zhCNTW-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_lang_zhCNTW-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/articles/language-tags/#script"><cite>The script subtag</cite>, in Language tags in HTML and XML</a><span class="type">tutorial</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.rfc-editor.org/rfc/bcp/bcp47.txt">BCP 47: Tags for Identifying Languages</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_lang_zhCNTW-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="zhCNTW"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum="zhCNTW2"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  
  
</section>
<section id="contentlang">
  <h2>Language: Content-Language</h2>
  
  
  <section class="message" id="rep_lang_content_lang_meta">
    <?php $checkId='rep_lang_content_lang_meta'; ?>
    <!-- Content-Language meta element used to set the default document language -->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_lang_content_lang_meta-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> The page contains a <code class="kw" translate="no">meta</code> element with the <code class="kw" translate="no">http-equiv</code> attribute set to <code class="kw" translate="no">Content-Language</code>.</li>
      </ul>
    </section>
    <section id="rep_lang_content_lang_meta-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_lang_content_lang_meta-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_lang_content_lang_meta-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_lang_content_lang_meta-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/tutorials/language-decl/">Declaring Language in XHTML and HTML</a><span class="type">tutorial</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/semantics.html#pragma-directives">HTML Standard: Pragma directives</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html-polyglot/#language-attributes">Polyglot markup, 7.2 Language Attributes</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_lang_content_lang_meta-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="contentlangmeta"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  <section class="message" id="rep_lang_http_mismatch">
    <?php $checkId='rep_lang_http_mismatch'; ?>
    <!-- HTTP Content-Language header does not match the language of the html tag -->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_lang_http_mismatch-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/warning.png" alt="Warning:" /> The HTTP <code class="kw" translate="no">Content-Language</code> header does not match the language declared in the <code class="kw" translate="no">html</code> tag.</li>
      </ul>
    </section>
    <section id="rep_lang_http_mismatch-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_lang_http_mismatch-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_lang_http_mismatch-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_lang_http_mismatch-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/dom.html#the-lang-and-xml:lang-attributes">HTML Standard: The lang and xml:lang attributes</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/tutorials/language-decl/">Declaring Language in XHTML and HTML</a><span class="type">tutorial</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_lang_http_mismatch-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="httpLangMismatch"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum="httpLangMatch"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
</section>
<section id="nonlatin">
  <h2>Non-Latin attribute values</h2>
  <section class="message" id="rep_latin_non_nfc">
    <?php $checkId='rep_latin_non_nfc'; ?>
    <!-- Class or id names found that are not in Unicode Normalization Form C -->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_latin_non_nfc-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/warning.png" alt="Warning:" /> Non-NFC text found in a <code class="kw" translate="no">class</code> or <code class="kw" translate="no">id</code> attribute.</li>
      </ul>
    </section>
    <section id="rep_latin_non_nfc-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_latin_non_nfc-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_latin_non_nfc-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_latin_non_nfc-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-css-normalization">Unicode normalization forms</a> <span class="type">article</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_latin_non_nfc-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="nonnfc"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
</section>
<section id="markup">
  <h2>Markup: general</h2>
  <section class="message" id="rep_markup_tags_no_class_b">
    <?php $checkId='rep_markup_tags_no_class_b'; ?>
    <!-- b tags found with no class attribute -->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_markup_tags_no_class_b-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/comment.png" alt="Comment:" /> A <code class="kw" translate="no">b</code> tag is found without a <code class="kw" translate="no">class</code> attribute.</li>
      </ul>
    </section>
    <section id="rep_markup_tags_no_class_b-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_markup_tags_no_class_b-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_markup_tags_no_class_b-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_markup_tags_no_class_b-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-b-and-i-tags.en.php">Using &lt;b&gt; and &lt;i&gt; tags</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/text-level-semantics.html#the-b-element">HTML Standard: The b element</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/text-level-semantics.html#the-i-element">HTML Standard: The i element</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_markup_tags_no_class_b-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="bitagsnoclass"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  
  
  <section class="message" id="rep_markup_tags_no_class_i">
    <?php $checkId='rep_markup_tags_no_class_i'; ?>
    <!-- i tags found with no class attribute -->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_markup_tags_no_class_i-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/comment.png" alt="Comment:" /> An <code class="kw" translate="no">i</code> tag is found without a <code class="kw" translate="no">class</code> attribute.</li>
      </ul>
    </section>
    <section id="rep_markup_tags_no_class_i-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_markup_tags_no_class_i-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_markup_tags_no_class_i-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_markup_tags_no_class_i-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-b-and-i-tags.en.php">Using &lt;b&gt; and &lt;i&gt; tags</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/text-level-semantics.html#the-b-element">HTML Standard: The b element</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/text-level-semantics.html#the-i-element">HTML Standard: The i element</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_markup_tags_no_class_i-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="bitagsnoclass2"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  
  
  <section class="message" id="rep_markup_ambiguous_date">
    <?php $checkId='rep_markup_ambiguous_date'; ?>
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_markup_ambiguous_date-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/comment.png" alt="Info:" /> Swapping the day and month in the displayed date of a <code class="kw" translate="no">time</code> element with a <code class="kw" translate="no">datetime</code> attribute gives a different valid date.</li>
      </ul>
      <p>The text must consist of two numbers of one or two digits each followed by a four-digit year. The checker accepts two slashes, two dots or two hyphens as separators. It does not infer date order from the page language.</p>
      <p>For example, <code>03/04/2026</code> and <code>3.4.2026</code> could mean either 3 April or 4 March. The checker skips <code>12/31/2026</code>, <code>03/03/2026</code>, <code>2026-04-03</code> and <code>3 April 2026</code>.</p>
    </section>
    <section id="rep_markup_ambiguous_date-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_markup_ambiguous_date-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_markup_ambiguous_date-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
  </section>

  <section class="message" id="rep_markup_control_escapes">
    <?php $checkId='rep_markup_control_escapes'; ?>
    <!-- Escaped characters addressing control code range -->
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_markup_control_escapes-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> A numeric character reference points to the C0 or C1 range.</li>
      </ul>
    </section>
    <section id="rep_markup_control_escapes-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_markup_control_escapes-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_markup_control_escapes-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_markup_control_escapes-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/parsing.html#numeric-character-reference-end-state">HTML Standard: Numeric character reference end state</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_markup_control_escapes-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="controlEscapes"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  
  
  <section class="message" id="rep_markup_translate_incorrect">
    <?php $checkId='rep_markup_translate_incorrect'; ?>
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_markup_translate_incorrect-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> One or more <code class="kw" translate="no">translate</code> attributes have incorrect values.</li>
      </ul>
    </section>
    <section id="rep_markup_translate_incorrect-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_markup_translate_incorrect-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_markup_translate_incorrect-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_markup_translate_incorrect-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/dom.html#the-translate-attribute">HTML Standard: The translate attribute</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_markup_translate_incorrect-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="translateIncorrect"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  
  
  <section class="message" id="rep_markup_align">
    <?php $checkId='rep_markup_align'; ?>
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_markup_align-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> One or more <code class="kw" translate="no">align</code> attributes have been used on elements in the markup.</li>
      </ul>
    </section>
    <section id="rep_markup_align-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_markup_align-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_markup_align-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_markup_align-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/obsolete.html#obsolete-but-conforming-features">HTML Standard: Obsolete but conforming features</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_markup_align-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="align"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  
  
  <section class="message" id="rep_markup_surrogate_escapes">
    <?php $checkId='rep_markup_surrogate_escapes'; ?>
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_markup_surrogate_escapes-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> The markup contains character references for surrogate characters.</li>
      </ul>
    </section>
    <section id="rep_markup_surrogate_escapes-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_markup_surrogate_escapes-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_markup_surrogate_escapes-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_markup_surrogate_escapes-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/parsing.html#numeric-character-reference-end-state">HTML Standard: Numeric character reference end state</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_markup_surrogate_escapes-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="surrogateEscapes"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>

</section>


<section id="direction">
  <h2>Markup: direction</h2>
  
  
  <section class="message" id="rep_markup_dir_incorrect">
    <?php $checkId='rep_markup_dir_incorrect'; ?>
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_markup_dir_incorrect-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> A <code class="kw" translate="no">dir</code> attribute contains values that are not <code class="kw" translate="no">rtl</code>, <code class="kw" translate="no">ltr</code> or <code class="kw" translate="no">auto</code>.</li>
      </ul>
    </section>
    <section id="rep_markup_dir_incorrect-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl_html']); ?>
    </section>
    <section id="rep_markup_dir_incorrect-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_markup_dir_incorrect-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_markup_dir_incorrect-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-dir">Structural markup and right-to-left text in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/dom.html#the-dir-attribute">HTML Standard: The dir attribute</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html401/struct/dirlang.html#h-8.2">HTML 4.01, 8.2 Specifying the direction of text and tables: the dir attribute</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
      <section class="tests" id="rep_markup_dir_incorrect-tests">
        <h4>Tests</h4>
        <p>
          <?php $testnum="dirIncorrect"; ?>
          <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      </section>
  </section>
  
  
  <section class="message" id="rep_markup_dir_default">
    <?php $checkId='rep_markup_dir_default'; ?>
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_markup_dir_default-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/comment.png" alt="Info:" /> The <code class="kw" translate="no">html</code> tag has a language tag that suggests a right-to-left script. An explicit script subtag takes precedence over the usual script of the language. There is no <code class="kw" translate="no">dir</code> attribute on the <code class="kw" translate="no">html</code> tag, but there are <code class="kw" translate="no">dir</code> attributes elsewhere on the page.</li>
      </ul>
    </section>
    <section id="rep_markup_dir_default-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_markup_dir_default-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_markup_dir_default-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_markup_dir_default-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-dir">Structural markup and right-to-left text in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/dom.html#the-dir-attribute">HTML Standard: The dir attribute</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html401/struct/dirlang.html#h-8.2">HTML 4.01, 8.2 Specifying the direction of text and tables: the dir attribute</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
      <section class="tests" id="rep_markup_dir_default-tests">
        <h4>Tests</h4>
        <p>
          <?php $testnum="dirDefault"; ?>
          <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
        <p>
          <?php $testnum="dirDefault2"; ?>
          <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
        <p>
          <?php $testnum="dirDefault3"; ?>
          <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
        <p>
          <?php $testnum="dirDefault4"; ?>
          <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      </section>
  </section>
  
  
  <section class="message" id="rep_markup_no_dir">
    <?php $checkId='rep_markup_no_dir'; ?>
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_markup_no_dir-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/warning.png" alt="Warning:" /> The <code class="kw" translate="no">html</code> tag has a language tag that suggests a right-to-left script. An explicit script subtag takes precedence over the usual script of the language. There is no <code class="kw" translate="no">dir</code> attribute on the <code class="kw" translate="no">html</code> tag, nor elsewhere on the page.</li>
      </ul>
    </section>
    <section id="rep_markup_no_dir-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_markup_no_dir-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_markup_no_dir-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_markup_no_dir-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-dir">Structural markup and right-to-left text in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/dom.html#the-dir-attribute">HTML Standard: The dir attribute</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html401/struct/dirlang.html#h-8.2">HTML 4.01, 8.2 Specifying the direction of text and tables: the dir attribute</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
      <section class="tests" id="rep_markup_no_dir-tests">
        <h4>Tests</h4>
        <p>
          <?php $testnum="noDir"; ?>
          <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      </section>
  </section>
  
  
  <section class="message" id="rep_markup_rtl_layout">
    <?php $checkId='rep_markup_rtl_layout'; ?>
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_markup_rtl_layout-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/comment.png" alt="Info:" /> An RTL layout uses <code>left</code> or <code>right</code> for positioning, margins, padding, floats, text alignment or background positioning.</li>
      </ul>
      <p>For inline styles, the nearest explicit direction applies. For embedded style sheets, the checker uses the document direction without resolving selectors or the cascade. It does not fetch external style sheets.</p>
      <p>If the document has no explicit direction, the checker looks for an RTL script subtag such as <code>Adlm</code> or <code>Hebr</code>. Without a script subtag, it uses a short list of languages usually written right to left. See <a href="https://www.w3.org/International/questions/qa-scripts">W3C guidance on scripts and languages</a>.</p>
    </section>
    <section id="rep_markup_rtl_layout-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_markup_rtl_layout-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_markup_rtl_layout-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
  </section>

  <section class="message" id="rep_markup_css_direction">
    <?php $checkId='rep_markup_css_direction'; ?>
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_markup_css_direction-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/warning.png" alt="Warning:" /> The page has a <code class="kw" translate="no">style</code> attribute that specifies a <code class="kw" translate="no">direction</code> property.</li>
      </ul>
    </section>
    <section id="rep_markup_css_direction-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_markup_css_direction-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_markup_css_direction-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_markup_css_direction-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-dir">Structural markup and right-to-left text in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/dom.html#the-dir-attribute">HTML Standard: The dir attribute</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html401/struct/dirlang.html#h-8.2">HTML 4.01, 8.2 Specifying the direction of text and tables: the dir attribute</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
      <section class="tests" id="rep_markup_css_direction-tests">
        <h4>Tests</h4>
        <p>
          <?php $testnum="cssDirection"; ?>
          <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      </section>
  </section>
  
  
  <section class="message" id="rep_markup_bdo_no_dir">
    <?php $checkId='rep_markup_bdo_no_dir'; ?>
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_markup_bdo_no_dir-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> A <code class="kw" translate="no">bdo</code> tag exists with no <code class="kw" translate="no">dir</code> attribute.</li>
      </ul>
    </section>
    <section id="rep_markup_bdo_no_dir-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_markup_bdo_no_dir-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_markup_bdo_no_dir-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_markup_bdo_no_dir-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-dir">Structural markup and right-to-left text in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/text-level-semantics.html#the-bdo-element">HTML Standard: The bdo element</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html401/struct/dirlang.html#h-8.2.4">HTML 4.01, 8.2.4 Overriding the bidirectional algorithm: the BDO element</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_markup_bdo_no_dir-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="bdoNoDir"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
    
    
  </section>
  <section class="message" id="rep_markup_bdo_auto">
    <?php $checkId='rep_markup_bdo_auto'; ?>
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_markup_bdo_auto-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> A <code class="kw" translate="no">bdo</code> tag has a <code class="kw" translate="no">dir</code> with the value <code class="kw" translate="no">auto</code>.</li>
      </ul>
    </section>
    <section id="rep_markup_bdo_auto-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_markup_bdo_auto-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_markup_bdo_auto-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_markup_bdo_auto-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-dir">Structural markup and right-to-left text in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/text-level-semantics.html#the-bdo-element">HTML Standard: The bdo element</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html401/struct/dirlang.html#h-8.2.4">HTML 4.01, 8.2.4 Overriding the bidirectional algorithm: the BDO element</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_markup_bdo_auto-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="bdoAuto"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  
  
  <section class="message" id="rep_markup_bogus_dir_entities">
    <?php $checkId='rep_markup_bogus_dir_entities'; ?>
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_markup_bogus_dir_entities-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/error.png" alt="Error:" /> The page contains one of the following named character references, or the uppercase equivalent: <code class="kw" translate="no">&amp;rle;, &amp;lre;, &amp;pdf;, &amp;rli;, &amp;lri;, &amp;fsi;, &amp;pdi;</code>.</li>
      </ul>
    </section>
    <section id="rep_markup_bogus_dir_entities-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_markup_bogus_dir_entities-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_markup_bogus_dir_entities-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_markup_bogus_dir_entities-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-dir">Structural markup and right-to-left text in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/text-level-semantics.html#the-bdo-element">HTML Standard: The bdo element</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html401/struct/dirlang.html#h-8.2.4">HTML 4.01, 8.2.4 Overriding the bidirectional algorithm: the BDO element</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_markup_bogus_dir_entities-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="bogusDirEntities"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  
  
  <section class="message" id="rep_markup_dir_control_codes">
    <?php $checkId='rep_markup_dir_control_codes'; ?>
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_markup_dir_control_codes-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/warning.png" alt="Warning:" /> The page contains one or more Unicode code points that are used as directional controls.</li>
      </ul>
    </section>
    <section id="rep_markup_dir_control_codes-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_markup_dir_control_codes-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_markup_dir_control_codes-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_markup_dir_control_codes-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-dir">Structural markup and right-to-left text in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/text-level-semantics.html#the-bdo-element">HTML Standard: The bdo element</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html401/struct/dirlang.html#h-8.2.4">HTML 4.01, 8.2.4 Overriding the bidirectional algorithm: the BDO element</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_markup_dir_control_codes-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="dirControls"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum="dirControls2"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum="dirControls3"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum="dirControls4"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  
  
  <section class="message" id="rep_markup_dir_escapes">
    <?php $checkId='rep_markup_dir_escapes'; ?>
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_markup_dir_escapes-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/comment.png" alt="Info:" /> The page contains one or more character references for directional controls.</li>
      </ul>
    </section>
    <section id="rep_markup_dir_escapes-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_markup_dir_escapes-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_markup_dir_escapes-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_markup_dir_escapes-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-dir">Structural markup and right-to-left text in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/text-level-semantics.html#the-bdo-element">HTML Standard: The bdo element</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html401/struct/dirlang.html#h-8.2.4">HTML 4.01, 8.2.4 Overriding the bidirectional algorithm: the BDO element</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_markup_dir_escapes-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="dirControls"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum="dirControls2"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum="dirControls3"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum="dirControls4"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  
  
  <section class="message" id="rep_markup_dir_unbalanced">
    <?php $checkId='rep_markup_dir_unbalanced'; ?>
    <h3><?php echo $language[$checkId]; ?></h3>
    <section id="rep_markup_dir_unbalanced-conditions-and-severity">
      <h4>Conditions and severity</h4>
      <div class="insidenote">[<?php echo $checkId; ?>]</div>
      <ul class="conditions">
        <li><img src="media/images/warning.png" alt="Warning:" /> The page contains an odd number of paired directional controls.</li>
      </ul>
    </section>
    <section id="rep_markup_dir_unbalanced-explanation">
      <h4>Explanation</h4>
      <?php echo pr($language[$checkId.'_expl']); ?>
    </section>
    <section id="rep_markup_dir_unbalanced-what-to-do">
      <h4>What to do</h4>
      <?php echo pr($language[$checkId.'_todo']); ?>
    </section>
    <section id="rep_markup_dir_unbalanced-further-reading">
      <h4>Further reading</h4>
      <?php echo pr($language[$checkId.'_link']); ?>
    </section>
    <section id="rep_markup_dir_unbalanced-sources">
      <h4>Sources</h4>
      <ol>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/International/questions/qa-html-dir">Structural markup and right-to-left text in HTML</a> <span class="type">article</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://html.spec.whatwg.org/multipage/text-level-semantics.html#the-bdo-element">HTML Standard: The bdo element</a> <span class="type">specification</span></p>
        </li>
        <li class="w3">
          <p class="link"><a href="https://www.w3.org/TR/html401/struct/dirlang.html#h-8.2.4">HTML 4.01, 8.2.4 Overriding the bidirectional algorithm: the BDO element</a> <span class="type">specification</span></p>
        </li>
      </ol>
    </section>
    <section class="tests" id="rep_markup_dir_unbalanced-tests">
      <h4>Tests</h4>
      <p>
        <?php $testnum="dirUnbalanced"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
      <p>
        <?php $testnum="dirUnbalanced2"; ?>
        <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html%26serveas=html">HTML4</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=html5%26serveas=html">HTML5</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=html">XHTML1.0</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml%26serveas=xml">XHTML1.0x</a> &bull; &nbsp; <a target="_blank" <?php echo $testpath.$testnum; ?>%26format=xhtml11%26serveas=xml">XHTML1.1x</a></p>
    </section>
  </section>
  
  
  
</section>

<section id="materials">
  <h2>Other introductory materials</h2>
<aside class="section" id="survey"> </aside><script>document.getElementById('survey').innerHTML = g.survey</script>
  <p>We have recently published a <a href="https://www.w3.org/International/getting-started/">Getting Started</a> page to help you find information on the site.
    The Getting Started page points to a series of articles that are underway, and that provide newcomers with a gentle introduction to key
    internationalization topics and point to basic information on the site to get you going. </p>
</section>

<footer id="thefooter"></footer><script>document.getElementById('thefooter').innerHTML = g.bottomOfPage</script>
<script>completePage()</script>
</body>
</html>
