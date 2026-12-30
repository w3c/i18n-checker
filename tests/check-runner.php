<?php
// Run with php tests/check-runner.php.
if (PHP_SAPI !== 'cli')
	exit(1);

require_once(__DIR__.'/../src/class.CheckRunner.php');
require_once(PATH_SRC.'/class.Test.php');

function expectResult($condition, $message) {
	if (!$condition) {
		fwrite(STDERR, $message."\n");
		exit(1);
	}
}

$html = '<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Test</title></head><body>Test</body></html>';
$httpInfo = array(
	'url' => 'https://example.org/',
	'content_type' => 'text/html; charset=windows-1252',
	'content_language' => 'fr'
);

// The web page may already have a format or upload warning before checking starts.
Message::addMessage(MSG_LEVEL_WARNING, 'Earlier warning');
$_SERVER['HTTP_ACCEPT_LANGUAGE'] = 'en, fr;q=0.5';
$web = CheckRunner::runForWeb($html, $httpInfo, 'application/xhtml+xml');
expectResult($web->completed && $web->reports['rep_charset_conflict']->severity === REPORT_LEVEL_ERROR,
	'A validation error should still produce a completed result.');
expectResult($web->information['mimetype']->display_value === 'application/xhtml+xml'
	&& $web->information['lang_http']->values[0]['values'] === array('fr')
	&& $web->information['headers_accept_language']->values[0]['values'] === array('en', 'fr'),
	'The MIME override, response metadata and request headers should be independent.');
expectResult(count($web->messages) === 1 && $web->messages[0]->type === MSG_LEVEL_WARNING
	&& count(Message::$messages) === 2 && Message::$messages[0]->message === 'Earlier warning'
	&& Message::$messages[1] === $web->messages[0], 'Web warnings should be preserved in order.');

$local = CheckRunner::run($html);
expectResult($local->completed && !$local->reports && !$local->messages
	&& $local->information['charset_http']->display_value === 'charset_na_upload'
	&& $local->information['headers_accept_language']->values[0]['values'] === null,
	'A local check should start with no reports, messages or HTTP headers.');
expectResult(Report::$reports === $web->reports && Information::$infos === $web->information
	&& count(Message::$messages) === 2 && isset($web->reports['rep_charset_conflict']),
	'Running another check should leave the first result and the web page intact.');

// Two affected tags, but this report displays no source examples.
CheckRunner::runForWeb(str_replace('Test</body>', '<b>One</b><b>Two</b></body>', $html), null);
$test = array_fill_keys(Conf::get('test_info_categories'), null);
foreach (array('tags:2,codes:0' => true, 'tags:1' => false, 'codes:1' => false) as $condition => $expected) {
	$test['reports'] = Test::getReportChecks('rep_markup_tags_no_class_b{'.$condition.'}');
	expectResult(Test::checkResult($test)['success'] === $expected, "Incorrect result for $condition.");
}
