/**
 * BTI Travel – Main JavaScript
 */
(function () {
    'use strict';

    // ============================================================
    // Mobile Navigation Toggle
    // ============================================================
    const toggle = document.querySelector('.menu-toggle');
    const nav    = document.querySelector('.site-nav');

    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            const expanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', String(!expanded));
            nav.classList.toggle('is-open');
        });

        // Close on outside click
        document.addEventListener('click', function (e) {
            if (!nav.contains(e.target) && !toggle.contains(e.target)) {
                nav.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // ============================================================
    // Sticky Header Shadow
    // ============================================================
    const header = document.querySelector('.site-header');
    if (header) {
        window.addEventListener('scroll', function () {
            header.style.boxShadow = window.scrollY > 20
                ? '0 2px 20px rgba(0,0,0,.12)'
                : '0 1px 8px rgba(0,0,0,.08)';
        }, { passive: true });
    }

    // ============================================================
    // Newsletter Form (AJAX)
    // ============================================================
    const newsletterForm = document.getElementById('newsletter-form');
    if (newsletterForm && typeof btiTravel !== 'undefined') {
        newsletterForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const emailInput = this.querySelector('[name="email"]');
            const btn        = this.querySelector('[type="submit"]');
            const email      = emailInput ? emailInput.value : '';

            btn.disabled    = true;
            btn.textContent = 'Subscribing…';

            const data = new FormData();
            data.append('action', 'bti_newsletter');
            data.append('nonce',  btiTravel.nonce);
            data.append('email',  email);

            fetch(btiTravel.ajaxUrl, { method: 'POST', body: data })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    btn.textContent = res.success
                        ? (res.data.message || 'Subscribed!')
                        : (res.data.message || 'Something went wrong.');
                    if (res.success && emailInput) emailInput.value = '';
                })
                .catch(function () {
                    btn.textContent = 'Error. Please try again.';
                })
                .finally(function () {
                    btn.disabled = false;
                });
        });
    }

    // ============================================================
    // Scroll Reveal (lightweight, no dependency)
    // ============================================================
    if ('IntersectionObserver' in window) {
        const style = document.createElement('style');
        style.textContent = '.js-reveal{opacity:0;transform:translateY(24px);transition:opacity .5s ease,transform .5s ease}.js-reveal.is-visible{opacity:1;transform:none}';
        document.head.appendChild(style);

        const targets = document.querySelectorAll('.card, .feature-item, .testimonial, .destination-tile');
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        targets.forEach(function (el) {
            el.classList.add('js-reveal');
            observer.observe(el);
        });
    }

})();
