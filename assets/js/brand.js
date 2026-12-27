/**
 * Brow labels (.eyebrow, .product-kicker): the teal dash becomes a tiny signature,
 * 28px tall, that plays its entrance like the others and sways while the block
 * around it is pointed at. Runs first so the signature code below picks them up.
 */
(function () {
	var markup = '<svg class="sig sig-brow" viewBox="0 0 232 380" aria-hidden="true" focusable="false">'
		+ '<rect class="b" width="112" height="300" rx="28"/>'
		+ '<rect class="t" x="128" y="56" width="64" height="64" rx="20"/>'
		+ '<rect class="n" x="128" y="136" width="104" height="244" rx="28"/>'
		+ '</svg>';
	Array.prototype.forEach.call(document.querySelectorAll('main .eyebrow:not(.eyebrow--plain), main .product-kicker, .site-cta .eyebrow'), function (brow) {
		if (brow.querySelector('.sig-brow')) {
			return;
		}
		brow.insertAdjacentHTML('afterbegin', markup);
		brow.classList.add('has-brow-sig');
		if (brow.parentElement) {
			brow.parentElement.classList.add('has-brow-sway');
		}
	});
})();

/**
 * Plays the signature entrance once, when each signature comes into view.
 * The quote modal is laid out even while hidden, so its signatures play
 * whenever the modal opens or switches to its success panel instead.
 */
(function () {
	var signatures = Array.prototype.slice.call(document.querySelectorAll('.sig'));
	if (!signatures.length) {
		return;
	}

	// Page signatures play once and only once: a second play would fade the picture in front of
	// them out and back in. A hidden signature (the Peek on phones) never plays at all, since its
	// picture is shown without waiting for it.
	function playOnce(sig) {
		if (sig.classList.contains('animate') || !sig.getBoundingClientRect().width) {
			return;
		}
		sig.classList.add('animate');
	}

	var modal = document.querySelector('[data-quote-modal]');
	var pageSignatures = signatures.filter(function (sig) { return !modal || !modal.contains(sig); });
	var observer = null;

	if ('IntersectionObserver' in window) {
		observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					playOnce(entry.target);
					observer.unobserve(entry.target);
				}
			});
		}, { threshold: 0.35 });
		pageSignatures.forEach(function (sig) { observer.observe(sig); });
	} else {
		pageSignatures.forEach(playOnce);
	}

	// Hero signatures hold their image back until they play, so they must never wait on the
	// observer alone: play the ones already on screen now, and force any stragglers after 1.5s.
	var heroSignatures = pageSignatures.filter(function (sig) {
		return sig.classList.contains('sig-platform') || sig.classList.contains('sig-peek');
	});
	heroSignatures.forEach(function (sig) {
		var r = sig.getBoundingClientRect();
		if (r.width && r.bottom > 0 && r.top < window.innerHeight) {
			playOnce(sig);
			if (observer) observer.unobserve(sig);
		}
	});
	setTimeout(function () {
		heroSignatures.forEach(function (sig) {
			playOnce(sig);
			if (observer) observer.unobserve(sig);
		});
	}, 1500);

	if (!modal) {
		return;
	}
	setupModal();
})();

/**
 * Product workflow as an accordion under 860px, working like the specifications one:
 * every step opens and closes on its own, animated by the is-open class rather than
 * [hidden]. Above 860px it goes back to the theme's tab bar with one panel showing.
 */
(function () {
	var accordion = window.matchMedia('(max-width: 860px)');

	document.querySelectorAll('.workflow-tabs').forEach(function (root) {
		var tabs = Array.prototype.slice.call(root.querySelectorAll('.workflow-tab'));
		var panels = Array.prototype.slice.call(root.querySelectorAll('.workflow-panel'));

		function setOpen(index, open) {
			tabs[index].classList.toggle('is-open', open);
			tabs[index].setAttribute('aria-expanded', String(open));
			panels[index].classList.toggle('is-open', open);
			panels[index].setAttribute('aria-hidden', String(!open));
		}

		function apply() {
			if (accordion.matches) {
				// The open steps start as whichever tab was showing.
				tabs.forEach(function (tab, i) {
					panels[i].hidden = false;
					setOpen(i, tab.classList.contains('is-active'));
				});
				return;
			}
			var shown = tabs.findIndex(function (tab) { return tab.classList.contains('is-open'); });
			tabs.forEach(function (tab, i) {
				var active = i === Math.max(shown, 0);
				tab.classList.remove('is-open');
				tab.removeAttribute('aria-expanded');
				tab.classList.toggle('is-active', active);
				tab.setAttribute('aria-selected', String(active));
				panels[i].classList.remove('is-open');
				panels[i].removeAttribute('aria-hidden');
				panels[i].hidden = !active;
			});
		}

		// Capture phase, so on mobile the theme's tab handler never sees the click.
		root.addEventListener('click', function (event) {
			var tab = event.target.closest('.workflow-tab');
			if (!tab || !accordion.matches) {
				return;
			}
			event.stopPropagation();
			setOpen(tabs.indexOf(tab), !tab.classList.contains('is-open'));
		}, true);

		accordion.addEventListener('change', apply);
		apply();
	});
})();

function setupModal() {
	var modal = document.querySelector('[data-quote-modal]');
	function play(sig) {
		sig.classList.remove('animate');
		void sig.getBoundingClientRect();
		sig.classList.add('animate');
	}

	function playVisibleInModal() {
		if (!modal.classList.contains('is-open')) {
			return;
		}
		modal.querySelectorAll('.sig').forEach(function (sig) {
			var panel = sig.closest('[data-quote-modal-panel]');
			if (!panel || !panel.hidden) {
				play(sig);
			}
		});
	}

	// Watch only the modal's own class and the panels' hidden flag: play()
	// changes the signature's class, which must not retrigger this.
	var watcher = new MutationObserver(playVisibleInModal);
	watcher.observe(modal, { attributes: true, attributeFilter: ['class'] });
	modal.querySelectorAll('[data-quote-modal-panel]').forEach(function (panel) {
		watcher.observe(panel, { attributes: true, attributeFilter: ['hidden'] });
	});
	// A #get-a-quote link opens the modal from quote-modal.js, which runs before
	// this file, so the watcher above misses that first open: play it now.
	playVisibleInModal();
}

/**
 * Hero tags (homepage hero and product hero): shows the tags one at a time on the
 * picture, moving to the next every four seconds. Holds still while the tab is hidden.
 */
(function () {
	Array.prototype.forEach.call(document.querySelectorAll('[data-hero-tags]'), function (list) {
		var tags = Array.prototype.slice.call(list.children);
		if (tags.length < 2) {
			return;
		}

		var current = 0;
		setInterval(function () {
			if (document.hidden) {
				return;
			}
			tags[current].classList.remove('is-visible');
			current = (current + 1) % tags.length;
			tags[current].classList.add('is-visible');
		}, 4000);
	});
})();
