<?php
require_once(__DIR__.'/class.PlainText.php');

/** File annotations and a bounded step summary for GitHub Actions. */
final class GitHubFormatter {
	private $rows = '';
	private $omitted = 0;

	public function report(string $path, CheckResult $result, bool $advice): void {
		foreach ($result->messages as $message)
			$this->annotate($path, $message->type, 'i18n-checker', PlainText::message($message));
		foreach ($result->reports as $report) {
			$text = PlainText::fromHtml($report->title);
			if ($advice)
				$text .= "\n".implode("\n", PlainText::advice($report));
			$this->annotate($path, $report->severity, $report->id, $text);
		}
	}

	private function annotate(string $path, string $severity, string $title, string $text): void {
		// Match the Actions toolkit's escaping for command data and properties.
		$escape = array('%' => '%25', "\r" => '%0D', "\n" => '%0A');
		$properties = $escape + array(':' => '%3A', ',' => '%2C');
		$level = $severity === 'info' ? 'notice' : $severity;
		$file = $path === '-' ? '' : 'file='.strtr($path, $properties).',';
		echo '::'.$level.' '.$file.'title='.strtr($title, $properties).'::'.strtr($text, $escape)."\n";

		// Use an HTML table so file names and advice cannot inject Markdown or HTML.
		$cells = array_map(static function ($value) {
			return str_replace(array("\r", "\n"), array('', '<br>'), htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
		}, array($path, $severity, $title, $text));
		$row = '<tr><td>'.implode('</td><td>', $cells)."</td></tr>\n";
		// Leave room for the heading and totals under GitHub's 1 MiB per-step limit.
		if (strlen($this->rows) + strlen($row) <= 1000000)
			$this->rows .= $row;
		else
			$this->omitted++;
	}

	public function finish(string $totals): void {
		$file = getenv('GITHUB_STEP_SUMMARY');
		if (!$file)
			return;
		$body = "### W3C Internationalization Checker\n\n".$totals."\n\n";
		if ($this->rows !== '')
			$body .= "<table>\n<tr><th>File</th><th>Severity</th><th>Rule</th><th>Message</th></tr>\n".$this->rows."</table>\n";
		if ($this->omitted)
			$body .= "\nSee the log for ".$this->omitted." more messages.\n";
		if (file_put_contents($file, $body, FILE_APPEND) === false)
			throw new RuntimeException('Could not write the GitHub step summary.');
	}
}
