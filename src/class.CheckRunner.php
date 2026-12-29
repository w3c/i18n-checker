<?php
require_once(__DIR__.'/class.Conf.php');
require_once(PATH_SRC.'/class.Language.php');
require_once(PATH_SRC.'/class.Message.php');
require_once(PATH_SRC.'/class.Checker.php');
require_once(PATH_SRC.'/class.CheckResult.php');

final class CheckRunner {
	/**
	 * Check the original document bytes. HTTP response metadata (url,
	 * content_type, content_language) is absent for local documents.
	 * Request headers use PHP's HTTP_ACCEPT_LANGUAGE and HTTP_ACCEPT_CHARSET keys.
	 */
	public static function run(
		string $content,
		?array $httpInfo = null,
		?string $forcedMimeType = null,
		array $requestHeaders = array()
	): CheckResult {
		// Scope the checker's static collections to this run, even on failure.
		$reports = Report::$reports;
		$information = Information::$infos;
		$messages = Message::$messages;
		Report::clear();
		Information::clear();
		Message::clearMessages();
		try {
			$checker = new Checker($httpInfo, $content);
			$completed = $checker->checkDocument($forcedMimeType, $requestHeaders);
			return new CheckResult($completed, Report::$reports, Information::$infos, Message::$messages);
		} finally {
			Report::$reports = $reports;
			Information::$infos = $information;
			Message::$messages = $messages;
		}
	}

	/**
	 * Make the result available to the existing templates and test assertions.
	 * Earlier request messages belong to the page, outside this check's result.
	 */
	public static function runForWeb(string $content, ?array $httpInfo = null, ?string $forcedMimeType = null): CheckResult {
		$result = self::run($content, $httpInfo, $forcedMimeType, $_SERVER);
		Report::$reports = $result->reports;
		Information::$infos = $result->information;
		Message::$messages = array_merge(Message::$messages ?? array(), $result->messages);
		return $result;
	}
}
