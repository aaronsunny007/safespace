/* Enhancements only: every page is complete and usable without this file. */
(function () {
	var root = document.documentElement;
	var calm = document.body.classList.contains('ss-calm');
	var still = calm || window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	root.classList.add('ss-js');

	function disclosure(button, panel) {
		if (!button || !panel) return;
		function set(open) {
			panel.classList.toggle('is-open', open);
			button.setAttribute('aria-expanded', open);
		}
		button.addEventListener('click', function () { set(!panel.classList.contains('is-open')); });
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && panel.classList.contains('is-open')) { set(false); button.focus(); }
		});
	}
	disclosure(document.querySelector('.ss-menu-button'), document.getElementById('ss-nav'));
	disclosure(document.querySelector('.ss-filters__toggle'), document.getElementById('ss-filter-fields'));

	// Reveal sections as they arrive. Only those still below the screen are ever hidden.
	if (still || !('IntersectionObserver' in window)) return;
	var observer = new IntersectionObserver(function (entries) {
		entries.forEach(function (entry) {
			if (entry.isIntersecting) {
				entry.target.classList.remove('is-waiting');
				observer.unobserve(entry.target);
			}
		});
	}, { rootMargin: '0px 0px -8% 0px' });
	document.querySelectorAll('.ss-section').forEach(function (section) {
		if (section.getBoundingClientRect().top > window.innerHeight) {
			section.classList.add('ss-reveal', 'is-waiting');
			observer.observe(section);
		}
	});
	// Keyboard users can jump to something not yet revealed.
	document.addEventListener('focusin', function (e) {
		var section = e.target.closest('.is-waiting');
		if (section) section.classList.remove('is-waiting');
	});
})();
