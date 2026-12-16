/**
 * Grandhaven Hotel — Interactive Vanilla JS
 */
(function () {
	'use strict';

	const cfg = window.grandhavenConfig || {};
	const i18n = cfg.i18n || {};
	const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	// 1. Header Scroll State
	const header = document.getElementById('site-header');
	if (header) {
		const onScroll = () => {
			header.classList.toggle('is-scrolled', window.scrollY > 40);
		};
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}

	// 2. Mobile Navigation Drawer
	const menuToggle = document.querySelector('.gh-menu-toggle');
	const drawer = document.getElementById('mobile-drawer');
	const drawerClose = document.querySelector('.gh-mobile-drawer__close');

	if (menuToggle && drawer) {
		const setDrawer = (open) => {
			drawer.classList.toggle('is-open', open);
			drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
			menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			document.body.style.overflow = open ? 'hidden' : '';
			if (!open) {
				menuToggle.focus();
			} else if (drawerClose) {
				drawerClose.focus();
			}
		};

		menuToggle.addEventListener('click', () => setDrawer(true));
		if (drawerClose) {
			drawerClose.addEventListener('click', () => setDrawer(false));
		}
		document.addEventListener('keydown', (e) => {
			if (e.key === 'Escape' && drawer.classList.contains('is-open')) {
				setDrawer(false);
			}
		});
	}

	// 3. Scroll Reveals
	const reveals = document.querySelectorAll('.gh-reveal');
	if (reveals.length) {
		if (reducedMotion || !('IntersectionObserver' in window)) {
			reveals.forEach((el) => el.classList.add('is-visible'));
		} else {
			const io = new IntersectionObserver(
				(entries) => {
					entries.forEach((entry) => {
						if (entry.isIntersecting) {
							entry.target.classList.add('is-visible');
							io.unobserve(entry.target);
						}
					});
				},
				{ threshold: 0.12 }
			);
			reveals.forEach((el) => io.observe(el));
		}
	}

	// Date validation helper
	function validateDatePair(checkinVal, checkoutVal) {
		if (!checkinVal || !checkoutVal) {
			return i18n.invalidDates || 'Please select valid check-in and check-out dates.';
		}
		const today = new Date();
		today.setHours(0, 0, 0, 0);
		const dIn = new Date(checkinVal + 'T00:00:00');
		const dOut = new Date(checkoutVal + 'T00:00:00');

		if (dIn < today) {
			return i18n.pastDate || 'Please select a check-in date from today onwards.';
		}
		if (dOut <= dIn) {
			return i18n.invalidDates || 'Check-out date must be at least one night after check-in.';
		}
		return '';
	}

	// 4. Homepage Quick Booking Bar Validation
	const quickForm = document.getElementById('gh-quick-booking-form');
	if (quickForm) {
		quickForm.addEventListener('submit', (e) => {
			const checkin = quickForm.querySelector('#qb-checkin').value;
			const checkout = quickForm.querySelector('#qb-checkout').value;
			const adults = parseInt(quickForm.querySelector('#qb-adults').value, 10);
			const errEl = document.getElementById('qb-error');

			let errorMsg = validateDatePair(checkin, checkout);
			if (!errorMsg && (!adults || adults < 1)) {
				errorMsg = i18n.invalidGuests || 'Please select at least 1 adult guest.';
			}

			if (errorMsg) {
				e.preventDefault();
				if (errEl) {
					errEl.textContent = errorMsg;
					errEl.hidden = false;
				}
			} else if (errEl) {
				errEl.hidden = true;
			}
		});
	}

	// 5. Room Archive Category Filter
	const filterBtns = document.querySelectorAll('.gh-filter-btn');
	const roomCards = document.querySelectorAll('#gh-rooms-grid .gh-room-card');
	if (filterBtns.length && roomCards.length) {
		filterBtns.forEach((btn) => {
			btn.addEventListener('click', () => {
				const filter = btn.dataset.filter;
				filterBtns.forEach((b) => b.classList.remove('is-active'));
				btn.classList.add('is-active');

				roomCards.forEach((card) => {
					const cats = (card.dataset.categories || '').split(' ');
					const show = filter === 'all' || cats.includes(filter);
					card.style.display = show ? '' : 'none';
				});
			});
		});
	}

	// 6. Gallery Lightbox using native <dialog>
	const lightbox = document.getElementById('gh-lightbox');
	const lbImg = document.getElementById('gh-lightbox-img');
	const lbCaption = document.getElementById('gh-lightbox-caption');
	const lbClose = document.querySelector('.gh-lightbox__close');

	if (lightbox && lbImg && typeof lightbox.showModal === 'function') {
		document.querySelectorAll('[data-lightbox-src]').forEach((trigger) => {
			trigger.addEventListener('click', () => {
				lbImg.src = trigger.dataset.lightboxSrc || '';
				lbImg.alt = trigger.dataset.lightboxCaption || '';
				if (lbCaption) {
					lbCaption.textContent = trigger.dataset.lightboxCaption || '';
				}
				lightbox.showModal();
			});
		});

		if (lbClose) {
			lbClose.addEventListener('click', () => lightbox.close());
		}

		lightbox.addEventListener('click', (e) => {
			if (e.target === lightbox) {
				lightbox.close();
			}
		});
	}

	// 7. Full Booking Enquiry Form (AJAX + Client Validation)
	const bookingForm = document.getElementById('gh-booking-enquiry-form');
	if (bookingForm && cfg.ajaxUrl) {
		bookingForm.addEventListener('submit', async (e) => {
			e.preventDefault();

			const feedback = document.getElementById('gh-booking-feedback');
			const submitBtn = document.getElementById('gh-booking-submit-btn');
			const checkin = bookingForm.querySelector('#gh-checkin').value;
			const checkout = bookingForm.querySelector('#gh-checkout').value;
			const adults = parseInt(bookingForm.querySelector('#gh-adults').value, 10);
			const guestName = bookingForm.querySelector('#gh-guest-name').value.trim();
			const guestEmail = bookingForm.querySelector('#gh-guest-email').value.trim();

			const showFeedback = (ok, msg) => {
				if (!feedback) return;
				feedback.className = 'gh-alert ' + (ok ? 'gh-alert--success' : 'gh-alert--error');
				feedback.textContent = msg;
				feedback.hidden = false;
				feedback.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth', block: 'nearest' });
			};

			const dateErr = validateDatePair(checkin, checkout);
			if (dateErr) return showFeedback(false, dateErr);
			if (!adults || adults < 1) return showFeedback(false, i18n.invalidGuests || 'Please select at least 1 adult.');
			if (!guestName || !guestEmail) return showFeedback(false, 'Please complete your name and email address.');

			const formData = new FormData(bookingForm);
			formData.append('action', 'grandhaven_booking_enquiry');
			formData.append('nonce', cfg.bookingNonce || '');

			if (submitBtn) {
				submitBtn.disabled = true;
				submitBtn.textContent = i18n.submitting || 'Submitting enquiry…';
			}

			try {
				const res = await fetch(cfg.ajaxUrl, { method: 'POST', body: formData });
				const json = await res.json();
				if (res.ok && json.success) {
					showFeedback(true, json.data.message);
					bookingForm.reset();
				} else {
					showFeedback(false, (json.data && json.data.message) || i18n.networkError);
				}
			} catch (err) {
				showFeedback(false, i18n.networkError || 'A network error occurred.');
			} finally {
				if (submitBtn) {
					submitBtn.disabled = false;
					submitBtn.textContent = i18n.submitBooking || 'Submit Booking Enquiry';
				}
			}
		});
	}

	// 8. Newsletter Subscription Form
	const nlForm = document.getElementById('gh-newsletter-form');
	if (nlForm && cfg.ajaxUrl) {
		nlForm.addEventListener('submit', async (e) => {
			e.preventDefault();
			const emailInput = document.getElementById('gh-newsletter-email');
			const feedback = document.getElementById('gh-newsletter-feedback');
			if (!emailInput || !feedback) return;

			const formData = new FormData();
			formData.append('action', 'grandhaven_newsletter_subscribe');
			formData.append('nonce', cfg.newsletterNonce || '');
			formData.append('email', emailInput.value.trim());

			try {
				const res = await fetch(cfg.ajaxUrl, { method: 'POST', body: formData });
				const json = await res.json();
				feedback.className = 'gh-alert ' + (res.ok && json.success ? 'gh-alert--success' : 'gh-alert--error');
				feedback.textContent = (json.data && json.data.message) || '';
				feedback.hidden = false;
				if (res.ok && json.success) {
					nlForm.reset();
				}
			} catch (err) {
				feedback.className = 'gh-alert gh-alert--error';
				feedback.textContent = i18n.networkError || 'Unable to subscribe right now.';
				feedback.hidden = false;
			}
		});
	}
})();
