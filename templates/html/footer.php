	<ul id="menu">
			<li><a href="<?php echo Conf::get('base_uri') ?>?lang=<?php echo $lang ?>" title="<?php _lang('footer_home_title') ?>"><?php _lang('footer_home') ?></a></li>
			<li><a href="<?php echo Conf::get('base_uri'), 'about', Conf::get('show_extension') ? '.php' : '' ?>?lang=<?php echo $lang ?>" title="<?php _lang('footer_about_title') ?>"><?php _lang('footer_about') ?></a></li>
			<li><a href="https://github.com/w3c/i18n-checker" title="<?php _lang('footer_download_title') ?>"><?php _lang('footer_download') ?></a></li>
			<li><a href="https://github.com/w3c/i18n-checker/issues/3" hreflang="en" title="<?php _lang('footer_translation_title') ?>"><?php _lang('footer_translation') ?></a></li>
			<li><a href="https://github.com/w3c/i18n-checker/issues<?php //echo Conf::get('base_uri'), 'feedback', Conf::get('show_extension') ? '.php' : '' ?>" hreflang="en" title="<?php _lang('footer_feedback_title') ?>"><?php _lang('footer_feedback') ?></a></li>
			<li><a href="<?php echo Conf::get('base_uri'), 'versions', Conf::get('show_extension') ? '.php' : '' ?>?lang=<?php echo $lang ?>" title="<?php _lang('footer_version_title') ?>"><?php _lang('footer_version') ?></a></li>
	</ul>
	
	<?php if (!isset($hideLangSelection) || $hideLangSelection != true) { ?>
	<form action="<?php echo isset($lang_action) ? $lang_action : '' ?>" method="get" id="lang_choice">
		<fieldset>
			<label for="lang"><?php _lang('lang_category') ?></label>
			<select name="lang" id="lang">
				<?php foreach (Language::$languages as $langCode => $langName) {
					if (!in_array($langCode, Language::PUBLISHED, true) && $lang != $langCode) continue; ?>
					<option value="<?php echo $langCode?>" <?php if ($lang == $langCode) { ?>selected="selected"<?php } ?>><?php echo $langName; if ($lang != $langCode) echo ' ('.Locale::getDisplayName($langCode, $lang).')'; ?></option>
				<?php } ?>
			</select>
			<input id="lang_change" type="submit" value="<?php _lang('footer_change_language') ?>" />
			<?php if (isset($uri)) { ?><input name="uri" id="uri" type="hidden" value="<?php echo htmlentities($uri,ENT_COMPAT,'UTF-8') ?>" /><?php } ?>
		</fieldset>
	</form>
	<?php } ?>
	
	<div id="footer">
		<div class="leftCol w3cLargeLogo">
			<p id="activity_logos">
				<a class="w3cLarge" href="https://www.w3.org/International/"><span><?php _lang('footer_activity') ?></span></a>
			</p>
		</div>
		
		<p id="support_logo">
			<a href="https://www.w3.org/QA/Tools/Donate" title="<?php _lang('footer_donation') ?>">
				<img src="<?php echo Conf::get('base_uri') ?>images/I_heart_validator.png" alt="<?php _lang('footer_donation_logo') ?>"/>
			</a>
		</p>
		<?php if ($lang == 'zh-Hans') { ?>
		<p class="copyright">
			<a rel="Copyright" href="https://www.w3.org/Consortium/Legal/ipr-notice#Copyright">版权</a> &copy; 2013–2016
			<a href="https://www.w3.org/">W3C</a>&reg;（<a href="http://www.csail.mit.edu/">麻省理工学院</a>、
			<a href="http://www.ercim.eu/">欧洲信息学与数学研究联盟</a>、
			<a href="http://www.keio.ac.jp/">庆应义塾大学</a>、<a href="http://ev.buaa.edu.cn/">北京航空航天大学</a>）保留所有权利。
			本网站适用 W3C 的<a href="https://www.w3.org/Consortium/Legal/ipr-notice#Legal_Disclaimer">免责声明</a>、
			<a href="https://www.w3.org/Consortium/Legal/ipr-notice#W3C_Trademarks">商标</a>、
			<a rel="Copyright" href="https://www.w3.org/Consortium/Legal/copyright-documents">文档使用</a>和<a rel="Copyright" href="https://www.w3.org/Consortium/Legal/copyright-software">软件许可</a>规定。
			你在本网站上的活动适用面向<a href="https://www.w3.org/Consortium/Legal/privacy-statement#Public">公众</a>和<a href="https://www.w3.org/Consortium/Legal/privacy-statement#Members">会员</a>的隐私声明。
		</p>
		<?php } else { ?>
		<p class="copyright" xml:lang="en" lang="en" dir="ltr">
			<a rel="Copyright" href="https://www.w3.org/Consortium/Legal/ipr-notice#Copyright">Copyright</a> &copy; 2013-2016
			<a href="https://www.w3.org/"><acronym title="World Wide Web Consortium">W3C</acronym></a>&reg;

			(<a href="http://www.csail.mit.edu/"><acronym title="Massachusetts Institute of Technology">MIT</acronym></a>,
			<a href="http://www.ercim.eu/"><acronym title="European Research Consortium for Informatics and Mathematics">ERCIM</acronym></a>,
			<a href="http://www.keio.ac.jp/">Keio</a>,
			<a href="http://ev.buaa.edu.cn/">Beihang</a>),
			All Rights Reserved.
			W3C <a href="https://www.w3.org/Consortium/Legal/ipr-notice#Legal_Disclaimer">liability</a>,
			<a href="https://www.w3.org/Consortium/Legal/ipr-notice#W3C_Trademarks">trademark</a>,
			<a rel="Copyright" href="https://www.w3.org/Consortium/Legal/copyright-documents">document use</a>
			and <a rel="Copyright" href="https://www.w3.org/Consortium/Legal/copyright-software">software licensing</a>

			rules apply. Your interactions with this site are in accordance
			with our <a href="https://www.w3.org/Consortium/Legal/privacy-statement#Public">public</a> and
			<a href="https://www.w3.org/Consortium/Legal/privacy-statement#Members">Member</a> privacy
			statements.
		</p>
		<?php } ?>
	</div>
	
	<script type="text/javascript">
		if(typeof W3C != 'undefined')
			W3C.start();
	</script>
	
</body>
</html>
