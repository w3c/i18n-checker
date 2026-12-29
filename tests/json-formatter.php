<?php
// Run with php tests/json-formatter.php.
if (PHP_SAPI !== 'cli')
	exit(1);

$_REQUEST['lang'] = 'en';
require_once(__DIR__.'/../src/class.CheckRunner.php');
require_once(PATH_SRC.'/class.JsonFormatter.php');

function expectJson($condition, $message) {
	if (!$condition) {
		fwrite(STDERR, $message."\n");
		exit(1);
	}
}

function formattedResult(CheckResult $result) {
	return json_decode(JsonFormatter::format($result), false, 512, JSON_THROW_ON_ERROR);
}

// Decode as objects so an empty map cannot silently become a list.
$empty = formattedResult(new CheckResult(false, array(), array(), array()));
expectJson($empty->version === 1 && $empty->completed === false
	&& $empty->reports === array() && $empty->messages === array()
	&& $empty->information instanceof stdClass && (array) $empty->information === array(),
	'An incomplete result should keep the v1 array and object types.');

$html = '<!doctype html><html><head><meta charset="utf-8"><title>Test</title></head><body><b>Test</b></body></html>';
$httpInfo = array(
	'url' => 'https://example.org/',
	'content_type' => 'text/html; charset=windows-1252',
	'content_language' => 'en, fr'
);
$checked = formattedResult(CheckRunner::run($html, $httpInfo));
expectJson($checked->completed === true && is_array($checked->reports) && $checked->messages === array(),
	'Validation errors should be reports on a completed check.');
$reports = array_column($checked->reports, null, 'id');
expectJson(isset($reports['rep_charset_conflict'], $reports['rep_lang_no_lang_attr'], $reports['rep_markup_tags_no_class_b'])
	&& $reports['rep_charset_conflict']->severity === 'error'
	&& $reports['rep_lang_no_lang_attr']->severity === 'warning'
	&& $reports['rep_markup_tags_no_class_b']->severity === 'info',
	'Reports should keep their rule IDs and severities.');
expectJson($reports['rep_lang_no_lang_attr']->message === 'The html tag has no language attribute'
	&& $reports['rep_lang_no_lang_attr']->locations === array()
	&& $reports['rep_markup_tags_no_class_b']->message === 'b tags found with no class attribute',
	'Report messages should be plain text with placeholders expanded and no invented locations.');

// The legacy Message constructor HTML-escapes the entire translated message.
Message::addMessage(MSG_LEVEL_WARNING, "L'été & 冬");
Message::addMessage(MSG_LEVEL_ERROR, 'See <a href="https://example.org/">A &amp; B</a>.');
$failure = new CheckResult(false, array(), array(), Message::$messages);
Message::clearMessages();
$failed = formattedResult($failure);
expectJson($failed->completed === false && $failed->reports === array() && $failed->messages == array(
	(object) array('severity' => 'warning', 'message' => "L'été & 冬"),
	(object) array('severity' => 'error', 'message' => 'See A & B.')
), 'Run messages should preserve order and Unicode, without HTML markup or escaping.');

$local = formattedResult(CheckRunner::run(
	'<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Test</title></head><body>Test</body></html>'
));
expectJson($local->completed === true && $local->reports === array() && $local->messages === array(),
	'A clean local check should have no reports or run messages.');
$info = $local->information;
expectJson(isset($info->dtd) && $info->dtd === 'HTML5' && $info->mimetype === 'text/html'
	&& $info->charset_meta === array('utf-8') && $info->lang_attr_lang === array('en')
	&& property_exists($info, 'charset_http') && $info->charset_http === null
	&& property_exists($info, 'lang_http') && $info->lang_http === null,
	'Local information should contain document values and mark HTTP metadata as unavailable.');
expectJson($checked->information->charset_http === array('windows-1252')
	&& $checked->information->lang_http === array('en', 'fr')
	&& $checked->information->lang_attr_lang === array(),
	'HTTP information and declared values should be lists even for single or absent values.');
$response = formattedResult(CheckRunner::run($html, array('content_type' => 'text/html; charset=utf-8')));
expectJson($response->information->charset_http === array('utf-8') && $response->information->lang_http === array(),
	'A response without a URL should retain the supplied charset and distinguish a missing language header.');
$blank = formattedResult(CheckRunner::run(str_replace('charset="utf-8"', 'charset=""', $html)));
expectJson($blank->information->charset_meta === array(''),
	'An explicitly empty charset should remain distinct from an absent declaration.');

$summary = CheckRunner::run('<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Test</title></head>'
	.'<body><p lang="en">Test</p><p lang="fr" class="雪&amp;été">été&rlm;&rlm;</p><bdi>abc</bdi></body></html>');
$details = formattedResult($summary)->information;
expectJson($details->lang_tags === array('en', 'fr') && $details->classId_non_ascii === array('雪&été'),
	'Language tags should be a dense list and document text should retain its original characters.');
expectJson((array) $details->dir_controls === array('&rlm' => 2)
	&& (array) $details->classId_i18n_attributes === array('lang' => 3)
	&& (array) $details->classId_i18n_elements === array('bdi' => 1)
	&& $info->dir_controls instanceof stdClass && (array) $info->dir_controls === array(),
	'Counts should be objects with numeric values, including when no controls are present.');

$headers = array('HTTP_ACCEPT_LANGUAGE' => "fr, x-\xff");
$invalid = formattedResult(CheckRunner::run($html, null, null, $headers));
expectJson($invalid->information->headers_accept_language === array('fr', "x-\u{FFFD}"),
	'A malformed byte in a header should not prevent JSON output.');
