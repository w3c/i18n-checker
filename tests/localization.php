<?php
// Run with php tests/localization.php [language].
if (PHP_SAPI !== 'cli')
	exit(1);

function readCatalogue($locale) {
	$file = __DIR__.'/../langs/'.$locale.'.properties';
	$entries = parse_ini_file($file);
	if ($entries === false)
		exit(1);

	// parse_ini_file silently overwrites repeated scalar keys.
	$seen = array();
	foreach (file($file) as $line => $text) {
		if (!preg_match('/^\s*([\w-]+)(\[\])?\s*=/', $text, $match))
			continue;
		$key = $match[1];
		$array = isset($match[2]);
		if (isset($seen[$key]) && (!$array || !$seen[$key])) {
			fwrite(STDERR, "$locale: duplicate key $key on line ".($line + 1)."\n");
			exit(1);
		}
		$seen[$key] = $array;
	}
	return $entries;
}

function checkCatalogue($locale, $english, $complete) {
	$translation = readCatalogue($locale);
	$failed = false;
	foreach (array_keys($english + $translation) as $key) {
		$source = $english[$key] ?? null;
		$target = $translation[$key] ?? null;
		if (!$complete && $source !== null && ($target === null || ($target === '' && !is_array($source))))
			continue;
		$valid = $source !== null && $target !== null && is_array($source) === is_array($target)
			&& array_keys((array) $source) === array_keys((array) $target);
		if ($valid) {
			foreach ((array) $source as $i => $value) {
				$text = ((array) $target)[$i];
				preg_match_all('/%\d+/', $value, $expected);
				preg_match_all('/%\d+/', $text, $actual);
				sort($expected[0]);
				sort($actual[0]);
				if (trim($text) === '' || $expected !== $actual)
					$valid = false;
			}
		}
		if (!$valid) {
			fwrite(STDERR, "$locale: $key\n");
			$failed = true;
		}
	}
	return !$failed;
}

$english = readCatalogue('en');
if (isset($argv[1])) {
	if (!preg_match('/^[a-zA-Z0-9-]+$/D', $argv[1]))
		exit(1);
	exit(checkCatalogue($argv[1], $english, true) ? 0 : 1);
}

require_once __DIR__.'/../src/class.Conf.php';
require_once PATH_SRC.'/class.Language.php';

$failed = false;
foreach (array_unique(array_merge(Language::PUBLISHED, array_keys(Language::$languages))) as $locale) {
	if (!checkCatalogue($locale, $english, in_array($locale, Language::PUBLISHED, true)))
		$failed = true;
}

$default = Conf::get('default_language');
foreach (array(
	// Explicit choice, Accept-Language, expected locale.
	array('zh-Hans', 'en', 'zh-Hans'),
	array('en', 'zh-CN', 'en'),
	array('invalid', 'zh-CN', $default),
	array(null, '', $default),
	array(null, 'zz', $default),
	array(null, 'zh', 'zh-Hans'),
	array(null, 'zh-CN', 'zh-Hans'),
	array(null, 'zh-SG', 'zh-Hans'),
	array(null, 'zh-Hans-CN', 'zh-Hans'),
	array(null, 'zh-TW', $default),
	array(null, 'en;q=0.5, zh-CN;q=0.9', 'zh-Hans'),
	array(null, 'zh-CN;q=0, *;q=1', 'en'),
	array(null, 'en;q=0, *;q=1', 'zh-Hans'),
) as list($choice, $header, $expected)) {
	$_REQUEST = array('lang' => $choice);
	$_SERVER['HTTP_ACCEPT_LANGUAGE'] = $header;
	Language::_init();
	if (Language::$lang !== $expected) {
		fwrite(STDERR, "lang=$choice Accept-Language=$header: expected $expected, got ".Language::$lang."\n");
		$failed = true;
	}
}

// Preview a draft and verify both scalar and whole-report fallback.
$_REQUEST = array('lang' => 'fr');
Language::_init();
$draft = readCatalogue('fr');
foreach ($english as $key => $source) {
	$expected = isset($draft[$key]) && $draft[$key] !== '' ? $draft[$key] : $source;
	if ((Language::$language[$key] ?? null) !== $expected) {
		fwrite(STDERR, "fr: incorrect translation or fallback for $key\n");
		$failed = true;
	}
}
exit($failed ? 1 : 0);
