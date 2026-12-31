// Run in a browser by opening tests/pseudolocalization.html.
(function () {
	'use strict';

	const fixture = document.createElement('div');
	fixture.style.cssText = 'position:fixed; top:0; left:-10000px; width:800px';
	document.body.appendChild(fixture);
	const failures = [];
	let checks = 0;

	function check(condition, message) {
		checks++;
		if (!condition) failures.push(message);
	}

	function marked(value) {
		return value.startsWith('[') && value.endsWith(']');
	}

	try {
		fixture.innerHTML = `
			<button title="Save changes" aria-label="Save"> Save <em>now</em> </button>
			<input placeholder="Your name" value="Initial"><img alt="Profile">
			<p>Hello {name}, {{count}} and %s</p><span>{name}</span><small>{{count}} / %s.</small>
			<div translate="no" title="Brand">Brand <b>name</b> <i translate="yes">Details</i></div>
			<form>
				<input name="matches"><input name="getAttributeNode">
				<input type="submit" value="Send">
				<input type="submit" name="action" value="Save">
				<select><option>Free</option><option value="pro">Paid</option></select>
			</form>
			<section>
				<script type="application/json">{"key":"Example"}</script>
				<style>.unused-test-rule { color: red }</style>
				<textarea>Draft</textarea>
				<div contenteditable="true"><b>Edited text</b></div>
			</section>`;
		const original = fixture.innerHTML;
		const button = fixture.querySelector('button');
		const text = button.firstChild;
		const input = fixture.querySelector('input');
		const brand = fixture.querySelector('[translate="no"]');
		const skipped = fixture.querySelector('section').innerHTML;
		input.value = 'Typed name';
		let clicks = 0;
		button.addEventListener('click', () => clicks++);

		let restore = PseudoLocalization.apply(fixture, {accent: true, expansion: 0});
		check(text.data.startsWith(' [') && text.data.endsWith('] '), 'Preserve surrounding spaces');
		check(/[^\x00-\x7f]/.test(text.data) && text.data.length === ' [Save] '.length, 'Accent text without expansion');
		check(button.lastChild.data === ' ' && marked(button.querySelector('em').textContent), 'Preserve whitespace and inline markup');
		check(marked(button.title) && marked(button.getAttribute('aria-label')), 'Transform title and aria-label');
		check(marked(input.placeholder) && marked(fixture.querySelector('img').alt), 'Transform placeholder and alt');
		check(input.value === 'Typed name' && input.defaultValue === 'Initial', 'Preserve typed and default input values');
		check(marked(fixture.querySelector('[type=submit]').value), 'Transform an unnamed submit button');
		check(fixture.querySelector('[name=action]').value === 'Save', 'Leave named submit values intact');
		const select = fixture.querySelector('select');
		check(select.value === 'Free' && select.options[1].value === 'pro' &&
			marked(select.options[1].text), 'Preserve implicit and explicit option values');
		check(fixture.querySelector('section').innerHTML === skipped, 'Skip scripts, styles, textarea and editable content');
		const greeting = fixture.querySelector('p').textContent;
		check(marked(greeting) && greeting.includes('{name}, {{count}}') && greeting.includes('%s'), 'Preserve embedded placeholders');
		check(fixture.querySelector('span').textContent === '{name}', 'Skip standalone placeholders');
		check(fixture.querySelector('small').textContent === '{{count}} / %s.', 'Keep punctuation between placeholders');
		check(brand.title === 'Brand' && brand.firstChild.data === 'Brand ' && brand.querySelector('b').textContent === 'name', 'Inherit translate=no');
		check(marked(brand.querySelector('i').textContent), 'Honor nested translate=yes');
		fixture.querySelector('button').click();
		restore();
		check(fixture.innerHTML === original && input.value === 'Typed name', 'Restore original markup and preserve form state');
		fixture.querySelector('button').click();
		check(clicks === 2 && fixture.querySelector('button').firstChild === text, 'Preserve nodes and event listeners');

		restore = PseudoLocalization.apply(fixture);
		check(text.data.trim().length > '[Save]'.length, 'Expand short labels automatically');
		text.data = 'Updated';
		button.title = 'New title';
		restore();
		check(text.data === 'Updated' && button.title === 'New title', 'Keep page edits made during the preview');

		for (const [length, percent] of [[10, 150], [11, 100], [21, 80], [31, 50], [51, 30]]) {
			fixture.textContent = 'a'.repeat(length);
			restore = PseudoLocalization.apply(fixture);
			check(fixture.textContent.length === length + Math.ceil(length * percent / 100) + 2,
				'Automatic expansion at ' + length + ' letters');
			restore();
		}
		fixture.textContent = '保存 🚀 %1$s';
		restore = PseudoLocalization.apply(fixture, {expansion: 0});
		check(fixture.textContent === '[保存 🚀 %1$s]', 'Preserve non-Latin text and indexed placeholders');
		restore();

		fixture.innerHTML = '<button>Save</button><button>Save</button>';
		const [fixed, flexible] = fixture.children;
		for (const control of fixture.children) {
			control.style.cssText = 'all:initial; display:inline-block; font:16px monospace; white-space:nowrap; overflow:hidden';
		}
		fixed.style.width = '6ch';
		check(fixed.clientWidth > 0 && fixed.scrollWidth <= fixed.clientWidth, 'Fit the original fixed-width label');
		restore = PseudoLocalization.apply(fixture, {accent: false, expansion: 200});
		check(fixed.textContent.includes('Save') && marked(fixed.textContent), 'Expand without accenting');
		check(fixed.scrollWidth > fixed.clientWidth, 'Clip the expanded fixed-width label');
		check(flexible.scrollWidth <= flexible.clientWidth, 'Fit the expanded flexible label');
		restore();
		check(fixed.scrollWidth <= fixed.clientWidth, 'Restore the original fit');
	} catch (error) {
		check(false, String(error));
	} finally {
		fixture.remove();
		const summary = `${checks - failures.length}/${checks} checks passed.`;
		document.getElementById('test-results').textContent = [summary, ...failures].join('\n');
	}
}());
