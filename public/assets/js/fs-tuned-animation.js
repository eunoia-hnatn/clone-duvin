jQuery(document).ready(function ($) {
	var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var elements = $('[data-animate]');

	if (!elements.length) {
		return;
	}

	function shouldSkipElement(el) {
		var $el = $(el);
		if ($el.closest('.slider-type-fade').length) {
			var slide = $el.closest('.flickity-slider > *');
			if (slide.length && !slide.hasClass('is-selected')) {
				return true;
			}
		}
		return false;
	}

	function revealElement(el) {
		if (el.getAttribute('data-animated') === 'true') {
			return;
		}
		if (shouldSkipElement(el)) {
			return;
		}
		el.setAttribute('data-animated', 'true');
	}

	function isInOrAboveViewport(el) {
		if (typeof el.getBoundingClientRect !== 'function') {
			return true;
		}
		var rect = el.getBoundingClientRect();
		var viewportH = window.innerHeight || document.documentElement.clientHeight || 800;
		return rect.top <= viewportH * 0.96;
	}

	function scanVisibleAnimations() {
		elements.each(function () {
			if (reducedMotion || isInOrAboveViewport(this)) {
				revealElement(this);
			}
		});
	}

	if (reducedMotion) {
		scanVisibleAnimations();
		return;
	}

	if (typeof window.IntersectionObserver === 'function') {
		var observer = new window.IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting || entry.boundingClientRect.top <= (window.innerHeight || 800)) {
					revealElement(entry.target);
					observer.unobserve(entry.target);
				}
			});
		}, {
			threshold: 0.02,
			rootMargin: '0px 0px 48px 0px'
		});

		elements.each(function () {
			if (!isInOrAboveViewport(this)) {
				observer.observe(this);
			}
		});
	}

	scanVisibleAnimations();
	$(window).on('load scroll resize', scanVisibleAnimations);
});