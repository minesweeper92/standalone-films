/**
 * Standalone Films — front-end interactions.
 *
 * Depends on:
 *   - GSAP 3 + ScrollTrigger
 *   - Lenis 1
 */
(function () {
	'use strict';

	const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	const fineP   = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

	/* ----------------------------- Preloader ---------------------------- */
	const pre = document.querySelector('[data-sf-preloader]');
	const finishPreloader = () => {
		if (!pre) return;
		pre.classList.add('is-done');
		document.body.classList.remove('sf-loading');
		setTimeout(() => pre.remove(), 700);
	};
	if (pre) {
		// Wait for window load + a min duration so the stroke animation gets to play.
		const minMs = reduced ? 200 : 2200;
		const start = Date.now();
		window.addEventListener('load', () => {
			const wait = Math.max(0, minMs - (Date.now() - start));
			setTimeout(finishPreloader, wait);
		});
		// Failsafe in case `load` is delayed by a stuck media element.
		setTimeout(finishPreloader, reduced ? 600 : 4500);
	} else {
		document.body.classList.remove('sf-loading');
	}

	/* ------------------------------ Lenis ------------------------------- */
	let lenis = null;
	if (window.Lenis && !reduced) {
		lenis = new window.Lenis({
			duration: 1.1,
			smoothWheel: true,
			lerp: 0.1,
		});
		document.documentElement.classList.add('lenis-smooth');
		const raf = (t) => { lenis.raf(t); requestAnimationFrame(raf); };
		requestAnimationFrame(raf);
	}

	/* -------------------------- GSAP + Triggers ------------------------- */
	const hasGsap = !!window.gsap;
	const hasST   = hasGsap && window.ScrollTrigger;
	if (hasST) {
		gsap.registerPlugin(ScrollTrigger);
		// Connect Lenis to ScrollTrigger.
		if (lenis) {
			lenis.on('scroll', ScrollTrigger.update);
			gsap.ticker.add((time) => lenis.raf(time * 1000));
			gsap.ticker.lagSmoothing(0);
		}
	}

	/* ------------------------ Header scroll state ----------------------- */
	const header = document.querySelector('[data-sf-header]');
	if (header) {
		const onScroll = () => {
			header.classList.toggle('is-scrolled', window.scrollY > 8);
		};
		onScroll();
		window.addEventListener('scroll', onScroll, { passive: true });
	}

	/* ---------------------------- Mobile nav ---------------------------- */
	const toggle = document.querySelector('[data-sf-nav-toggle]');
	const nav = document.getElementById('sf-primary-nav');
	if (toggle && nav) {
		toggle.addEventListener('click', () => {
			const open = nav.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			document.body.style.overflow = open ? 'hidden' : '';
		});
		nav.addEventListener('click', (e) => {
			if (e.target.matches('a')) {
				nav.classList.remove('is-open');
				toggle.setAttribute('aria-expanded', 'false');
				document.body.style.overflow = '';
			}
		});
	}

	/* ------------------- Active nav link by current path ---------------- */
	const here = window.location.pathname.replace(/\/$/, '') || '/';
	document.querySelectorAll('.sf-nav__link').forEach((a) => {
		const href = new URL(a.href, window.location.origin).pathname.replace(/\/$/, '') || '/';
		if (href === here) a.classList.add('is-active');
	});

	/* ------------------------- Custom cursor ---------------------------- */
	const cursor = document.querySelector('[data-sf-cursor]');
	if (cursor && fineP && !reduced) {
		document.documentElement.classList.add('sf-cursor-active');
		const target = { x: -100, y: -100 };
		const pos    = { x: -100, y: -100 };

		window.addEventListener('mousemove', (e) => {
			target.x = e.clientX;
			target.y = e.clientY;
			cursor.classList.add('is-active');
		});
		window.addEventListener('mouseleave', () => cursor.classList.remove('is-active'));

		const tick = () => {
			pos.x += (target.x - pos.x) * 0.18;
			pos.y += (target.y - pos.y) * 0.18;
			cursor.style.transform = `translate3d(${pos.x}px, ${pos.y}px, 0)`;
			requestAnimationFrame(tick);
		};
		tick();

		// Hover detection
		const watchSelector = 'a.sf-film-card, .sf-showreel__frame, [data-sf-showreel]';
		const hoverSelector = 'a, button, [role="button"], .sf-services__item, .sf-filter__chip';
		document.addEventListener('mouseover', (e) => {
			if (e.target.closest(watchSelector)) {
				cursor.classList.add('is-watch');
				cursor.classList.remove('is-hover');
			} else if (e.target.closest(hoverSelector)) {
				cursor.classList.add('is-hover');
				cursor.classList.remove('is-watch');
			}
		});
		document.addEventListener('mouseout', (e) => {
			if (!e.relatedTarget || !e.relatedTarget.closest) {
				cursor.classList.remove('is-hover', 'is-watch');
				return;
			}
			if (!e.relatedTarget.closest(watchSelector)) cursor.classList.remove('is-watch');
			if (!e.relatedTarget.closest(hoverSelector)) cursor.classList.remove('is-hover');
		});
	}

	/* ----------------- Helpers: split text into spans -------------------- */
	const splitWords = (root) => {
		const text = root.textContent.trim();
		root.textContent = '';
		text.split(/\s+/).forEach((word) => {
			const w = document.createElement('span');
			w.className = 'sf-word';
			const inner = document.createElement('span');
			inner.textContent = word;
			w.appendChild(inner);
			root.appendChild(w);
			root.appendChild(document.createTextNode(' '));
		});
	};
	document.querySelectorAll('[data-sf-words]').forEach(splitWords);

	const splitLines = (root) => {
		// Wrap inline content for slide-up animation.
		const inner = root.firstElementChild ? root : root;
		inner.style.display = 'block';
	};
	document.querySelectorAll('[data-sf-split]').forEach(splitLines);

	/* ------------------------ Hero animations --------------------------- */
	if (hasGsap) {
		const heroEyebrow = document.querySelector('.sf-hero__eyebrow');
		const heroLines   = document.querySelectorAll('.sf-hero__title .sf-line');
		const heroLede    = document.querySelector('.sf-hero__lede');
		const heroActions = document.querySelector('.sf-hero__actions');

		const heroTL = gsap.timeline({ delay: reduced ? 0 : 0.4 });
		if (heroEyebrow) {
			gsap.set(heroEyebrow, { opacity: 0, y: 20 });
			heroTL.to(heroEyebrow, { opacity: 1, y: 0, duration: 0.8, ease: 'power3.out' }, 0);
		}
		if (heroLines.length) {
			heroLines.forEach((line) => {
				const inner = line.firstElementChild || line;
				gsap.set(inner, { y: '110%' });
			});
			heroTL.to(Array.from(heroLines).map(l => l.firstElementChild || l), {
				y: '0%',
				duration: 1.2,
				ease: 'power4.out',
				stagger: 0.12,
			}, 0.15);
		}
		if (heroLede) {
			gsap.set(heroLede, { opacity: 0, y: 20 });
			heroTL.to(heroLede, { opacity: 1, y: 0, duration: 0.9, ease: 'power3.out' }, 0.7);
		}
		if (heroActions) {
			gsap.set(heroActions, { opacity: 0, y: 20 });
			heroTL.to(heroActions, { opacity: 1, y: 0, duration: 0.9, ease: 'power3.out' }, 0.85);
		}
	}

	/* ------------------- Scroll-driven word reveals --------------------- */
	if (hasST && !reduced) {
		document.querySelectorAll('[data-sf-words]').forEach((el) => {
			const wordEls = el.querySelectorAll('.sf-word > span');
			gsap.fromTo(wordEls,
				{ y: '110%' },
				{
					y: '0%',
					duration: 1,
					ease: 'power4.out',
					stagger: 0.05,
					scrollTrigger: {
						trigger: el,
						start: 'top 80%',
					},
				}
			);
		});

		// Generic fade-in
		document.querySelectorAll('[data-sf-fade]').forEach((el) => {
			gsap.fromTo(el,
				{ opacity: 0, y: 28 },
				{
					opacity: 1, y: 0, duration: 0.9, ease: 'power3.out',
					scrollTrigger: { trigger: el, start: 'top 88%' },
				}
			);
		});

		// Services list — staggered entrance
		const serviceItems = document.querySelectorAll('[data-sf-service-item]');
		if (serviceItems.length) {
			gsap.fromTo(serviceItems,
				{ opacity: 0, y: 40 },
				{
					opacity: 1, y: 0,
					duration: 0.65, ease: 'power3.out',
					stagger: 0.12,
					scrollTrigger: {
						trigger: serviceItems[0].closest('[data-sf-services]') || serviceItems[0].closest('ul') || serviceItems[0],
						start: 'top 82%',
					},
				}
			);
		}
	} else {
		// Reduced motion: just show the content
		document.querySelectorAll('[data-sf-fade]').forEach(el => el.classList.add('is-revealed'));
		document.querySelectorAll('[data-sf-words] .sf-word > span').forEach(el => el.style.transform = 'none');
	}

	/* -------- Parallax on hero video / single-film hero video ----------- */
	if (hasST && !reduced) {
		gsap.utils.toArray('.sf-hero__video, .sf-single__video').forEach((video) => {
			gsap.to(video, {
				yPercent: 18,
				ease: 'none',
				scrollTrigger: {
					trigger: video.closest('section') || video,
					start: 'top top',
					end: 'bottom top',
					scrub: true,
				},
			});
		});
	}

	/* --------------- Films horizontal scroll on home -------------------- */
	if (hasST && !reduced) {
		const wrapper = document.querySelector('[data-sf-films-scroll]');
		const track   = document.querySelector('[data-sf-films-track]');
		if (wrapper && track && window.matchMedia('(min-width: 881px)').matches) {
			const computeDistance = () => track.scrollWidth - window.innerWidth + 80;
			gsap.to(track, {
				x: () => -computeDistance(),
				ease: 'none',
				scrollTrigger: {
					trigger: wrapper,
					start: 'top top',
					end: () => '+=' + computeDistance(),
					scrub: 0.6,
					pin: true,
					anticipatePin: 1,
					invalidateOnRefresh: true,
				},
			});
		}
	}

	/* ------------------------ Stat counters ----------------------------- */
	if (hasST) {
		document.querySelectorAll('[data-sf-count]').forEach((el) => {
			const target = parseFloat(el.getAttribute('data-sf-count'));
			if (Number.isNaN(target)) return;
			ScrollTrigger.create({
				trigger: el,
				start: 'top 85%',
				once: true,
				onEnter: () => {
					gsap.fromTo(el,
						{ innerText: 0 },
						{
							innerText: target,
							duration: 1.6,
							ease: 'power2.out',
							snap: { innerText: 1 },
							onUpdate() {
								el.textContent = Math.floor(this.targets()[0].innerText);
							},
						}
					);
				},
			});
		});
	}

	/* ----------------- Hover-video on film cards ------------------------ */
	const cards = document.querySelectorAll('.sf-film-card');
	cards.forEach((card) => {
		const video = card.querySelector('.sf-film-card__video');
		const enter = () => {
			card.classList.add('is-hover');
			if (video && video.dataset.src) {
				if (!video.src) video.src = video.dataset.src;
				const p = video.play();
				if (p && p.catch) p.catch(() => {});
			}
		};
		const leave = () => {
			card.classList.remove('is-hover');
			if (video) {
				try { video.pause(); video.currentTime = 0; } catch (e) {}
			}
		};
		card.addEventListener('mouseenter', enter);
		card.addEventListener('mouseleave', leave);
		card.addEventListener('focusin', enter);
		card.addEventListener('focusout', leave);
	});

	/* ------------------------- Card 3D tilt ----------------------------- */
	if (fineP && !reduced) {
		document.querySelectorAll('[data-tilt]').forEach((el) => {
			const media = el.querySelector('.sf-film-card__media') || el;
			let rect = null;
			const onEnter = () => { rect = el.getBoundingClientRect(); };
			const onMove = (e) => {
				if (!rect) rect = el.getBoundingClientRect();
				const x = (e.clientX - rect.left) / rect.width  - 0.5;
				const y = (e.clientY - rect.top)  / rect.height - 0.5;
				media.style.transform = `perspective(900px) rotateX(${(-y * 6).toFixed(2)}deg) rotateY(${(x * 8).toFixed(2)}deg) translateZ(0)`;
			};
			const onLeave = () => {
				media.style.transform = '';
				rect = null;
			};
			el.addEventListener('mouseenter', onEnter);
			el.addEventListener('mousemove', onMove);
			el.addEventListener('mouseleave', onLeave);
		});
	}

	/* ------------------------ Showreel play ----------------------------- */
	const reel = document.querySelector('[data-sf-showreel]');
	if (reel) {
		const v = reel.querySelector('video');
		reel.addEventListener('click', () => {
			if (!v) return;
			if (reel.classList.contains('is-playing')) {
				v.pause();
				v.muted = true;
				reel.classList.remove('is-playing');
			} else {
				const tryPlay = (muted) => {
					v.muted = muted;
					const p = v.play();
					if (p instanceof Promise) {
						p.then(() => reel.classList.add('is-playing'))
						 .catch(() => { if (!muted) tryPlay(true); });
					} else {
						reel.classList.add('is-playing');
					}
				};
				tryPlay(false);
			}
		});
	}

	/* --------------------- Page transition curtain ---------------------- */
	const curtain = document.querySelector('[data-sf-curtain]');
	if (curtain && !reduced) {
		// Outgoing transition for same-origin navigations
		document.addEventListener('click', (e) => {
			const a = e.target.closest('a');
			if (!a) return;
			const href = a.getAttribute('href');
			if (!href) return;
			if (a.target === '_blank' || a.hasAttribute('download')) return;
			if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;
			let url;
			try { url = new URL(a.href, window.location.href); } catch (err) { return; }
			if (url.origin !== window.location.origin) return;
			if (url.pathname === window.location.pathname && url.hash) return;
			// Skip in-admin links
			if (url.pathname.startsWith('/wp-admin') || url.pathname.startsWith('/wp-login')) return;
			e.preventDefault();
			curtain.classList.remove('is-out');
			curtain.classList.add('is-in');
			setTimeout(() => { window.location.href = a.href; }, 520);
		});
		// Reveal on entry
		window.addEventListener('pageshow', () => {
			curtain.classList.remove('is-in');
			curtain.classList.add('is-out');
			setTimeout(() => curtain.classList.remove('is-out'), 600);
		});
	}

	/* ---------------- Refresh ScrollTrigger after preloader ------------- */
	if (hasST) {
		setTimeout(() => ScrollTrigger.refresh(), reduced ? 100 : 2400);
	}
})();
