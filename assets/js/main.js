/**
 * Standalone Films — front-end interactions.
 */
(function () {
	'use strict';

	// Mobile nav toggle
	const toggle = document.querySelector('[data-sf-nav-toggle]');
	const nav = document.getElementById('sf-primary-nav');
	if (toggle && nav) {
		toggle.addEventListener('click', () => {
			const open = nav.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			document.body.style.overflow = open ? 'hidden' : '';
		});
		// Close on link click
		nav.addEventListener('click', (e) => {
			if (e.target.matches('a')) {
				nav.classList.remove('is-open');
				toggle.setAttribute('aria-expanded', 'false');
				document.body.style.overflow = '';
			}
		});
	}

	// Mark current nav link active
	const here = window.location.pathname.replace(/\/$/, '') || '/';
	document.querySelectorAll('.sf-nav__link').forEach((a) => {
		const href = new URL(a.href, window.location.origin).pathname.replace(/\/$/, '') || '/';
		if (href === here) a.classList.add('is-active');
	});

	// Reveal on scroll
	const targets = document.querySelectorAll('.sf-section, .sf-film-card, .sf-service-card, .sf-service-row');
	targets.forEach((el) => el.setAttribute('data-sf-reveal', ''));

	if ('IntersectionObserver' in window) {
		const io = new IntersectionObserver((entries) => {
			entries.forEach((entry) => {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-revealed');
					io.unobserve(entry.target);
				}
			});
		}, { threshold: 0.08, rootMargin: '0px 0px -50px 0px' });
		targets.forEach((el) => io.observe(el));
	} else {
		targets.forEach((el) => el.classList.add('is-revealed'));
	}

	// Header shadow on scroll
	const header = document.querySelector('[data-sf-header]');
	if (header) {
		const onScroll = () => {
			header.classList.toggle('is-scrolled', window.scrollY > 8);
		};
		onScroll();
		window.addEventListener('scroll', onScroll, { passive: true });
	}
})();
