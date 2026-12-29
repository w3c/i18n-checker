<?php
/**
 * Results from a single document check. A completed check can report errors.
 */
final class CheckResult {
	/** @var bool */
	public $completed;
	/** @var Report[] Keyed by rule ID. */
	public $reports;
	/** @var Information[] Keyed by information title. */
	public $information;
	/** @var Message[] Warnings and errors from running the check. */
	public $messages;

	public function __construct(bool $completed, array $reports, array $information, array $messages) {
		$this->completed = $completed;
		$this->reports = $reports;
		$this->information = $information;
		$this->messages = $messages;
	}
}
