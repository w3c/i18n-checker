<?php
// Run with php tests/cli.php or php tests/cli.php dist/i18n-checker.phar.
if (PHP_SAPI !== 'cli')
	exit(1);

require_once(__DIR__.'/../src/version.php');

function expectCli($condition, $message) {
	if (!$condition) {
		fwrite(STDERR, $message."\n");
		exit(1);
	}
}

$cli = $argv[1] ?? __DIR__.'/../bin/i18n-checker';
expectCli(is_file($cli), "CLI not found: $cli");
define('CHECKER_CLI', realpath($cli));

function runCli(array $args, string $input = ''): array {
	$command = array_merge(array(PHP_BINARY, CHECKER_CLI), $args);
	$process = proc_open($command, array(
		array('pipe', 'r'), array('pipe', 'w'), array('pipe', 'w')
	), $pipes, __DIR__);
	expectCli(is_resource($process), 'Could not start the checker.');
	fwrite($pipes[0], $input);
	fclose($pipes[0]);
	$stdout = stream_get_contents($pipes[1]);
	$stderr = stream_get_contents($pipes[2]);
	fclose($pipes[1]);
	fclose($pipes[2]);
	return array(proc_close($process), $stdout, $stderr);
}

// A named reference exercises the HTML parser's bundled character table.
$html = '<!doctype html><html lang="en"><meta charset="utf-8"><title>A &amp; B</title>';
list($status, $stdout, $stderr) = runCli(array('--format=json', '-'), $html);
expectCli($status === 0 && $stderr === '', 'Reading stdin should succeed. '.$stderr);
$result = json_decode($stdout, false, 512, JSON_THROW_ON_ERROR);
expectCli($result->version === 1 && $result->completed && !$result->reports && !$result->messages
	&& $result->information->lang_attr_lang === array('en') && $result->information->charset_http === null,
	'Expected one clean v1 result without HTTP metadata.');

$mixed = $html."<p class='phrase café\tcafe\u{0301}' id='nin\u{0303}o'>Test</p>";
list($status, $stdout, $stderr) = runCli(array('--json', '--fail-on=warning', '-'), $mixed);
$result = json_decode($stdout, false, 512, JSON_THROW_ON_ERROR);
expectCli($status === 1 && $stderr === '' && $result->completed
	&& $result->information->classId_non_ascii === array('café', "cafe\u{0301}", "nin\u{0303}o")
	&& $result->information->classId_non_nfc === array("cafe\u{0301}", "nin\u{0303}o")
	&& $result->reports[0]->id === 'rep_latin_non_nfc' && $result->reports[0]->severity === 'warning',
	'Check each class name and ID separately and preserve the original Unicode sequences.');
$normalized = $html.'<p class="phrase café" id="niño">Test</p>';
list($status, $stdout, $stderr) = runCli(array('--json', '--fail-on=warning', '-'), $normalized);
$result = json_decode($stdout, false, 512, JSON_THROW_ON_ERROR);
expectCli($status === 0 && $stderr === '' && $result->completed && !$result->reports
	&& $result->information->classId_non_ascii === array('café', 'niño')
	&& $result->information->classId_non_nfc === array(),
	'Normalized non-ASCII names should not trigger the non-NFC warning.');

$warning = str_replace(' lang="en"', '', $html);
list($status, $stdout, $stderr) = runCli(array('--json', '-'), $warning);
$result = json_decode($stdout, false, 512, JSON_THROW_ON_ERROR);
expectCli($status === 0 && $stderr === '' && $result->reports[0]->id === 'rep_lang_no_lang_attr'
	&& $result->reports[0]->severity === 'warning', 'Warnings should be reported without failing by default.');

$error = str_replace('<meta charset="utf-8">', '', $html);
list($status, $stdout, $stderr) = runCli(array('--json', '-'), $error);
$result = json_decode($stdout, false, 512, JSON_THROW_ON_ERROR);
expectCli($status === 1 && $stderr === '' && $result->completed && $result->reports[0]->id === 'rep_charset_none',
	'An error-level report should return 1 with a completed JSON result.');

$path = '../doc/blank.html';
list($status, $stdout, $stderr) = runCli(array('--json', '--', $path));
expectCli($stderr === '' && json_decode($stdout, false, 512, JSON_THROW_ON_ERROR)->completed
	&& runCli(array('--json', '-'), file_get_contents(__DIR__.'/'.$path)) === array($status, $stdout, $stderr),
	'Files relative to the calling directory and stdin should give identical results.');

foreach (array('missing.html', '.', 'https://example.org/', 'php://input', '-') as $invalid) {
	list($status, $stdout, $stderr) = runCli(array('--json', $invalid));
	$result = json_decode($stdout, false, 512, JSON_THROW_ON_ERROR);
	expectCli($status === 2 && !$result->completed && !$result->reports && $result->messages[0]->severity === 'error'
		&& $result->messages[0]->message !== '', "Expected an incomplete JSON result for $invalid.");
}

$missing = 'pages/<draft> &amp; 雪.html';
list($status, $stdout, $stderr) = runCli(array('--json', $missing));
expectCli($status === 2 && strpos(json_decode($stdout)->messages[0]->message, $missing) !== false,
	'Error messages should preserve filenames literally.');

expectCli(runCli(array('--version')) === array(0, 'i18n-checker '.I18N_CHECKER_VERSION."\n", ''),
	'The checker version should be printed to stdout without a document.');
list($status, $stdout, $stderr) = runCli(array('--help'));
expectCli($status === 0 && $stderr === '' && strpos($stdout, '--format=json') !== false
	&& strpos($stdout, 'stdin') !== false && strpos($stdout, '--version') !== false,
	'Help should describe JSON, stdin and --version.');
foreach (array(array(), array('-', '-'), array('--unknown', '-'), array('--format=xml', '-'),
	array('--fail-on=none', '-'), array('--mimetype=text', '-')) as $args) {
	list($status, $stdout, $stderr) = runCli($args, $html);
	expectCli($status === 2 && $stdout === '' && strpos($stderr, '--help') !== false,
		'Invalid arguments should give a usage error on stderr.');
}

list($status, $stdout, $stderr) = runCli(array('-'), $warning);
expectCli($status === 0 && $stderr === '' && strpos($stdout, 'warning') !== false
	&& strpos($stdout, 'rep_lang_no_lang_attr') !== false && strpos($stdout, '<code') === false
	&& strpos($stdout, '{') === false, 'Text output should include readable findings with rule IDs.');
list($status, $stdout, $stderr) = runCli(array('--format=text', '-'), $html);
expectCli($status === 0 && $stderr === '' && strpos($stdout, 'No issues') !== false,
	'A clean text check should print a short confirmation.');
list($status, $stdout, $stderr) = runCli(array('missing.html'));
expectCli($status === 2 && $stdout === '' && strpos($stderr, 'missing.html') !== false,
	'A text-mode read failure should identify the file on stderr.');

list($status, $stdout, $stderr) = runCli(array('--json', '--advice', '--brief', '-'), $warning);
expectCli($status === 0 && $stderr === '', 'The CLI should offer concise JSON with repair advice.');
$result = json_decode($stdout, false, 512, JSON_THROW_ON_ERROR);
expectCli($result->information instanceof stdClass && !(array) $result->information
	&& $result->reports[0]->id === 'rep_lang_no_lang_attr' && $result->reports[0]->locations === array()
	&& $result->reports[0]->advice[0] === 'Add a lang attribute to the html tag that indicates the default language of your page.'
	&& $result->reports[0]->advice[1] === "Example: <html lang='de'>",
	'Brief JSON should preserve the v1 structure and include requested plain-text advice.');
list($status, $stdout, $stderr) = runCli(array('--advice', '-'), $error);
expectCli($status === 1 && $stderr === '' && strpos($stdout, 'Add information to indicate the character encoding') !== false,
	'Text output should also support single-paragraph advice.');

list($status, $stdout, $stderr) = runCli(array('--fail-on=warning', '--json', '-'), $warning);
expectCli($status === 1 && $stderr === '' && json_decode($stdout)->reports[0]->severity === 'warning',
	'A stricter exit threshold should leave reported severity unchanged.');
$bom = "\xEF\xBB\xBF".$html;
list($status, $stdout, $stderr) = runCli(array('--json', '--fail-on=warning', '-'), $bom);
expectCli($status === 0 && $stderr === '' && json_decode($stdout)->information->charset_bom === array('UTF-8')
	&& runCli(array('--json', '--fail-on=info', '-'), $bom) === array(1, $stdout, ''),
	'Keep BOM bytes and allow info findings to fail a check only when requested.');
list($status, $stdout, $stderr) = runCli(array('--json', '--mimetype=xml', '-'), $html);
$result = json_decode($stdout, false, 512, JSON_THROW_ON_ERROR);
expectCli($result->completed && $result->information->mimetype === 'application/xhtml+xml'
	&& $result->information->charset_http === null && $result->messages[0]->severity === 'warning',
	'An XML override should preserve local input semantics and checker messages.');

list($status, $stdout, $stderr) = runCli(array('--json', '-'), "\xEF\xBB");
expectCli($status === 1 && $stderr === '' && json_decode($stdout, false, 512, JSON_THROW_ON_ERROR)->completed,
	'A truncated BOM should not cause a PHP warning or corrupt the result.');
foreach (array('UTF-16BE' => "\xFE\xFF", 'UTF-16LE' => "\xFF\xFE") as $encoding => $prefix) {
	list($status, $stdout, $stderr) = runCli(array('--json', '-'), $prefix.mb_convert_encoding($html, $encoding, 'UTF-8'));
	$result = json_decode($stdout, false, 512, JSON_THROW_ON_ERROR);
	expectCli($result->completed && $result->information->charset_bom === array($encoding)
		&& $result->information->lang_attr_lang === array('en'), "Preserve and decode $encoding input.");
}
