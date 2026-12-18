<?php
// Run with php tests/localization.php [language].
$dir = __DIR__.'/../langs/';
$locale = $argv[1] ?? 'zh-Hans';
if (!preg_match('/^[a-zA-Z0-9-]+$/D', $locale))
	exit(1);
$english = parse_ini_file($dir.'en.properties');
$translation = parse_ini_file($dir.$locale.'.properties');
if ($english === false || $translation === false)
	exit(1);

$failed = false;
foreach (array_unique(array_merge(array_keys($english), array_keys($translation))) as $key) {
	$source = $english[$key] ?? null;
	$target = $translation[$key] ?? null;
	$valid = $source !== null && $target !== null && is_array($source) === is_array($target)
		&& count((array) $source) === count((array) $target);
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
exit($failed ? 1 : 0);
