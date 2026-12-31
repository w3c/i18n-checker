<?php
$test = array();


#Notes
# There should always be: title, assert, test, next
# Optional extras:
#   htmlattributes: usually lang, xml:lang, or dir, will be added to html tag, if not present a default will be supplied
#   htmldir: usually lang, xml:lang, or dir, will be added to html tag, if not present a default will be supplied
#	defaultlang: specifies a language tag that will be used in all formats without specifying lang/xml:lang
#	metaencodingdecls: write your own meta encoding declarations to appear in the head - if not present, defaults are supplied
#	contentlanguagep: write your own Content-Language meta elements to appear in the head - if not present, nothing is supplied
#   httpheader: the encoding part of the header, eg. charset=iso-8859-1
#   xmldeclaration: eg. <?xml version="1.0" encoding="utf-8" ?  (add the > too, missed it here because screws up editor)
#   addutf8bom: adds to beginning of file, use any string (i used 'yes')
#   header: produces an HTTP header, indicate the whole header, eg. Content-Language: ko






$test[51]=array(
'title'=>'UTF-16 pragma, non-UTF-16 encoding',
'assert'=>"",
'httpheader'=>'',
'xmldeclaration'=>'',
'metaencodingdecls'=>'<meta http-equiv="Content-Type" content="text/html; charset=utf-16" />',
'test'=>'<div class="test">Nothing to see here.</div>',
'next'=>'52');

$test[52]=array(
'title'=>'UTF-16 charset, non-UTF-16 encoding',
'assert'=>"",
'httpheader'=>'',
'xmldeclaration'=>'',
'metaencodingdecls'=>'<meta charset="utf-16" />',
'test'=>'<div class="test">Nothing to see here.</div>',
'next'=>'53');



# Encodings (new style)

$test["allfullup"]=array(
'title'=>'all_full_up',
'httpheader'=>'charset=windows-1252',
'xmldeclaration'=>'<?xml version="1.0" encoding="windows-1253"?>',
'metaencodingdecls'=>'<meta http-equiv="Content-Type" content="text/html; charset=windows-1254" />'."\n".'<meta charset="windows-1255" />',
'addutf8bom'=>'yes',
'test'=>'<div class="test">The only encoding information is in the HTTP header.</div>',
);




$test["noindoc"]=array(
'title'=>'rep_charset_no_in_doc',
'httpheader'=>'charset=utf-8',
'xmldeclaration'=>'',
'metaencodingdecls'=>'',
'test'=>'<div class="test">The only encoding information is in the HTTP header.</div>',
);

$test["bomfound"]=array(
'title'=>'rep_charset_bom_found',
'httpheader'=>'',
'xmldeclaration'=>'',
'metaencodingdecls'=>'',
'addutf8bom'=>'yes',
'test'=>'<div class="test">The page has a UTF-8 BOM at the top.</div>',
);

$test["bomfound2"]=array(
'title'=>'rep_charset_bom_found',
'httpheader'=>'charset=utf-8',
'xmldeclaration'=>'',
'metaencodingdecls'=>'',
'addutf8bom'=>'yes',
'test'=>'<div class="test">The page has a UTF-8 BOM at the top, and HTTP is set to utf-8.</div>',
);

$test[203]=array(
'title'=>'rep_charset_bom_in_content',
'test'=>'<div class="test">
	<p>The page has a UTF-8 BOM below the top of the page.</p>
	<p>Here is some random text, and here comes the BOM /﻿/. Ok, test that.</p>
	</div>'
);

$test[204]=array(
'title'=>'rep_charset_no_visible_charset',
'xmldeclaration'=>'',
'metaencodingdecls'=>'',
'addutf8bom'=>'yes',
'test'=>'<div class="test">The page has no xml declaration and no meta declaration, and a utf-8 BOM has been detected.</div>',
);

$test[205]=array(
'title'=>'rep_charset_xml_decl_used',
'httpheader'=>'utf-8',
'xmldeclaration'=>'<?xml version="1.0" encoding="utf-8"?>',
'metaencodingdecls'=>'',
'test'=>'<div class="test">The page has an XML declaration.</div>',
);

$test[206]=array(
'title'=>'rep_charset_no_effective_charset',
'httpheader'=>'',
'xmldeclaration'=>'<?xml version="1.0" encoding="utf-8"?>',
'metaencodingdecls'=>'',
'test'=>'<div class="test">The page has an XML declaration and no other character encoding declaration.</div>',
);

$test[207]=array(
'title'=>'rep_charset_pragma',
'metaencodingdecls'=>'<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />',
'test'=>'<div class="test">The page has an XML declaration and no other character encoding declaration.</div>',
);

$test[208]=array(
'title'=>'rep_charset_meta_ineffective',
'metaencodingdecls'=>'<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />',
'test'=>'<div class="test">The page contains a meta element with a charset attribute or a meta element with an http-equiv attribute in the Encoding declaration state.</div>',
);

$test[209]=array(
'title'=>'rep_charset_meta_ineffective',
'metaencodingdecls'=>'<meta charset="utf-8" />',
'test'=>'<div class="test">The page contains a meta element with a charset attribute or a meta element with an http-equiv attribute in the Encoding declaration state.</div>',
);

$test["incorrectusemeta"]=array(
'title'=>'rep_charset_incorrect_use_meta',
'httpheader'=>'',
'xmldeclaration'=>'',
'metaencodingdecls'=>'<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-15" />',
'test'=>'<div class="test">The page contains <em>only</em> a meta element with a meta element with an http-equiv attribute in the Encoding declaration state, and the encoding specified is not utf8/utf16.</div>'
);

$test["incorrectusemeta2"]=array(
'title'=>'rep_charset_incorrect_use_meta',
'httpheader'=>'',
'xmldeclaration'=>'',
'metaencodingdecls'=>'<meta charset="iso-8859-15" />',
'test'=>'<div class="test">The page contains <em>only</em> a meta element with a charset attribute in the Encoding declaration state, and the encoding specified is not utf8/utf16.</div>'
);

$test[211]=array(
'title'=>'rep_charset_multiple_meta',
'httpheader'=>'',
'xmldeclaration'=>'',
'metaencodingdecls'=>'<meta charset="utf-8" />'."\n".'<meta charset="utf-8" />',
'test'=>'<div class="test">
	<p>The page contains more than one meta element used to declare character encoding.</p>
	<p>Two meta charsets.</p>
	</div>'
	);

$test[212]=array(
'title'=>'rep_charset_multiple_meta',
'httpheader'=>'',
'xmldeclaration'=>'',
'metaencodingdecls'=>'<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />'."\n".'<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />',
'test'=>'<div class="test">
	<p>The page contains more than one meta element used to declare character encoding.</p>
	<p>Two pragmas.</p>
	</div>'
	);

$test[214]=array(
'title'=>'rep_charset_multiple_meta',
'httpheader'=>'',
'xmldeclaration'=>'',
'metaencodingdecls'=>'<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />'."\n".'<meta charset="utf-8" />',
'test'=>'<div class="test">
	<p>The page contains more than one meta element used to declare character encoding.</p>
	<p>One meta charset, one pragma.</p>
	</div>'
	);

$test[215]=array(
'title'=>'rep_charset_1024_limit',
'httpheader'=>'',
'xmldeclaration'=>'',
'metaencodingdecls'=>'<meta name="description" content="This is a long piece of text before the character encoding declaration, which is intended to push the end of the declaration itself just more than 1024 bytes from the end of the file.This is a long piece of text before the character encoding declaration, which is intended to push the end of the declaration itself just more than 1024 bytes from the end of the file.This is a long piece of text before the character encoding declaration, which is intended to push the end of the declaration itself just more than 1024 bytes from the end of the file.This is a long piece of text before the character encoding declaration, which is intended to push the end of the declaration itself just more than 1024 bytes from the end of the file.This is a long piece of text before the character encoding declaration, which is intended to push the end of the declaration itself just more than 1024 bytes from the end of the file." /><meta http-equiv="Content-Type" content="text/html; charset=utf-8" />',
'test'=>'<div class="test">The first meta element with encoding declaration doesn\'t fit entirely within the first 1024 bytes of the file.</div>',
);

$test[216]=array(
'title'=>'rep_charset_1024_limit',
'httpheader'=>'',
'xmldeclaration'=>'',
'metaencodingdecls'=>'<meta name="description" content="This is a long piece of text before the character encoding declaration, which is intended to push the end of the declaration itself just more than 1024 bytes from the end of the file.This is a long piece of text before the character encoding declaration, which is intended to push the end of the declaration itself just more than 1024 bytes from the end of the file.This is a long piece of text before the character encoding declaration, which is intended to push the end of the declaration itself just more than 1024 bytes from the end of the file.This is a long piece of text before the character encoding declaration, which is intended to push the end of the declaration itself just more than 1024 bytes from the end of the file.This is a long piece of text before the character encoding declaration, which is intended to push the end of the declaration itself just more than 1024 bytes from the end of the file.And a bit more." /><meta charset="utf-8" />',
'test'=>'<div class="test">The first meta element with encoding declaration doesn\'t fit entirely within the first 1024 bytes of the file.</div>',
);

$test[217]=array(
'title'=>'rep_charset_charset_attr',
'metaencodingdecls'=>'<meta charset="utf-8" />',
'test'=>'<div class="test"><p>A <a charset="utf-8" href="http://www.w3.org/International/">charset attribute</a>is</p><p>used on an <a charset="is-8859-1" href="http://www.w3.org/International/">anchor</a>.</p></div>',
);

$test[218]=array(
'title'=>'rep_charset_charset_attr',
'metaencodingdecls'=>'<meta charset="utf-8" />',
'contentlanguagep'=>'<link charset="utf-8" rel="stylesheet" type="text/css" href="list-style.css" />',
'test'=>'<div class="test">is used on a link element</div>',
);

$test[219]=array(
'title'=>'rep_charset_charset_attr',
'metaencodingdecls'=>'<meta charset="utf-8" />',
'contentlanguagep'=>'<link charset="utf-8" rel="stylesheet" type="text/css" href="list-style.css" />',
'test'=>'<div class="test"><p>A <a charset="utf-8" href="http://www.w3.org/International/">charset attribute</a> is</p><p>used on <a charset="is-8859-1" href="http://www.w3.org/International/">both</a> a link and an anchor.</p></div>',
);

$test[220]=array(
'title'=>'rep_charset_none',
'httpheader'=>'',
'xmldeclaration'=>'',
'metaencodingdecls'=>'',
'test'=>'<div class="test">No encoding information found at all.</div>',
);

$test[221]=array(
'title'=>'rep_charset_none',
'httpheader'=>'',
'xmldeclaration'=>'<?xml version="1.0"?>',
'metaencodingdecls'=>'',
'test'=>'<div class="test">No encoding information found at all.</div>',
);

$test[222]=array(
'title'=>'rep_charset_no_utf8',
'httpheader'=>'charset=iso-8859-15',
'xmldeclaration'=>'',
'metaencodingdecls'=>'',
'test'=>'<div class="test"><p>Any type of character encoding declaration found that doesn\'t declare the encoding to be UTF-8.</p><p>ISO 8859-15 set for HTTP.</div>',
);

$test[223]=array(
'title'=>'rep_charset_no_utf8',
'httpheader'=>'',
'xmldeclaration'=>'<?xml version="1.0" encoding="iso-8859-15"?>',
'metaencodingdecls'=>'',
'test'=>'<div class="test"><p>Any type of character encoding declaration found that doesn\'t declare the encoding to be UTF-8.</p><p>ISO 8859-15 set for xml declaration.</div>',
);

$test[224]=array(
'title'=>'rep_charset_no_utf8',
'httpheader'=>'',
'xmldeclaration'=>'',
'metaencodingdecls'=>'<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-15" />',
'test'=>'<div class="test"><p>Any type of character encoding declaration found that doesn\'t declare the encoding to be UTF-8.</p><p>ISO 8859-15 set for meta http-equiv.</div>',
);

$test[225]=array(
'title'=>'rep_charset_no_utf8',
'httpheader'=>'',
'xmldeclaration'=>'',
'metaencodingdecls'=>'<meta charset="iso-8859-15" />',
'test'=>'<div class="test"><p>Any type of character encoding declaration found that doesn\'t declare the encoding to be UTF-8.</p><p>ISO 8859-15 set for meta charset.</div>',
);

$test[226]=array(
'title'=>'rep_charset_legacy',
'httpheader'=>'charset=csisolatin3',
'xmldeclaration'=>'',
'metaencodingdecls'=>'',
'test'=>'<div class="test"><p>Any type of character encoding declaration found with a name that isn\'t the preferred name in the Encoding spec.</p><p>csisolatin3 set for HTTP.</div>',
);

$test[227]=array(
'title'=>'rep_charset_legacy',
'httpheader'=>'',
'xmldeclaration'=>'<?xml version="1.0" encoding="ISO_8859-3:1988"?>',
'metaencodingdecls'=>'',
'test'=>'<div class="test"><p>Any type of character encoding declaration found with a name that isn\'t the preferred name in the Encoding spec.</p><p>ISO_8859-3:1988 set for xml declaration.</div>',
);

$test[228]=array(
'title'=>'rep_charset_legacy',
'httpheader'=>'',
'xmldeclaration'=>'',
'metaencodingdecls'=>'<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />',
'test'=>'<div class="test"><p>Any type of character encoding declaration found with a name that isn\'t the preferred name in the Encoding spec.</p><p>ISO 8859-1 set for meta http-equiv.</div>',
);

$test[229]=array(
'title'=>'rep_charset_legacy',
'httpheader'=>'',
'xmldeclaration'=>'',
'metaencodingdecls'=>'<meta charset="csisolatin3" />',
'test'=>'<div class="test"><p>Any type of character encoding declaration found with a name that isn\'t the preferred name in the Encoding spec.</p><p>csisolatin3 set for meta charset.</div>',
);

$test[230]=array(
'title'=>'rep_charset_legacy',
'httpheader'=>'charset=myencoding',
'xmldeclaration'=>'',
'metaencodingdecls'=>'',
'test'=>'<div class="test"><p>Any type of character encoding declaration found with a name that isn\'t listed in the Encoding spec.</p><p>myencoding set for HTTP.</div>',
);

$test[231]=array(
'title'=>'rep_charset_unknown',
'httpheader'=>'',
'xmldeclaration'=>'',
'metaencodingdecls'=>'<meta charset="myencoding" />',
'test'=>'<div class="test"><p>Any type of character encoding declaration found with a name that isn\'t listed in the Encoding spec.</p><p>myencoding set for meta charset.</div>',
);


$test["bomdiffencoding"]=array(
'title'=>'rep_charset_bom_diff_encoding',
'httpheader'=>'charset=windows-1252',
'xmldeclaration'=>'',
'metaencodingdecls'=>'',
'addutf8bom'=>'yes',
'test'=>'<div class="test"><p>The page has a UTF-8 BOM at the top and a non-UTF-8 encoding declaration elsewhere.</p><p>HTTP is set to windows-1252.</p></div>',
);

$test["bomdiffencoding2"]=array(
'title'=>'rep_charset_bom_diff_encoding',
'httpheader'=>'',
'xmldeclaration'=>'<?xml version="1.0" encoding="windows-1252"?>',
'metaencodingdecls'=>'',
'addutf8bom'=>'yes',
'test'=>'<div class="test"><p>The page has a UTF-8 BOM at the top and a non-UTF-8 encoding declaration elsewhere.</p><p>XML declaration is set to windows-1252.</p></div>',
);

$test["bomdiffencoding3"]=array(
'title'=>'rep_charset_bom_diff_encoding',
'httpheader'=>'',
'xmldeclaration'=>'',
'metaencodingdecls'=>'<meta http-equiv="Content-Type" content="text/html; charset=windows-1252" />',
'addutf8bom'=>'yes',
'test'=>'<div class="test"><p>The page has a UTF-8 BOM at the top and a non-UTF-8 encoding declaration elsewhere.</p><p>http-equiv is set to windows-1252.</p></div>',
);

$test["bomdiffencoding4"]=array(
'title'=>'rep_charset_bom_diff_encoding',
'httpheader'=>'',
'xmldeclaration'=>'',
'metaencodingdecls'=>'<meta charset="windows-1252" />',
'addutf8bom'=>'yes',
'test'=>'<div class="test"><p>The page has a UTF-8 BOM at the top and a non-UTF-8 encoding declaration elsewhere.</p><p>charset is set to windows-1252.</p></div>',
);

$test["bomdiffencoding5"]=array(
'title'=>'rep_charset_bom_diff_encoding',
'httpheader'=>'',
'xmldeclaration'=>'',
'metaencodingdecls'=>'<meta charset="utf-8" />',
'addutf8bom'=>'yes',
'test'=>'<div class="test"><p>The page has a UTF-8 BOM at the top and a non-UTF-8 encoding declaration elsewhere.</p><p>charset is set to utf-8, so this should not produce an error.</p></div>',
);




# Language


$test["missingxmlattr"]=array(
'title'=>'rep_lang_missing_xml_attr',
'test'=>'<div class="test"><p lang="en">In any tag there is a lang attribute but no <span lang="fr">xml:lang attribute</span>.</p></div>',
);

$test["missinghtmlattr"]=array(
'title'=>'rep_lang_missing_html_attr',
'test'=>'<div class="test"><p xml:lang="en">In any tag there is an xml:lang attribute but no <span xml:lang="fr">lang attribute</span>.</p></div>',
);

$test["langconflict"]=array(
'title'=>'rep_lang_conflict',
'test'=>'<div class="test"><p xml:lang="en" lang="fr">In any tag the lang and xml:lang attributes <span lang="en" xml:lang="fr">don\'t match</span>.</p></div>',
);

$test["langconflict2"]=array(
'title'=>'rep_lang_conflict',
'test'=>'<div class="test"><p xml:lang="en-GB" lang="en">In any tag the lang and xml:lang attributes <span lang="fr-CA" xml:lang="fr">don\'t match</span>.</p></div>',
);

// A conflict on a second element would hide a missed conflict on the first.
$test["conflictLangFirst"]=array(
'title'=>'Conflicting language attributes, lang first',
'test'=>'<p lang="fr" xml:lang="en">Test</p>',
);

$test["conflictXmlLangFirst"]=array(
'title'=>'Conflicting language attributes, xml:lang first',
'test'=>'<p xml:lang="en" lang="fr">Test</p>',
);

$test["nolangattr"]=array(
'title'=>'rep_lang_no_lang_attr',
'htmlattributes'=>"",
'test'=>"<div class='test'>The html tag has no xml:lang attribute and no lang attribute.</div>",
);

$test["htmlnoeffectivelang"]=array(
'title'=>'rep_lang_html_no_effective_lang',
'htmlattributes'=>"xml:lang='en'",
'test'=>"<div class='test'>The html tag has no lang attribute, but has an xml:lang attribute.</div>",
);

$test["htmlnoeffectivelang2"]=array(
'title'=>'rep_lang_html_no_effective_lang',
'htmlattributes'=>"lang='en'",
'test'=>"<div class='test'>The html tag has no xml:lang attribute, but has a lang attribute.</div>",
);

$test["malformedattr"]=array(
'title'=>'rep_lang_malformed_attr',
'test'=>"<div class='test'>Any tag that has an xml:lang or lang attribute with a value that is not just a-zA-Z0-9 plus hyphen.".
'<p title="Armenian : Armenian" lang="hy, my" class="phrase">armenian text</p>'.
'<p title="Armenian : Armenian" lang="hy my" class="phrase">armenian text</p>'.
'<p title="Canadian Syllabics : Inuktitut" lang="iu_CA" class="phrase">inuktitut text</p></div>',
);

$test["malformedattr2"]=array(
'title'=>'rep_lang_malformed_attr',
'test'=>"<div class='test'>Any tag that has an xml:lang or lang attribute with a value that is not just a-zA-Z0-9 plus hyphen.".
'<p title="Armenian : Armenian" xml:lang="hy, my" class="phrase">armenian text</p>'.
'<p title="Armenian : Armenian" xml:lang="hy my" class="phrase">armenian text</p>'.
'<p title="Canadian Syllabics : Inuktitut" xml:lang="iu_CA" class="phrase">inuktitut text</p></div>',
);


$test["malformedattr3"]=array(
'title'=>'rep_lang_malformed_attr 3',
'test'=>"<div class='test'>Incorrect lengths of subtags.".
'<p lang="ang">ok</p>'.

'<p lang="sgn-jos">ok</p>'.
'<p lang="ar-aao">ok</p>'.
'<p lang="hy-Armn">ok</p>'.
'<p lang="ang-Latn">ok</p>'.
'<p lang="hy-AM">ok</p>'.
'<p lang="en-150">ok</p>'.
'<p lang="hy-arevela">ok</p>'.

'<p lang="hy-aen-Armn">ok</p>'.
'<p lang="hy-aen-AM">ok</p>'.
'<p lang="hy-aen-arevela">ok</p>'.
'<p lang="hy-Armn-AM">ok</p>'.
'<p lang="hy-Armn-arevela">ok</p>'.
'<p lang="hy-AM-arevela">ok</p>'.

'<p lang="hy-aen-Armn-AM">ok</p>'.
'<p lang="hy-aen-Armn-arevela">ok</p>'.
'<p lang="hy-aen-AM-arevela">ok</p>'.
'<p lang="hy-Armn-AM-arevela">ok</p>'.

'<p lang="hy-Armn-AM-arevela-x-misc">ok</p>'.
'<p lang="x-default">ok</p>'.
'<p><a href="none" hreflang="hy-arm">hreflang hy-arm</a></p>'.


'<p lang="p" title="1 of 16">fail</p>'.
'<p lang="putonghua" title="2 of 16">fail</p>'.

'<p lang="sgn-x" title="3 of 16">fail</p>'.
'<p lang="zh-putonghua" title="4 of 16">fail</p>'.

'<p lang="hy-p-Armn" title="5 of 16">fail</p>'.
'<p lang="hy-arevela-AM" title="6 of 16">fail</p>'.
'<p lang="hy-aen-x" title="7 of 16">fail</p>'.
'<p lang="zh-Hans-putonghua" title="8 of 16">fail</p>'.

'<p lang="hy-AM-Armn-AM" title="9 of 16">fail</p>'.
'<p lang="zh-putong-cmn-arevela" title="10 of 16">fail</p>'.
'<p lang="hy-aen-p-arevela" title="11 of 16">fail</p>'.
'<p lang="hy-areve-Armn-arevela" title="12 of 16">fail</p>'.
'<p lang="zh-cmn-CN-putonghua" title="13 of 16">fail</p>'.
'<p lang="hy-Armn-AM-p-misc" title="14 of 16">fail</p>'.

'<p lang="i-klingon" title="16 of 16">fail</p>'.
'<p title="16 of 16"><a href="none" hreflang="putonghua">hreflang putonghua</a></p>'.

'<p lang="hy-x-Armn-AM">ok</p>'.
'<p lang="zh-x-putong-cmn-arevela">ok</p>'.
'<p lang="hy-aen-x-arevela">ok</p>'.
'<p lang="hy-Armn-x-arevela">ok</p>'.
'<p lang="zh-cmn-t-putonghua">ok</p>'.
'<p lang="hy-Armn-u-p-misc">ok</p>'.
'</div>',
);


$test["subtagInvalid"]=array(
'title'=>'rep_lang_invalid',
'test'=>"<div class='test'>Invalid subtags.".
'<p>Valid subtag <span lang="en-Latn">en-Latn</span>.</p>'.
'<p>Valid subtag <span lang="ar-Arab">ar-Arab</span>.</p>'.
'<p>Valid subtag <span lang="hy-Armn-AM-arevela">hy-Armn-AM-arevela</span>.</p>'.
'<p>Valid subtag <span lang="zzj-Zzzz-ZZ-1606nict">zzj-Zzzz-ZZ-1606nict</span>.</p>'.
'<p>Valid subtag <span lang="zzj-x-Qqqq-QQ-qqqqqq">zzj-x-Qqqq-QQ-qqqqqq</span>.</p>'.
'<p>Valid subtag <span lang="zzj-t-Qqqq-QQ-qqqqqq">zzj-t-Qqqq-QQ-qqqqqq</span>.</p>'.
'<p>Valid subtag <span lang="zzj-u-Qqqq-QQ-qqqqqq">zzj-u-Qqqq-QQ-qqqqqq</span>.</p>'.
'<p>Valid subtag <span lang="x-default">x-default</span>.</p>'.
'<p><a href="none" hreflang="ar-Arab">hreflang ar-Arab</a></p>'.

'<p>Invalid subtag <span lang="zzz-Latn" title="1 of 6">zzz-Latn</span>.</p>'.
'<p>Invalid subtag <span lang="ar-zzz" title="2 of 6">ar-zzz</span>.</p>'.
'<p>Invalid subtag <span lang="hy-Armn-AM-zzzzz" title="3 of 6">hy-Armn-AM-zzzzz</span>.</p>'.
'<p>Invalid subtag <span lang="zzj-Qqqq-QQ-qqqqqq" title="4 of 6">zzj-Qqqq-QQ-qqqqqq</span>.</p>'.
'<p>Invalid subtag <span lang="q-Qqqq-QQ-qqqqqq" title="5 of 6">q-Qqqq-QQ-qqqqqq</span>.</p>'.
'<p><a href="none" hreflang="ar-zzz" title="6 of 6">hreflang ar-zzz</a></p>'.
'</div>',
);


$test["grandfathered"]=array(
'title'=>'rep_lang_grandfathered',
'test'=>"<div class='test'>Uses grandfathered subtags.".
'<p lang="art-lojban" title="1 of 27">fail</p>'.
'<p lang="cel-gaulish" title="2 of 27">fail</p>'.
'<p lang="en-gb-oed" title="3 of 27">fail</p>'.
'<p lang="i-ami" title="4 of 27">fail</p>'.
'<p lang="i-bnn" title="5 of 27">fail</p>'.
'<p lang="i-default" title="6 of 27">fail</p>'.
'<p lang="i-enochian" title="7 of 27">fail</p>'.
'<p lang="i-hak" title="8 of 27">fail</p>'.
'<p lang="i-klingon" title="9 of 27">fail</p>'.
'<p lang="i-lux" title="10 of 27">fail</p>'.
'<p lang="i-mingo" title="11 of 27">fail</p>'.
'<p lang="i-navajo" title="12 of 27">fail</p>'.
'<p lang="i-pwn" title="13 of 27">fail</p>'.
'<p lang="i-tao" title="14 of 27">fail</p>'.
'<p lang="i-tay" title="15 of 27">fail</p>'.
'<p lang="i-tsu" title="16 of 27">fail</p>'.
'<p lang="no-bok" title="17 of 27">fail</p>'.
'<p lang="no-nyn" title="18 of 27">fail</p>'.
'<p lang="sgn-be-fr" title="19 of 27">fail</p>'.
'<p lang="sgn-be-nl" title="20 of 27">fail</p>'.
'<p lang="sgn-ch-de" title="21 of 27">fail</p>'.
'<p lang="zh-guoyu" title="22 of 27">fail</p>'.
'<p lang="zh-hakka" title="23 of 27">fail</p>'.
'<p lang="zh-min" title="24 of 27">fail</p>'.
'<p lang="zh-min-nan" title="25 of 27">fail</p>'.
'<p lang="zh-xiang" title="26 of 27">fail</p>'.
'<p><a href="none" hreflang="zh-xiang" title="27 of 27">hreflang zh-xiang</p>'.

'<p lang="jbo">ok</p>'.
'<p lang="en-gb-oxendict">ok</p>'.
'<p lang="ami">ok</p>'.
'<p lang="bnn">ok</p>'.
'<p lang="hak">ok</p>'.
'<p lang="tlh">ok</p>'.
'</div>',
);


$test["zhCNTW"]=array(
'title'=>'rep_lang_zhCNTW',
'htmlattributes'=>"lang='zh-CN'",
'test'=>"<div class='test'><p>Lang attribute uses zh-CN.</p></div>",
);

$test["zhCNTW2"]=array(
'title'=>'rep_lang_zhCNTW',
'htmlattributes'=>"lang='zh-TW'",
'test'=>"<div class='test'><p>Lang attribute uses zh-TW.</p></div>",
);


$test["contentlangmeta"]=array(
'title'=>'rep_lang_content_lang_meta',
'contentlanguagep'=>'<meta http-equiv="Content-Language" content="ko" />',
'test'=>"<div class='test'>The page contains a meta element with the http-equiv attribute set to Content-Language.</div>",
);

$test["contentlangmeta2"]=array(
'title'=>'rep_lang_content_lang_meta',
'header'=>'Content-Language: ko',
'test'=>"<div class='test'>The HTTP header contains Content-Language: ko.</div>",
);

$test["httpLangMismatch"]=array(
'title'=>'rep_lang_http_mismatch',
'header'=>'Content-Language: fr',
'test'=>"<div class='test'>The HTTP header contains Content-Language: fr, but the html tag declares lang='en'.</div>",
);

$test["httpLangMatch"]=array(
'title'=>'httpLangMatch',
'htmlattributes'=>'lang="en-US"',
'header'=>'Content-Language: en-us',
'test'=>"<div class='test'>The HTTP header contains Content-Language: en-us, matching the html lang attribute.</div>",
);

$test["httpLangMultiple"]=array(
'title'=>'httpLangMultiple',
'htmlattributes'=>'lang="en"',
'header'=>'Content-Language: fr, en',
'test'=>"<div class='test'>The HTTP header contains Content-Language: fr, en, which includes the html lang value en.</div>",
);

$test["httpLangSubtag"]=array(
'title'=>'httpLangSubtag',
'htmlattributes'=>'lang="en-US"',
'header'=>'Content-Language: en',
'test'=>"<div class='test'>The HTTP header contains Content-Language: en, and the html lang attribute is en-US.</div>",
);

$test["hreflangTags"]=array(
'title'=>'hreflang language tags in info',
'htmlattributes'=>'',
'contentlanguagep'=>'<link rel="alternate" hreflang="en-us" href="/" /><link rel="alternate" hreflang="pt-br" href="/pt/" />',
'test'=>"<div class='test'><p lang='fr'>Bonjour</p><p><a hreflang='de' href='/de/'>Deutsch</a></p></div>",
);

$test["charsetInfo"]=array(
'title'=>'Testing info panel for charset',
'httpheader'=>'charset=utf-8',
'xmldeclaration'=>'<?xml version="1.0" encoding="utf-8"?>',
'metaencodingdecls'=>'<meta http-equiv="Content-Type" content="text/html; charset=utf-8" /><meta charset="utf-8" />',
'test'=>"<div class='test'>UTF-8 declared for HTTP, xml declaration and two metas.</div>",
);




# Character-based tests

# test nonnfc is in non-nfc.php
# open that with a non-normalizing editor!

$test["mixedNames"]=array(
'title'=>'ASCII, NFC and decomposed names on one element',
'test'=>'<p class="phrase café&#x9;cafe&#x301;" id="nin&#x303;o">Test</p>',
);

$test["hangulDecomposed"]=array(
'title'=>'Decomposed Hangul in an id and a class',
'defaultlang'=>'ko',
'test'=>"<p id=\"\u{1100}\u{1161}\" class=\"\u{1100}\u{1161}\u{11A8}\">가 각</p>".
	"<p id=\"가\u{11A8}\">각</p>",
);

$test["hangulComposed"]=array(
'title'=>'NFC Hangul in an id and a class',
'defaultlang'=>'ko',
'test'=>'<p id="가" class="각">가 각</p>'.
	"<p class=\"\u{1100} \u{1161}\">Separate jamo classes</p>",
);

$test["nonlatin"]=array(
'title'=>'rep_non_latin_chars',
'assert'=>"Tests recognition of non-ASCII characters",
'test'=>'<div class="test">
	<p title="Latin : Hungarian" class="phrase Nemzetköziesítés">Nemzetköziesítés Fejlesztési Terület, W3C</p>
    <p title="Myanmar: Burmese" class="လှွားကွန်">အပြည်ပြည်ဆိုင်ရာလှုပ်ရှားမှု၊ W3C</p>
    <p id="လွှားကွန်">အပြည်ပြည်ဆိုင်ရာလှုပ်ရှားမှု၊ W3C</p>
    <p title="Latin : Welsh" class="phrase" id="Terület">Gweithgaredd rhyngwladoli, W3C (Consortiwm y We Fyd-Eang)</p>
    <div title="Tamil" id="கோ">தணநஷசழ</p>
    <div class="கோ">தணநஷசழ</p>
    <div title="Vietnamese" class="cằn" >Đằm kởn ngế</p>
    <p id="cằn" >Đằm kởn ngế</p>
	</div>',
);




# Markup

$test["bitagsnoclass"]=array(
'title'=>'rep_markup_tags_no_class',
'test'=>'<div class="test"><p><b>This is bold text</b> but this is not. This is <b>bolded with no class attribute</b>, whereas <b class="control">this has a class attribute</b>.</p></div>',
);

$test["bitagsnoclass2"]=array(
'title'=>'rep_markup_tags_no_class',
'test'=>'<div class="test"><p><i>This is italic text</i> but this is not. This is <i>italicised with no class attribute</i>, whereas <i class="control">this has a class attribute</i>.</p></div>',
);

$test["ambiguousDateSlash"]=array(
'title'=>'Ambiguous date with slashes',
'defaultlang'=>'en-GB',
'test'=>'<time datetime="2026-04-03">03/04/2026</time>',
);

$test["ambiguousDateDot"]=array(
'title'=>'Ambiguous date with dots',
'test'=>'<time datetime="2026-03-04">3.4.2026</time>',
);

$test["ambiguousDateDash"]=array(
'title'=>'Ambiguous date with inline markup',
'test'=>'<time datetime="2026-12-01"> <span>1</span>-12-2026&nbsp;</time>',
);

$test["unambiguousDates"]=array(
'title'=>'Dates with only one interpretation',
'test'=>'<time datetime="2026-12-31">12/31/2026</time>
	<time datetime="2026-12-31">31/12/2026</time>
	<time datetime="2026-03-03">03/03/2026</time>
	<time datetime="2026-03-03">3.03.2026</time>
	<time datetime="2026-04-03">2026-04-03</time>
	<time datetime="2026-04-03">3 April 2026</time>',
);

$test["numericDateScope"]=array(
'title'=>'Numeric dates outside the displayed date',
'test'=>'<p>03/04/2026</p>
	<time>03/04/2026</time>
	<ins datetime="2026-04-03">03/04/2026</ins>
	<time datetime="03/04/2026">3 April 2026</time>
	<time datetime="2026-04-03">Updated 03/04/2026</time>',
);

$test["hiddenDates"]=array(
'title'=>'Dates outside the visible text',
'test'=>'<div hidden><time datetime="2026-04-03">03/04/2026</time></div>
	<time datetime="2026-04-03"><span hidden>03/04/2026</span></time>
	<time datetime="2026-04-03"><script type="text/plain">03/04/2026</script></time>
	<template><time datetime="2026-04-03">03/04/2026</time></template>',
);

$test["numericDateFormat"]=array(
'title'=>'Other numeric formats',
'test'=>'<time datetime="2026-04-03">00/04/2026</time>
	<time datetime="2026-04-03">03/00/2026</time>
	<time datetime="2026-04-03">03/04.2026</time>
	<time datetime="2026-04-03">03/04/26</time>
	<time datetime="15:04">15:04</time>',
);

$test["nestedbuttonanchor"]=array(
'title'=>'nested button in anchor inside a table cell',
'test'=>'<table><tbody><tr><td><a href="#"><button type="button">More information</button></a></td></tr></tbody></table>',
);


$test["dirIncorrect"]=array(
'title'=>'rep_markup_dir_incorrect',
'test'=>'<div class="test"><p>Here is some Arabic text: <span dir="rlm">نشاط التدويل، W3C</span>, <span dir="rtl">نشاط التدويل، W3C</span>.</p><p><p>Here is the same Arabic text with auto <span dir="automatic">نشاط التدويل، W3C</span>. And here is auto on a paragraph:</p><p dir="AUTO">نشاط التدويل، W3C</p></div>'
);

$test["bdoNoDir"]=array(
'title'=>'rep_markup_bdo_no_dir',
'test'=>'<div class="test"><p>A <bdo dir="rtl">bdo tag</bdo> exists <bdo>with no dir attribute</bdo>.</p><p><bdo dir="rtl">نشاط التدويل، W3C</bdo>.</p><p><bdo>نشاط التدويل، W3C</bdo></p></div>'
);

$test["bdoAuto"]=array(
'title'=>'rep_markup_bdo_auto',
'test'=>'<div class="test"><p>A <bdo dir="rtl">bdo tag</bdo> exists <bdo dir="auto">with no dir set to auto</bdo>.</p><p><bdo dir="rtl">نشاط التدويل، W3C</bdo>.</p><p><bdo dir="auto">نشاط التدويل، W3C</bdo></p></div>'
);

$test["rtlFloat"]=array(
'title'=>'rtlFloat',
'defaultlang'=>'en',
'htmldir'=>"dir='rtl'",
'test'=>'<div><p style="float: left">Test</p></div>',
);

$test["rtlAlign"]=array(
'title'=>'rtlAlign',
'defaultlang'=>'yi',
'test'=>'<div><p style="TEXT-ALIGN : RIGHT !important">Test</p></div>',
);

$test["rtlSpace"]=array(
'title'=>'rtlSpace',
'defaultlang'=>'ff-Adlm',
'test'=>'<div><p style="padding-right: 0">Test</p></div>',
);

$test["rtlOffset"]=array(
'title'=>'rtlOffset',
'defaultlang'=>'en',
'test'=>'<div dir="rtl"><p style="margin-left:2em">Test</p></div>',
);

$test["rtlBackground"]=array(
'title'=>'rtlBackground',
'defaultlang'=>'en',
'htmldir'=>"dir='rtl'",
'test'=>'<style>p { background-position: top right }</style>',
);

$test["rtlPosition"]=array(
'title'=>'rtlPosition',
'defaultlang'=>'en',
'htmldir'=>"dir='rtl'",
'test'=>'<div><p style="left: 0">Test</p></div>',
);

$test["rtlLogical"]=array(
'title'=>'rtlLogical',
'defaultlang'=>'ar',
'htmldir'=>"dir='rtl'",
'test'=>'<div><p style="text-align:start; margin-inline-start:1em; /* float:left */ background-position:center">Test</p></div>',
);

$test["ltrScript"]=array(
'title'=>'ltrScript',
'defaultlang'=>'ar-Latn',
'test'=>'<div><p style="float:right">Test</p></div>',
);

$test["ltrOverride"]=array(
'title'=>'ltrOverride',
'defaultlang'=>'ar',
'htmldir'=>"dir='rtl'",
'test'=>'<div dir="ltr"><p style="right:0">Test</p></div>',
);

$test["ltrLayout"]=array(
'title'=>'ltrLayout',
'defaultlang'=>'en',
'test'=>'<div><p style="float:left">Test</p></div>',
);

$test["dirDefaultRTL"]=array(
'title'=>'dir rtl in html tag',
'htmldir'=>"dir='rtl'",
'test'=>'<div class="test">Dir is set to rtl on html tag.</div>',
);

$test["dirDefaultLTR"]=array(
'title'=>'dir ltr in html tag',
'htmldir'=>"dir='ltr'",
'test'=>'<div class="test">Dir is set to rtl on html tag.</div>',
);

$test["noDirDefault"]=array(
'title'=>'no dir in html tag',
'test'=>'<div class="test">No dir is set on html tag.</div>',
);

$test["bogusDirEntities"]=array(
'title'=>'rep_markup_bogus_dir_entities',
'test'=>'<div class="test"><p>embedded &lre; ‫نشاط التدويل، W3C‬ &pdf; and &rle; ‫نشاط التدويل، W3C‬ &pdf;</p><p>isolated: &rli; ‫نشاط التدويل، W3C‬ &pdi; and &lri; ‫نشاط التدويل، W3C‬ &pdi; and &fsi; ‫نشاط التدويل، W3C‬ &pdi;</p><p>EMBEDDED &LRE; ‫نشاط التدويل، W3C‬ &PDF; AND &RLE; ‫نشاط التدويل، W3C‬ &PDF;</p><p>ISOLATED: &RLI; ‫نشاط التدويل، W3C‬ &PDI; AND &LRI; ‫نشاط التدويل، W3C‬ &PDI; AND &FSI; ‫نشاط التدويل، W3C‬ &PDI;</p>.</div>',
);

$test["dirControls"]=array(
'title'=>'rep_markup_dir_controls',
'test'=>'<div class="test"><p>embedded 
&#x202B;نشاط التدويل، W3C&#x202C;
&#x202A;نشاط التدويل، W3C&#x202C;
‫نشاط التدويل، W3C‬
‪نشاط التدويل، W3C‬
</p>.</div>',
);

$test["dirControls2"]=array(
'title'=>'rep_markup_dir_controls',
'test'=>'<div class="test"><p>isolated 
&#x2066;نشاط التدويل، W3C&#x2069;
&#x2067;نشاط التدويل، W3C&#x2069;
&#x2068;نشاط التدويل، W3C&#x2069;
⁦نشاط التدويل، W3C⁩
⁧نشاط التدويل، W3C⁩
⁨نشاط التدويل، W3C⁩
</p>.</div>',
);

$test["dirControls3"]=array(
'title'=>'rep_markup_dir_controls',
'test'=>'<div class="test"><p>overrides 
&#x202D;نشاط التدويل، W3C&#x202C;
&#x202E;نشاط التدويل، W3C&#x202C;
‭نشاط التدويل، W3C‬
‮نشاط التدويل، W3C‬
</p>.</div>',
);

$test["dirControls4"]=array(
'title'=>'rep_markup_dir_controls',
'test'=>'<div class="test"><p>rlm/lrm 
&#x200E;نشاط التدويل، W3C
&#x200F;نشاط التدويل، W3C
&lrm;نشاط التدويل، W3C
&rlm;نشاط التدويل، W3C
‎نشاط التدويل، W3C
‏نشاط التدويل، W3C
</p>.</div>',
);

$test["dirUnbalanced"]=array(
'title'=>'rep_markup_dir_controls',
'test'=>'<div class="test"><p>unbalanced escaped rli 
&#x2066;نشاط التدويل، W3C
⁦نشاط التدويل، W3C⁩
</p>.</div>',
);

$test["dirUnbalanced2"]=array(
'title'=>'rep_markup_dir_controls',
'test'=>'<div class="test"><p>unbalanced rli codepoint
&#x2066;نشاط التدويل، W3C&#x2069;
⁦نشاط التدويل، W3C
</p>.</div>',
);

$test["controlEscapes"]=array(
'title'=>'rep_markup_control_escapes',
'test'=>'<div class="test"><p>controls: &#x80; &#128; &#x98; &#x09;  &#0008; &#x0008;</p>.</div>',
);

$test["translateIncorrect"]=array(
'title'=>'rep_markup_translate_incorrect',
'test'=>'<div class="test"><p>A translate attribute is set to <span translate="maybe">maybe</span>.</p><p>Here are the controls, set to <span translate="no">no and <span translate="yes">yes</span></span>.</p>
</div>',
);

$test["dirDefault"]=array(
'title'=>'rep_markup_dir_default',
'defaultlang'=>"he",
'test'=>"<div class='test'><p dir='rtl'>Primary language set to he. No dir on html.</p></div>",
);

$test["dirDefault2"]=array(
'title'=>'rep_markup_dir_default',
'defaultlang'=>"ar-aao",
'test'=>"<div class='test' dir='rtl'><p>Primary language set to ar-aao. No dir on html.</p></div>",
);

$test["dirDefault3"]=array(
'title'=>'rep_markup_dir_default',
'defaultlang'=>"ku-Arab",
'test'=>"<div class='test' dir='rtl'><p>Primary language set to ku-Arab. No dir on html.</p></div>",
);

$test["dirDefault4"]=array(
'title'=>'rep_markup_dir_default',
'defaultlang'=>"ku-Arab-IR",
'test'=>"<div class='test' dir='rtl'><p>Primary language set to ku-Arab-IR. No dir on html.</p></div>",
);


$test["noDir"]=array(
'title'=>'rep_markup_no_dir',
'defaultlang'=>"ku-Arab-IR",
'test'=>"<div class='test'><p>Primary language set to ku-Arab-IR. No dir at all.</p></div>",
);


$test["cssDirection"]=array(
'title'=>'rep_markup_css_direction',
'test'=>"<p style='direction: rtl;' title='1 of 3'>Primary language set to ku-Arab-IR. No dir on html.</p>".
"<p style='direction: ltr;' title='2 of 3'>Primary language set to ku-Arab-IR. No dir on html.</p>".
"<p style='direction:rtl;' title='3 of 3'>Primary language set to ku-Arab-IR. No dir on html.</p>".
"<p style='text-align:left;' title='3 of 3'>Primary language set to ku-Arab-IR. No dir on html.</p></div>",
);

$test["surrogateEscapes"]=array(
'title'=>'rep_markup_surrogate_escapes',
'test'=>"<p>Gothic &#x10330; and &#66352;.</p>".
"<p>Gothic &#xD800;&#xDF30;.</p>".
"<p>Emoji &#x1F375; and &#127861;.</p>".
"<p>Emoji &#xD83C;&#xDF75;.</p>".
"</div>",
);

$test["align"]=array(
'title'=>'rep_markup_align',
'test'=>"<div class='test' align='right'>This div uses the align attribute.</div>",
);



?>
