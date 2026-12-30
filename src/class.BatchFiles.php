<?php
/** Local inputs for a batch check, in argument order and sorted within directories. */
final class BatchFiles {
	private $include;
	private $exclude;

	public function __construct(array $include, array $exclude) {
		$this->include = array_map(self::class.'::pattern', $include ?: array('*.html', '*.htm', '*.xhtml'));
		$this->exclude = array_map(self::class.'::pattern', array_merge(array('.git', 'node_modules'), $exclude));
	}

	// A pattern without a slash matches the name at any depth. Others start at the input directory.
	private static function pattern(string $glob): string {
		$glob = rtrim($glob, '/');
		$prefix = str_contains($glob, '/') ? '^' : '(?:^|/)';
		return '~'.$prefix.strtr(preg_quote($glob, '~'), array(
			'\*\*/' => '(?:.*/)?', '\*\*' => '.*', '\*' => '[^/]*', '\?' => '[^/]'
		)).'$~isuD';
	}

	private static function matches(array $patterns, string $path): bool {
		foreach ($patterns as $pattern) {
			if (preg_match($pattern, $path))
				return true;
		}
		return false;
	}

	/** Yield [display path, optional discovery error]. Keep going after a bad input. */
	public function inputs(array $paths, ?string $workspace = null): Generator {
		$seen = array();
		foreach ($paths as $path) {
			$root = realpath($path);
			if ($root === false) {
				yield array($path, "Expected a local file or directory: $path");
				continue;
			}
			if ($workspace !== null) {
				if ($root !== $workspace && !str_starts_with($root, $workspace.DIRECTORY_SEPARATOR)) {
					yield array($path, 'The input is outside the GitHub workspace.');
					continue;
				}
				$path = $root === $workspace ? '.' : substr($root, strlen($workspace) + 1);
			}
			$path = str_replace(DIRECTORY_SEPARATOR, '/', $path);
			if (!is_dir($root)) {
				if (!isset($seen[$root]))
					yield array($path, null);
				$seen[$root] = true;
				continue;
			}
			$prefix = rtrim($path, '/');
			$matched = false;
			foreach ($this->walk($root, '') as [$relative, $error]) {
				$matched = true;
				$key = $root.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $relative);
				if (!isset($seen[$key])) {
					$seen[$key] = true;
					yield array($prefix === '.' ? $relative : $prefix.'/'.$relative, $error);
				}
			}
			if (!$matched)
				yield array($path, 'No files matched the batch filters.');
		}
	}

	private function walk(string $root, string $prefix): Generator {
		$directory = $root.'/'.$prefix;
		if (!is_readable($directory) || ($names = scandir($directory)) === false) {
			yield array($prefix, 'Could not read directory.');
			return;
		}
		foreach ($names as $name) {
			if ($name === '.' || $name === '..')
				continue;
			$relative = $prefix.$name;
			$file = $root.'/'.$relative;
			if (is_link($file) || self::matches($this->exclude, $relative))
				continue;
			if (is_dir($file)) {
				if (!self::matches($this->exclude, $relative.'/'))
					yield from $this->walk($root, $relative.'/');
			} elseif (is_file($file) && self::matches($this->include, $relative)) {
				yield array($relative, null);
			}
		}
	}
}
