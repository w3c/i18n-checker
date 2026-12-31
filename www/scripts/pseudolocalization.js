// Keep apply self-contained so the bookmarklet can run offline on the author's page.
window.PseudoLocalization = (function () {
	'use strict';

	function apply(root, {accent = true, expansion} = {}) {
		if (expansion !== undefined && (!Number.isFinite(expansion) || expansion < 0 || expansion > 300))
			throw new RangeError('Expansion must be a percentage between 0 and 300.');
		const originals = [];
		const letters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
		const accents = 'åƀçđéƒĝĥîĵķļḿñöṕɋřšţüṽŵẋýžÅɃÇĐÉƑĜĤÎĴĶĻḾÑÖṔɊŘŠŢÜṼŴẊÝŽ';
		const placeholders = /(\{\{[^{}]+\}\}|\$?\{[^{}]+\}|%(?:\d+\$)?[sdif]|%\d+|%%)/g;

		// Short labels often grow proportionally more than longer messages.
		function automaticExpansion(length) {
			if (length <= 10) return 150;
			if (length <= 20) return 100;
			if (length <= 30) return 80;
			if (length <= 50) return 50;
			return 30;
		}

		// Both Text and Attr expose nodeValue. Never replace elements or parse HTML.
		function transform(node) {
			const original = node.nodeValue;
			const text = original.trim();
			if (!text) return;

			// Captured placeholders occupy the odd indexes. Leave punctuation
			// between inline elements alone, even when it follows a placeholder.
			const parts = text.split(placeholders);
			if (!parts.some((part, i) => i % 2 === 0 && /\p{L}/u.test(part))) return;
			let length = 0;
			for (let i = 0; i < parts.length; i += 2) {
				length += Array.from(parts[i]).length;
				if (accent)
					parts[i] = parts[i].replace(/[a-zA-Z]/g, letter => accents[letters.indexOf(letter)]);
			}
			const percent = expansion ?? automaticExpansion(length);
			const extra = Math.ceil(length * percent / 100);
			// Give long strings opportunities to wrap, even in the padding.
			const padding = ' xxxxx'.repeat(Math.ceil(extra / 6)).slice(0, extra).replace(/ $/, 'x');
			const preview = original.replace(text, () => '[' + parts.join('') + padding + ']');
			originals.push({node, original, preview});
			node.nodeValue = preview;
		}

		const walker = document.createTreeWalker(root, NodeFilter.SHOW_ELEMENT | NodeFilter.SHOW_TEXT);
		for (let node = root; node; node = walker.nextNode()) {
			const isText = node.nodeType === Node.TEXT_NODE;
			const element = isText ? node.parentElement : node;
			// Check each effective translation mode. A descendant can opt back in.
			if (!element.translate || element.isContentEditable ||
				['script', 'style', 'noscript', 'template'].includes(element.localName)) continue;

			if (isText) {
				// These text nodes also supply form data.
				if (element.localName === 'textarea' ||
					(element.localName === 'option' && !element.hasAttribute('value'))) continue;
				transform(node);
				continue;
			}

			for (const name of ['title', 'alt', 'placeholder', 'aria-label']) {
				// A form control's name can shadow a method on the form.
				const attribute = Element.prototype.getAttributeNode.call(element, name);
				if (attribute) transform(attribute);
			}
			// Named submit buttons send their value to the server.
			if (element.localName === 'input' && element.hasAttribute('value') &&
				element.matches('[type=button], [type=reset], [type=submit]:not([name])'))
				transform(element.getAttributeNode('value'));
		}

		return function restore() {
			for (const {node, original, preview} of originals) {
				// A live page may have updated this value since the preview began.
				if (node.nodeValue === preview) node.nodeValue = original;
			}
			originals.length = 0;
		};
	}

	function bookmarklet(options) {
		function toggle(apply, options) {
			const key = Symbol.for('w3c.i18n-checker.pseudolocalization');
			if (window[key]) {
				window[key]();
				delete window[key];
			} else {
				window[key] = apply(document.body, options);
			}
		}
		return 'javascript:' + encodeURIComponent(`(${toggle})(${apply}, ${JSON.stringify(options)})`);
	}

	return {apply, bookmarklet};
}());
