<?php
/** Convert the checker's translated HTML to text for non-HTML output. */
final class PlainText {
	public static function fromHtml(string $html): string {
		return trim(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
	}

	public static function message(Message $message): string {
		// Message escapes its entire contents, including any translated markup.
		return self::fromHtml(htmlspecialchars_decode($message->message, ENT_QUOTES | ENT_HTML5));
	}

	public static function advice(Report $report): array {
		return array_map(array(self::class, 'fromHtml'), (array) $report->whattodo);
	}
}
