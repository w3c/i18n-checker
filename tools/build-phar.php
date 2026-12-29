<?php
// Run with php -d phar.readonly=0 tools/build-phar.php.
if (PHP_SAPI !== 'cli')
	exit(1);

if (!extension_loaded('phar')) {
	fwrite(STDERR, "Building the CLI requires the PHP Phar extension.\n");
	exit(1);
}
if (!Phar::canWrite()) {
	fwrite(STDERR, "Run php -d phar.readonly=0 tools/build-phar.php to enable PHAR creation for this build.\n");
	exit(1);
}

$root = dirname(__DIR__);
$dist = $root.'/dist';
if (!is_dir($dist) && !mkdir($dist))
	exit(1);

$paths = array(
	'bin/i18n-checker',
	'conf/i18n.conf.dist',
	'langs/en.properties',
	'lib/html5lib/named-character-references.ser',
	'lib/log4php/xml/log4php.dtd',
	'LICENSE.html'
);
foreach (array('src', 'lib/html5lib', 'lib/log4php') as $dir) {
	$files = new RecursiveDirectoryIterator($root.'/'.$dir, FilesystemIterator::SKIP_DOTS);
	foreach (new RecursiveIteratorIterator($files) as $file) {
		if (!$file->isLink() && $file->isFile() && $file->getExtension() === 'php')
			$paths[] = str_replace(DIRECTORY_SEPARATOR, '/', substr($file->getPathname(), strlen($root) + 1));
	}
}
sort($paths);

// Start with a fresh archive so files removed from the build cannot linger.
$temporary = $dist.'/i18n-checker-'.bin2hex(random_bytes(8)).'.phar';
$phar = new Phar($temporary);
$phar->startBuffering();
foreach ($paths as $path)
	$phar->addFile($root.'/'.$path, $path);
$phar->setSignatureAlgorithm(Phar::SHA256);
$phar->setStub(<<<'STUB'
#!/usr/bin/env php
<?php
Phar::mapPhar('i18n-checker.phar');
require 'phar://i18n-checker.phar/bin/i18n-checker';
__HALT_COMPILER();
STUB);
$phar->stopBuffering();
unset($phar);

if (!chmod($temporary, 0755) || !rename($temporary, $dist.'/i18n-checker.phar'))
	exit(1);
echo "Built dist/i18n-checker.phar\n";
