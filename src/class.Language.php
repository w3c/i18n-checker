<?php 
/**
 * Contains and initializes the Checker class.
 * @package i18nChecker
 */
/**
 * Format modifier to use for lists
 */
define("LANG_FORMAT_OL", 0);
/**
 * Format modifier to use for lists that contain escaped <<code>> elements
 */
define("LANG_FORMAT_OL_CODE", 1);
/**
 * Language class
 * 
 * This class is in charge of:
 * - loading all language files from the language directory defined in the checker configuration file
 * - deciding which available language serve to a client based on request headers or parameters
 * - generating language strings based on parameters
 * 
 * @package i18nChecker
 * @author Thomas Gambet <tgambet@w3.org>
 * @copyright 2011 W3C ® (MIT, ERCIM, Keio)
 * @license http://www.w3.org/Consortium/Legal/copyright-software
 */
class Language {
	// Offer completed catalogues in the selector and HTTP language negotiation.
	const PUBLISHED = array('en', 'zh-Hans');

	/**
	 * Logger for this class
	 * @var Logger
	 */
	static private $logger;
	/**
	 * Resolved language code for current request
	 * @var string
	 */
	static public $lang;
	/**
	 * Loaded language array for current request
	 * @var array
	 */
	static public $language;
	/**
	 * Available languages found in the language directory in the form: array(langCode => displayName)
	 * @var array
	 */
	static public $languages; 
	/**
	 * Finds all available languages, determines the language for the current requests and load its language file
	 */
	public static function _init() {
		self::$logger = Logger::getLogger('Language');
		self::$languages = self::getListOfAvailableLanguages(PATH_LANGUAGES);
		self::$logger->debug("Found languages: ".print_r(self::$languages, true));
		self::$lang = self::resolveLanguage();
		self::$logger->info("Current language resolved to: ".self::$lang);
		self::$language = self::loadLanguage(self::$lang, PATH_LANGUAGES);
		self::$logger->debug("- Loaded strings: ".print_r(self::$language, true));
	}
	/**
	 * Scan the directory passed as parameter to find language files
	 * @param string $dir path to the directory to scan
	 * @return array an array with the keys being the language codes and the values the display name in the considered language
	 */
	private static function getListOfAvailableLanguages($dir) {
		self::$logger->debug("Scanning language directory: ".$dir);
		$langFiles = scandir($dir);
		foreach ($langFiles as $fileName) {
			if (is_dir($dir.'/'.$fileName))
				continue;
			if (!preg_match("/[^\.]+\.properties/", $fileName)) {
				self::$logger->warn("Invalid language filename syntax: ".$fileName);
				continue;
			}
			$langCode = preg_split('/\./', $fileName);
			$languages[$langCode[0]] = Locale::getDisplayName($langCode[0], $langCode[0]);
		}
		return $languages;
	}
	/** Prefer an explicit choice, then negotiate among published translations. */
	private static function resolveLanguage() {
		$default = Conf::get('default_language');
		if (isset($_REQUEST['lang'])) {
			$requested = $_REQUEST['lang'];
			return is_string($requested) && isset(self::$languages[$requested]) ? $requested : $default;
		}

		// Some CDNs ignore Vary when building their cache key.
		header('Cache-Control: private, no-store');
		header('Vary: Accept-Language', false);
		$weights = array();
		foreach (explode(',', $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '') as $item) {
			if (preg_match('/^([a-z]+(?:-[a-z0-9]+)*|\*)(?:\s*;\s*q=(0(?:\.\d{0,3})?|1(?:\.0{0,3})?))?$/i', trim($item), $match)) {
				$range = strtolower($match[1]);
				if (in_array($range, array('zh', 'zh-cn', 'zh-sg'), true))
					$range = 'zh-hans';
				$matched = $range === '*' ? '*' : Locale::lookup(self::PUBLISHED, $range, false);
				if ($matched) {
					$weight = isset($match[2]) ? (float) $match[2] : 1;
					$weights[$matched] = max($weights[$matched] ?? 0, $weight);
				}
			}
		}
		if (isset($weights['*'])) {
			foreach (array_unique(array_merge(array($default), self::PUBLISHED)) as $candidate) {
				if (!isset($weights[$candidate]))
					$weights[$candidate] = $weights['*'];
			}
			unset($weights['*']);
		}
		arsort($weights, SORT_NUMERIC);
		foreach ($weights as $candidate => $weight) {
			if ($weight > 0 && isset(self::$languages[$candidate]))
				return $candidate;
		}
		return $default;
	}
	/**
	 * Loads a language catalogue and fills gaps from the canonical English file if
	 * keys are missing.
	 * @param string $lang the language to load
	 * @param string $dir the directory where the language file is located
	 * @return array the loaded language file
	 */
	private static function loadLanguage($lang, $dir) {
		self::$logger->debug("Loading language file: ".$dir.'/'.$lang.'.properties');
		$language = parse_ini_file($dir.'/'.$lang.'.properties');
		if ($lang != 'en') {
			$defaultLanguage = parse_ini_file($dir.'/en.properties');
			$n = 0;
			foreach ($defaultLanguage as $i => $str) {
				if (!isset($language[$i]) || $language[$i] == "") {
					$language[$i] = $defaultLanguage[$i];
					$n++;
				}
			}
			if ($n !== 0)
				self::$logger->debug("- The language file lacks ".$n." strings");
			else
				self::$logger->debug("- The language file is complete");
		}
		return $language;
	}
	/**
	 * Finds the version of a page or page fragment in the current language.
	 * @param string $name the template name without extension
	 * @return string|null the template path, or null to use the English default
	 */
	public static function localizedTemplate($name) {
		$file = PATH_TEMPLATES.'/'.self::$lang.'/'.$name.'.php';
		return is_file($file) ? $file : null;
	}
	/**
	 * Returns the language string associated with $key. If other parameters are passed to this function
	 * they will be used in place of the '%<<i>>' values inside the string.
	 * For instance if the language file contains: mykey="This string contained a dynamic parameter: %1"<br>
	 * Calling lang('mykey', 'param1') will return "This string contained a dynamic parameter: param1".
	 * 
	 * @param string $key the key used in the language file
	 * @param string $param (optional) other string parameters can be passed to this function
	 * @return string the generated internationalized string
	 */
	public static function lang($key) {
		$key = (string) $key;
		if (Conf::get('debug_lang') || !array_key_exists($key, self::$language) || self::$language[$key] == "") {
			if (!Conf::get('debug_lang'))
				self::$logger->warn("Unknown language key or value is empty: ".$key);
			return "[".$key."]";
		}
		$result = self::$language[$key];
		$numargs = func_num_args();
	    if ($numargs >= 2) {
	        $arg_list = func_get_args();
		    for ($i = 1; $i < $numargs; $i++) {
		        $result = str_replace("%".$i, func_get_arg($i), $result);
		    }
	    }
	    return $result;
	}
	/**
	 * Equivalent to 'echo lang($key)'
	 * @param string $key the key used in the language file
	 */
	public static function _lang($key) {
		echo call_user_func_array('lang', func_get_args());
	}
	
	public static function format($value, $type) {
		switch ($type) {
			case LANG_FORMAT_OL:
				$valArray = array_values((array) $value); // cast to array and reindex
				if (empty($valArray))
					return null;
				if (count($valArray) == 1)
					return $valArray[0];
				$result = '<ol>';
				foreach ($valArray as $val)
					$result .= '<li>'.$val.'</li>';
				$result .= '</ol>';
				return $result;
			case LANG_FORMAT_OL_CODE:
				$valArray = array_values((array) $value);
				if (empty($valArray))
					return null;
				if (count($valArray) == 1)
					return '<code>'.htmlspecialchars($valArray[0]).'</code>';
				$result = '<ol class="code">';
				foreach ($valArray as $val)
					$result .= '<li><code>'.htmlspecialchars($val).'</code></li>';
				$result .= '</ol>';
				return $result;
			default:
				self::$logger->error("Unknown format modifier: ".$type);
				return self::lang($value);
		}
	}
}

Language::_init();
/**
 * Convenient shortcut to Language::$lang
 * @see Language::$lang
 */
$lang = Language::$lang;
/**
 * Convenient shortcut to Language::lang($arr)
 * @see Language::lang
 * @param mixed $arr
 * @return string
 */
function lang($arr) {
	return call_user_func_array('Language::lang', func_get_args());
}
/**
 * Convenient shortcut to Language::_lang($arr)
 * @see Language::lang
 * @param mixed $arr
 * @return string
 */
function _lang($arr) {
	echo call_user_func_array('Language::lang', func_get_args());
}
