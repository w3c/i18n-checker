<?php
require_once(__DIR__.'/class.CheckResult.php');
require_once(__DIR__.'/class.PlainText.php');

final class JsonFormatter {
	public static function format(CheckResult $result, bool $includeAdvice = false, bool $includeInformation = true, ?string $path = null): string {
		$reports = array();
		foreach ($result->reports as $report) {
			$item = array(
				'id' => $report->id,
				'severity' => $report->severity,
				'message' => PlainText::fromHtml($report->title),
				'locations' => array()
			);
			if ($includeAdvice)
				$item['advice'] = PlainText::advice($report);
			$reports[] = $item;
		}

		$information = array();
		if ($includeInformation) {
			foreach ($result->information as $id => $info)
				$information[$id] = self::informationValue($info);
		}

		$messages = array();
		foreach ($result->messages as $message) {
			$messages[] = array(
				'severity' => $message->type,
				'message' => PlainText::message($message)
			);
		}

		$data = array(
			'version' => 1,
			'completed' => $result->completed,
			'reports' => $reports,
			'information' => (object) $information,
			'messages' => $messages
		);
		if ($path !== null)
			$data['path'] = $path;
		return json_encode($data, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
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
}
