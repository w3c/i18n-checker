<details id="pseudolocalization" translate="no" hidden>
	<summary><?php _lang('pseudo_try') ?></summary>
	<p><?php _lang('pseudo_intro') ?></p>
	<div class="pseudo-controls">
		<label><?php _lang('pseudo_label') ?>
			<input id="pseudo-label" type="text" lang="en" dir="auto" value="Save changes">
		</label>
		<label><?php _lang('pseudo_expansion') ?>
			<select id="pseudo-expansion">
				<option value=""><?php _lang('pseudo_auto') ?></option>
				<?php foreach (array(0, 30, 50, 80, 100, 150, 200) as $percent) { ?>
					<option value="<?php echo $percent ?>">+<?php echo $percent ?>%</option>
				<?php } ?>
			</select>
		</label>
		<label><input id="pseudo-accent" type="checkbox" checked> <?php _lang('pseudo_accent') ?></label>
	</div>
	<div class="pseudo-examples">
		<div><?php _lang('pseudo_original') ?><span id="pseudo-original" dir="auto"></span></div>
		<div><?php _lang('pseudo_fixed') ?><span id="pseudo-fixed" dir="auto"></span></div>
		<div><?php _lang('pseudo_flexible') ?><span id="pseudo-flexible" dir="auto" aria-live="polite"></span></div>
	</div>
	<div class="pseudo-bookmark">
		<a id="pseudo-link" draggable="true"><?php _lang('pseudo_bookmark') ?></a>
		<p><?php _lang('pseudo_instructions') ?></p>
	</div>
</details>
<script src="<?php echo Conf::get('base_uri') ?>scripts/pseudolocalization.js"></script>
<script>
(function () {
	const panel = document.getElementById('pseudolocalization');
	const label = document.getElementById('pseudo-label');
	const expansion = document.getElementById('pseudo-expansion');
	const accent = document.getElementById('pseudo-accent');
	const link = document.getElementById('pseudo-link');

	function update() {
		const options = {accent: accent.checked};
		if (expansion.value !== '') options.expansion = Number(expansion.value);
		// The panel itself stays readable when trying the bookmarklet on this page.
		const sample = document.createElement('span');
		sample.textContent = label.value;
		PseudoLocalization.apply(sample, options);
		document.getElementById('pseudo-original').textContent = label.value;
		document.getElementById('pseudo-fixed').textContent = sample.textContent;
		document.getElementById('pseudo-flexible').textContent = sample.textContent;
		link.href = PseudoLocalization.bookmarklet(options);
	}

	panel.addEventListener('input', update);
	update();
	panel.hidden = false;
	if (location.hash === '#pseudolocalization') panel.open = true;
}());
</script>
