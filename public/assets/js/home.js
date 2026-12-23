/* ============================================================================
   DuVin — Homepage JavaScript
   Interactive features: slider, tabs, mobile menu, etc.
   ============================================================================ */

	document.addEventListener('DOMContentLoaded', function () {
		// Initialize all components
		initSlider();
		initTabs();
		initMobileMenu();
		initSidebarMenuTabs();
		initHeaderDropdowns();
		initSmoothScroll();
		lazyLoadImages();
		initReveal();
	});

	function initReveal() {
		const candidates = document.querySelectorAll('#main [data-animate], #main .product-small.box');
		const reduced = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
		const observer = candidates.length && !reduced && window.IntersectionObserver
			? new window.IntersectionObserver(entries => {
				entries.forEach(entry => {
					if (!entry.isIntersecting) return;
					entry.target.classList.add('is-visible');
					observer.unobserve(entry.target);
				});
			}, { rootMargin: '0px 0px 40px 0px', threshold: 0.08 })
			: null;
		candidates.forEach(node => {
			// The old theme animation waits for a scroll event and can leave content invisible.
			node.removeAttribute('data-animate');
			node.style?.removeProperty('opacity');
			node.style?.removeProperty('transform');
			if (!observer || node.closest('.home-mainslider') || node.getBoundingClientRect().top < window.innerHeight) return;
			node.classList.add('duvin-reveal');
			observer.observe(node);
		});
	}

	/* ============================================================================
	   Hero Slider
	   ============================================================================ */
	function initSlider() {
		const slider = document.querySelector('.hero-slider');
		if (!slider || slider.classList.contains('flickity-enabled')) return;
		const slides = slider.querySelectorAll('.slide');
		const dots = slider.querySelectorAll('.dot');
		if (slides.length === 0) return;
		let currentSlide = 0;
		let autoplayInterval;

		function goToSlide(n) {
			if (!slides[n]) return;
			// Remove active class from all slides and dots
			slides.forEach(slide => slide.classList.remove('slide-active'));
			dots.forEach(dot => dot.classList.remove('active'));

			// Add active class to current slide and dot
			slides[n].classList.add('slide-active');
			if (dots[n]) dots[n].classList.add('active');

			currentSlide = n;
		}

		function nextSlide() {
			currentSlide = (currentSlide + 1) % slides.length;
			goToSlide(currentSlide);
		}

		function prevSlide() {
			currentSlide = (currentSlide - 1 + slides.length) % slides.length;
			goToSlide(currentSlide);
		}

		// Autoplay
		function startAutoplay() {
			stopAutoplay();
			if (slides.length > 1) autoplayInterval = setInterval(nextSlide, 3000);
		}

		function stopAutoplay() {
			clearInterval(autoplayInterval);
		}

		// Dot click handlers
		dots.forEach((dot, index) => {
			dot.addEventListener('click', () => {
				goToSlide(index);
				stopAutoplay();
				startAutoplay();
			});
		});

		// Pause on hover, resume on leave
		if (slider) {
			slider.addEventListener('mouseenter', stopAutoplay);
			slider.addEventListener('mouseleave', startAutoplay);
		}

		// Keyboard navigation
		document.addEventListener('keydown', (e) => {
			if (e.target?.closest?.('input, textarea, select, [contenteditable]')) return;
			if (e.key === 'ArrowLeft') prevSlide();
			if (e.key === 'ArrowRight') nextSlide();
		});

		// Start autoplay
		startAutoplay();
	}

	/* ============================================================================
	   Tab System
	   ============================================================================ */
	function initTabs() {
		const tabButtons = document.querySelectorAll('.tab-button');
		const tabPanels = document.querySelectorAll('.tab-panel');

		if (tabButtons.length === 0 || tabPanels.length === 0) return;

		tabButtons.forEach(button => {
			button.addEventListener('click', () => {
				const tabId = button.getAttribute('data-tab');
				const panel = tabId ? document.getElementById(tabId) : null;
				if (!panel) return;

				// Remove active class from all buttons and panels
				tabButtons.forEach(btn => btn.classList.remove('active'));
				tabPanels.forEach(panel => panel.classList.remove('active'));

				// Add active class to clicked button and corresponding panel
				button.classList.add('active');
				if (panel) {
					panel.classList.add('active');
				}
			});
		});
	}

	/* ============================================================================
	   Mobile Menu
	   ============================================================================ */
	function initMobileMenu() {
		const menuToggle = document.querySelector('.mobile-menu-toggle');
		const mobileMenu = document.querySelector('.mobile-menu');
		const menuClose = document.querySelector('.mobile-menu-close');
		const menuLinks = document.querySelectorAll('.mobile-menu-list a');

		if (!menuToggle || !mobileMenu) return;

		// Toggle menu
		menuToggle.addEventListener('click', () => {
			mobileMenu.classList.add('active');
			document.body.style.overflow = 'hidden';
		});

		// Close menu
		const closeMenu = () => {
			mobileMenu.classList.remove('active');
			document.body.style.overflow = 'auto';
		};

		if (menuClose) {
			menuClose.addEventListener('click', closeMenu);
		}

		// Close menu when link is clicked
		menuLinks.forEach(link => {
			link.addEventListener('click', closeMenu);
		});

		// Close menu when clicking outside
		document.addEventListener('click', (e) => {
			if (!mobileMenu.contains(e.target) && !menuToggle.contains(e.target)) {
				closeMenu();
			}
		});
	}

	/* Mobile drawer tabs and Magnific Popup lifecycle. */
	function initSidebarMenuTabs() {
		const menu = document.getElementById('main-menu');
		if (!menu) return;
		const tabs = Array.from(menu.querySelectorAll('[role="tab"][data-tab-target]'));
		const panels = Array.from(menu.querySelectorAll('[role="tabpanel"][data-tab]'));
		const closeButton = menu.querySelector('.mobile-menu-close');
		let opener = null;
		let scrollPosition = 0;
		let isOpen = false;
		let previousBodyStyle = null;

		function selectTab(tab, focus = false) {
			const target = tab.getAttribute('data-tab-target');
			tabs.forEach(item => {
				const active = item === tab;
				item.classList.toggle('active', active);
				item.setAttribute('aria-selected', String(active));
				item.tabIndex = active ? 0 : -1;
			});
			panels.forEach(panel => { panel.hidden = panel.getAttribute('data-tab') !== target; });
			if (focus) tab.focus();
		}

		menu.addEventListener('click', event => {
			const tab = event.target.closest?.('[role="tab"][data-tab-target]');
			if (tab && menu.contains(tab)) { event.preventDefault(); event.stopPropagation(); selectTab(tab); }
		}, true);
		menu.addEventListener('keydown', event => {
			const tab = event.target.closest?.('[role="tab"][data-tab-target]');
			if (!tab) return;
			const index = tabs.indexOf(tab);
			if (index < 0) return;
			if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') {
				event.preventDefault();
				selectTab(tabs[(index + (event.key === 'ArrowRight' ? 1 : tabs.length - 1)) % tabs.length], true);
			} else if (event.key === 'Home' || event.key === 'End') {
				event.preventDefault(); selectTab(tabs[event.key === 'Home' ? 0 : tabs.length - 1], true);
			}
		});
		closeButton?.addEventListener('click', () => window.jQuery?.magnificPopup?.close());
		document.addEventListener('click', event => {
			const trigger = event.target.closest?.('[data-open="#main-menu"]');
			if (trigger) opener = trigger;
		}, true);
		document.addEventListener('keydown', event => {
			if (!isOpen) return;
			if (event.key === 'Escape') { event.preventDefault(); window.jQuery?.magnificPopup?.close(); return; }
			if (event.key !== 'Tab') return;
			const focusable = Array.from(menu.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), summary'))
				.filter(node => !node.closest('[hidden]') && (node.matches('summary') || !node.closest('details:not([open])')) && node.getClientRects().length);
			if (!focusable.length) return;
			const first = focusable[0], last = focusable[focusable.length - 1];
			if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
			else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
		}, true);

		if (!window.jQuery) return;
		window.jQuery(document).on('mfpOpen', () => {
			const wrap = menu.closest('.mfp-wrap');
			if (!wrap) return;
			isOpen = true;
			wrap.classList.add('duvin-menu-wrap');
			scrollPosition = window.scrollY;
			document.documentElement.classList.add('duvin-menu-open');
			document.body.classList.add('duvin-menu-open');
			previousBodyStyle = {top: document.body.style.top, position: document.body.style.position, width: document.body.style.width};
			document.body.style.top = `-${scrollPosition}px`;
			document.body.style.position = 'fixed';
			document.body.style.width = '100%';
			if (opener) opener.setAttribute('aria-expanded', 'true');
			const current = menu.querySelector('[aria-current="page"]');
			if (current) {
				current.closest('details')?.setAttribute('open', '');
				const panel = current.closest('[role="tabpanel"]');
				const tab = tabs.find(item => item.getAttribute('aria-controls') === panel?.id);
				if (tab) selectTab(tab);
			}
			closeButton?.focus();
			// Magnific Popup focuses its wrapper 16ms after mfpOpen.
			setTimeout(() => { if (isOpen) closeButton?.focus(); }, 30);
		});
		window.jQuery(document).on('mfpAfterClose', () => {
			if (!isOpen) return;
			isOpen = false;
			document.documentElement.classList.remove('duvin-menu-open');
			document.body.classList.remove('duvin-menu-open');
			document.body.style.top = previousBodyStyle.top;
			document.body.style.position = previousBodyStyle.position;
			document.body.style.width = previousBodyStyle.width;
			window.scrollTo(0, scrollPosition);
			if (opener) { opener.setAttribute('aria-expanded', 'false'); opener.focus(); }
		});
	}

	/* Header "Về chúng tôi" dropdown keyboard Escape & outside-click support. */
	function initHeaderDropdowns() {
		const dropdowns = Array.from(document.querySelectorAll?.('.duvin-about-dropdown') || []);
		if (!dropdowns.length) return;

		function closeDropdown(item, focusTrigger = false) {
			const trigger = item.querySelector?.(':scope > .nav-top-link');
			item.classList.remove('current-dropdown', 'is-open');
			item.classList.add('is-closed');
			trigger?.setAttribute?.('aria-expanded', 'false');
			if (focusTrigger) {
				trigger?.focus?.();
			}
		}

		dropdowns.forEach(item => {
			const trigger = item.querySelector?.(':scope > .nav-top-link');
			const clearClosed = () => {
				item.classList.remove('is-closed');
				trigger?.setAttribute?.('aria-expanded', 'true');
			};
			item.addEventListener?.('mouseenter', clearClosed);
			item.addEventListener?.('mouseleave', () => {
				item.classList.remove('is-closed', 'current-dropdown', 'is-open');
				trigger?.setAttribute?.('aria-expanded', 'false');
			});
			trigger?.addEventListener?.('click', () => {
				item.classList.remove('is-closed');
			});
		});

		document.addEventListener('keydown', event => {
			if (event.key !== 'Escape') return;
			dropdowns.forEach(item => {
				const isExpanded = item.classList.contains('current-dropdown')
					|| item.classList.contains('is-open')
					|| item.matches?.(':hover')
					|| item.contains?.(document.activeElement);
				if (!isExpanded) return;
				const focusInsideMenu = Boolean(item.querySelector?.('.duvin-about-menu')?.contains?.(document.activeElement));
				closeDropdown(item, focusInsideMenu);
			});
		});

		document.addEventListener('click', event => {
			dropdowns.forEach(item => {
				if (!item.contains?.(event.target)) {
					item.classList.remove('current-dropdown', 'is-open', 'is-closed');
					item.querySelector?.(':scope > .nav-top-link')?.setAttribute?.('aria-expanded', 'false');
				}
			});
		});
	}

	/* ============================================================================
	   Smooth Scroll
	   ============================================================================ */
	function initSmoothScroll() {
		document.querySelectorAll('a[href^="#"]').forEach(anchor => {
				if (anchor.closest('[role="tablist"], .tabbed-content, .nav-tabs, .tabs')) return;
				anchor.addEventListener('click', function (e) {
					const href = this.getAttribute('href');
					if (!href || href === '#') return;
					let id;
					try {
						id = decodeURIComponent(href.slice(1));
					} catch {
						return;
					}
					const target = document.getElementById(id);
					if (target) {
						e.preventDefault();
						target.scrollIntoView({
							behavior: 'smooth',
							block: 'start'
						});
					}
				});
			});
		}

/* ============================================================================
   Utility Functions
   ============================================================================ */

// Debounce function for resize events
function debounce(func, wait) {
				let timeout;
				return function executedFunction(...args) {
					const later = () => {
						clearTimeout(timeout);
						func(...args);
					};
					clearTimeout(timeout);
					timeout = setTimeout(later, wait);
				};
			}

// Check if element is in viewport
function isInViewport(element) {
				if (!element || typeof element.getBoundingClientRect !== 'function') return false;
				const rect = element.getBoundingClientRect();
				return (
					rect.top >= 0 &&
					rect.left >= 0 &&
					rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
					rect.right <= (window.innerWidth || document.documentElement.clientWidth)
				);
			}

// Lazy load images
function lazyLoadImages() {
				if (!('IntersectionObserver' in window)) return;
				const images = document.querySelectorAll('img[data-src]');
				if (images.length === 0) return;
				const imageObserver = new window.IntersectionObserver((entries, observer) => {
					entries.forEach(entry => {
						if (entry.isIntersecting) {
							const img = entry.target;
							img.src = img.dataset.src;
							img.removeAttribute('data-src');
							observer.unobserve(img);
						}
					});
				});

				images.forEach(img => imageObserver.observe(img));
			}

/* ============================================================================
   Performance & Analytics
   ============================================================================ */

// Track slider interactions
document.addEventListener('click', function (e) {
				if (e.target?.matches?.('.dot')) {
					// Track slide change
					if (typeof gtag !== 'undefined') {
						gtag('event', 'slider_interaction', {
							'slide_index': Array.from(document.querySelectorAll('.dot')).indexOf(e.target)
						});
					}
				}
			});

		// Track tab interactions
		document.addEventListener('click', function (e) {
			if (e.target?.matches?.('.tab-button')) {
				// Track tab change
				if (typeof gtag !== 'undefined') {
					gtag('event', 'tab_interaction', {
						'tab_name': e.target.getAttribute('data-tab')
					});
				}
			}
		});

		// Track CTA clicks
		document.addEventListener('click', function (e) {
			const btn = e.target?.closest?.('.btn');
			if (btn) {
				if (typeof gtag !== 'undefined') {
					gtag('event', 'cta_click', {
						'cta_text': btn.textContent,
						'cta_href': btn.href
					});
				}
			}
		});

		/* ============================================================================
		   Form Handling
		   ============================================================================ */

		const searchForm = document.querySelector('.search-form');
		if (searchForm) {
			searchForm.addEventListener('submit', function (e) {
				const input = this.querySelector('.search-input');
				if (!input) return;
				const query = input.value.trim();
				if (query) {
					// Track search
					if (typeof gtag !== 'undefined') {
						gtag('event', 'search', {
							'search_term': query
						});
					}
				}
			});
		}

		/* ============================================================================
		   Accessibility Enhancements
		   ============================================================================ */

		// Add keyboard navigation for buttons
		document.querySelectorAll('.btn, .tab-button, .dot').forEach(button => {
			button.addEventListener('keypress', function (e) {
				if (e.key === 'Enter' || e.key === ' ') {
					e.preventDefault();
					this.click();
				}
			});
		});

		// Announce live regions to screen readers
		const announceToScreenReader = (message) => {
			if (!document.body) return;
			const announcement = document.createElement('div');
			announcement.setAttribute('role', 'status');
			announcement.setAttribute('aria-live', 'polite');
			announcement.setAttribute('aria-atomic', 'true');
			announcement.textContent = message;
			announcement.style.position = 'absolute';
			announcement.style.left = '-10000px';
			announcement.style.width = '1px';
			announcement.style.height = '1px';
			announcement.style.overflow = 'hidden';
			document.body.appendChild(announcement);

			setTimeout(() => {
				announcement.remove();
			}, 3000);
		};

		/* ============================================================================
		   Initialization
		   ============================================================================ */

		// Add loading complete indicator
		window.addEventListener('load', function () {
			if (document.body) document.body.classList.add('page-loaded');
		});
