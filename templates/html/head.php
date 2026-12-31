<!DOCTYPE html>
<html lang="<?php echo $lang ?>">
<head>
	<title><?php echo $title ?></title>
	<link rel="icon" href="https://www.w3.org/assets/logos/w3c-2025/favicons/favicon-32.png">
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="start" href="<?php echo Conf::get('base_uri') ?>?lang=<?php echo $lang ?>" title="<?php _lang('footer_home') ?>">
<?php if (isset($css)) foreach($css as $sheet) { ?>
	<link href="<?php echo Conf::get('base_uri') ?>style/<?php echo $sheet ?>" media="screen" rel="stylesheet">
<?php } if (isset($js)) foreach($js as $script) { ?>
	<script src="<?php echo Conf::get('base_uri') ?>scripts/<?php echo $script ?>"></script>
<?php } ?>
</head>
<body>
	<div id="banner">
		<h1>
			<a href="https://www.w3.org/"><img alt="W3C" id="logo" src="https://www.w3.org/assets/logos/w3c-2025/svg/margins/w3c-letters-bg-white.svg"></a>
			<a href="<?php echo Conf::get('base_uri') ?>?lang=<?php echo $lang ?>"><span><?php _lang('title') ?></span></a>
		</h1>
		<p><?php _lang('subtitle') ?></p>
	</div>
