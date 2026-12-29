<?php
require_once(__DIR__.'/class.CheckResult.php');

final class JsonFormatter {
	public static function format(CheckResult $result): string {
		$reports = array();
		foreach ($result->reports as $report) {
			$reports[] = array(
				'id' => $report->id,
				'severity' => $report->severity,
				'message' => self::plainText($report->title),
				'locations' => array()
			);
		}

		$information = array();
		foreach ($result->information as $id => $info)
			$information[$id] = self::informationValue($info);

		$messages = array();
		foreach ($result->messages as $message) {
			// Message escapes its entire contents, including any translated markup.
			$text = htmlspecialchars_decode($message->message, ENT_QUOTES | ENT_HTML5);
			$messages[] = array(
				'severity' => $message->type,
				'message' => self::plainText($text)
			);
		}

		return json_encode(array(
			'version' => 1,
			'completed' => $result->completed,
			'reports' => $reports,
			'information' => (object) $information,
			'messages' => $messages
		), JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
	}

	private static function informationValue(Information $info) {
		// Only these two rows store a literal in place of a translation key.
		if ($info->title === 'dtd' || $info->title === 'mimetype')
			return $info->display_value;

		$row = $info->values[0] ?? array();
		if (($row['available'] ?? true) === false)
			return null;

		// Summary rows also have HTML in 'values'. Use the original data instead.
		if (isset($row['tags']))
			return array_values($row['tags']);
		if (isset($row['counts']))
			return (object) array_filter($row['counts']);

		// Preserve explicit empty strings. A missing value contributes no entries.
		$values = array();
		foreach ((array) $info->values as $item) {
			foreach ((array) $item['values'] as $value)
				$values[] = $value;
		}
		return $values;
	}

	private static function plainText(string $html): string {
		return trim(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
	}
}
