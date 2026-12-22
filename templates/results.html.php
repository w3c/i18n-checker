<?php
header('Content-Type: text/html; charset=UTF-8');
$title = lang('title');
$css[] = "base_ucn.css";
$js[] = "mootools-1.6.0.js";
$js[] = "w3c_unicorn_index.js";
$js[] = "w3c_unicorn_results.js";
$lang_action = empty($uri) ? "index" : "check";
$lang_action .= Conf::get('show_extension') ? '.php' : '';

if (isset($_GET['debug_lang']) && $_GET['debug_lang'] == 'true')
	Conf::set('debug_lang', 'true');

define('IS_AJAX', isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest');

if (!IS_AJAX) {
	include(PATH_TEMPLATES.'/html/head.php');
	include(PATH_TEMPLATES.'/html/form.php');
}
include(PATH_TEMPLATES.'/html/messages.php');
?>

<?php if (!IS_AJAX) { ?>
<script>
	window.addEvent('domready', W3Cr.start);
</script>
<?php } ?>


<div id="results" class="section">
	<h1 class="title">
		<a href="#result"><?php if ($uri) echo htmlentities(lang('results', $uri),ENT_COMPAT,'UTF-8'); else echo lang('results_upload') ?></a>
	</h1>
	
	<div class="block<?php echo Report::getCount() == 0 ? ' noissues' : '' ?>">
		<?php if (Report::getCount() > 0) {
			 if (($errorCount = Report::getErrorCount()) > 0) {
				echo '<img src="images/error.png" alt="', lang('severity_error'), '" title="', lang('severity_error'), ' (', $errorCount, ')"> ';
				echo "<strong>$errorCount</strong>";
			 } if (($warningCount = Report::getWarningCount()) > 0) {
				echo '<img src="images/warning.png" alt="', lang('severity_warning'), '" title="', lang('severity_warning'), ' (', $warningCount, ')"> ';
				echo "<strong>$warningCount</strong>";
			 } if (($infoCount = Report::getInfoCount()) > 0) {
				echo '<img src="images/comment.png" alt="', lang('severity_suggestion'), '" title="', lang('severity_suggestion'), ' (', $infoCount, ')"> ';
				echo "<strong>$infoCount</strong>";
			}
		} else {
				echo lang('no_issues');
		} ?>
	</div>
</div>

<?php if (Information::getCount() > 0) { ?>
<?php
$infoCategories = Information::getInfoPerCategory();
$requestHeaders = isset($infoCategories['headers_category']) ? $infoCategories['headers_category'] : array();
unset($infoCategories['headers_category']);
$renderInfoCategory = function ($category, $infoArray, $note = null) {
	echo "<tr>\n";
		if ($note === null) {
			echo "<th>".lang($category)."</th>\n";
			echo "<th></th>\n";
		} else {
			echo '<th colspan="2">', lang($category), ' <span class="note">', $note, "</span></th>\n";
		}
			echo "<th>".lang('code')."</th>\n";
		echo "</tr>\n";
		foreach ($infoArray as $info) {
		echo "<tr>\n";
			echo "<td>".lang($info->title)."</td>\n";
			echo "<td>";
			if ($info->display_value != null) {
				_lang($info->display_value);
			} else if ($info->values != null) {
				for ($i = 0; $i < count($info->values); $i++) {
					$valArray = $info->values[$i];
					foreach ((array) $valArray['values'] as $value)
						if ($value != null)
							echo '<strong class="', $info->title, '_', $i, '">', $value, '</strong> ';
				}
			}
			echo "</td>\n";
			echo "<td>\n";
				if ($info->values != null) {
					$count = count($info->values);
					echo $count > 1 ? '<ol class="code">' : '';
					for ($i = 0; $i < $count; $i++) {
						if (($code = $info->values[$i]['code']) != null) {
							echo $count > 1 ? '<li>' : '';
							echo '<code class="', $info->title, '_', $i, '">', htmlspecialchars($code), '</code>';
							echo $count > 1 ? '</li>' : '';
						}
					}
					echo $count > 1 ? '</ol>' : '';
					//echo $count > 4 ? '<div class="more"><a href="#">4 more...</a></div>' : '';
				}
			echo '</td>';
		echo '</tr>';
		}
};
?>
<div id="infos" class="section">
	<h1 class="title">
		<span class="meta"><?php echo Information::get('dtd')->display_value ?>&nbsp;&nbsp;-&nbsp;&nbsp;<?php echo Information::get('mimetype')->display_value ?></span>
		<a href="#infos"><?php _lang('information') ?></a>
	</h1>
	<div class="block">
		<table>
		<?php 
			foreach ($infoCategories as $category => $infoArray) {
				$renderInfoCategory($category, $infoArray);
			}
		?>
		</table>
		<?php if (!empty($requestHeaders)) { ?>
		<div id="request-headers">
			<table>
			<?php $renderInfoCategory('headers_category', $requestHeaders, lang('headers_note')); ?>
			</table>
		</div>
		<?php } ?>
		<p class="backtop"><a href="#"><?php _lang('top') ?></a></p>
	</div>
</div>
<?php } ?>

<?php if (Report::getCount() > 0) { ?>
<div id="report" class="section">
	<h1 class="title">
		<a href="#report"><?php _lang('detailed_report') ?></a>
	</h1>
	
	<div class="block">
		<ol>
		<?php foreach (Report::getReportsSorted() as $report) { ?> 
			<li class="section msg">
				<h2 class="title" <?php echo 'title="'.$report->id.'"'; ?>>
					<?php 
					if ($report->severity == REPORT_LEVEL_ERROR)
						echo '<img src="images/error.png" alt="', lang('severity_error'), '" title="', lang('severity_error'), '">';
					elseif ($report->severity == REPORT_LEVEL_WARNING)
						echo '<img src="images/warning.png" alt="', lang('severity_warning'), '" title="', lang('severity_warning'), '">';
					elseif ($report->severity == REPORT_LEVEL_INFO)
						echo '<img src="images/comment.png" alt="', lang('severity_suggestion'), '" title="', lang('severity_suggestion'), '">';
					echo $report->title ?>
				</h2>
				<div class="block">
				<?php 
					if ($report->explanation != null) {
						echo "<h3>", lang('rep_explanation'), "</h3>";
						foreach ((array) $report->explanation as $expl)
							echo strpos($expl, '<') === 0 ? $expl : "<p>".$expl."</p>"; // if the line starts with a tag do not add inside p
					}
					if ($report->whattodo != null) {
						echo "<h3>", lang('rep_what_to_do'), "</h3>";
						foreach ((array) $report->whattodo as $todo)
							echo strpos($todo, '<') === 0 ? $todo : "<p>".$todo."</p>";
					}
					if ($report->further != null) {
						echo "<h3>", lang('rep_further_reading'), "</h3>";
						echo Language::format($report->further, LANG_FORMAT_OL);
					}						
				?>
					<p class="backtop"><a href="#"><?php _lang('top') ?></a></p>
				</div>
			</li>
		<?php } ?>
		</ol>
	</div>
</div>
<?php } ?>

<?php if (isset($_GET['source']) && $_GET['source'] == 'true') { ?>
<div id="source" class="section">
	<h1 class="title"><a href="#source"><?php _lang('source_code') ?></a></h1>
	<div class="block">
		<pre><?php echo htmlentities($content, ENT_QUOTES, "UTF-8"); ?></pre>
	</div>
</div>
<?php } ?>

<?php 
if (!IS_AJAX) {
?>

<div id="w3c-include" class="intro">
    <script src="//www.w3.org/QA/Tools/w3c-include.js"></script>
</div>
	
<?php 
	include(PATH_TEMPLATES.'/html/footer.php');
}
