/**
 * BTI Travel — main.js
 * Vanilla ES6+, no dependencies.
 */

// ============================================================
// DOM Ready helper
// ============================================================
const ready = (fn) => {
    if (document.readyState !== 'loading') {
        fn();
    } else {
        document.addEventListener('DOMContentLoaded', fn);
    }
};

// ============================================================
// Mobile Navigation
// ============================================================
const initNav = () => {
    const toggle = document.querySelector('.menu-toggle');
    const nav    = document.querySelector('.site-nav');
    if (!toggle || !nav) return;

    const open  = () => { nav.classList.add('is-open');    toggle.setAttribute('aria-expanded', 'true'); };
    const close = () => { nav.classList.remove('is-open'); toggle.setAttribute('aria-expanded', 'false'); };

    toggle.addEventListener('click', () => {
        toggle.getAttribute('aria-expanded') === 'true' ? close() : open();
    });

    // Close on outside click
    document.addEventListener('click', (e) => {
        if (!nav.contains(e.target) && !toggle.contains(e.target)) close();
    });

    // Close on Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') close();
    });

    // Mark active link
    const links = nav.querySelectorAll('a');
    links.forEach((link) => {
        if (link.href === location.href) link.classList.add('active');
    });
};

// ============================================================
// Sticky Header Shadow
// ============================================================
const initHeaderScroll = () => {
    const header = document.querySelector('.site-header');
    if (!header) return;

    const update = () => {
        header.style.boxShadow = window.scrollY > 20
            ? '0 2px 20px rgba(0,0,0,.14)'
            : '';
    };

    window.addEventListener('scroll', update, { passive: true });
    update();
};

// ============================================================
// Scroll Reveal (IntersectionObserver)
// ============================================================
const initReveal = () => {
    if (!('IntersectionObserver' in window)) return;

    const targets = document.querySelectorAll(
        '.card, .feature-item, .testimonial, .destination-tile, .js-reveal'
    );

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.1, rootMargin: '0px 0px -40px 0px' }
    );

    targets.forEach((el) => {
        el.classList.add('js-reveal');
        observer.observe(el);
    });
};

// ============================================================
// Toast Notification
// ============================================================
const showToast = (message, type = 'success', duration = 4000) => {
    let toast = document.querySelector('.toast');

    if (!toast) {
        toast = document.createElement('div');
        toast.className = 'toast';
        toast.setAttribute('role', 'status');
        toast.setAttribute('aria-live', 'polite');
        document.body.appendChild(toast);
    }

    toast.textContent  = message;
    toast.className    = `toast toast--${type}`;

    // Force reflow so transition fires on re-show
    void toast.offsetHeight;
    toast.classList.add('is-visible');

    clearTimeout(toast._timer);
    toast._timer = setTimeout(() => toast.classList.remove('is-visible'), duration);
};

// ============================================================
// Newsletter Form
// ============================================================
const initNewsletter = () => {
    const form = document.getElementById('newsletter-form');
    if (!form) return;

    const emailInput = form.querySelector('[name="email"]');
    const btn        = form.querySelector('[type="submit"]');
    const msgEl      = form.querySelector('.newsletter__message');

    const setMessage = (text, type) => {
        if (!msgEl) return;
        msgEl.textContent = text;
        msgEl.className   = `newsletter__message newsletter__message--${type}`;
    };

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const email = emailInput?.value.trim();
        if (!email) return;

        btn.disabled    = true;
        btn.textContent = 'Subscribing…';
        setMessage('', '');

        try {
            // Replace with your actual API endpoint
            const res = await fetch('/api/newsletter', {
                method:  'POST',
                headers: { 'Content-Type': 'application/json' },
                body:    JSON.stringify({ email }),
            });

            const data = await res.json();

            if (res.ok && data.success) {
                setMessage('Thanks for subscribing!', 'success');
                showToast('You\'re on the list!', 'success');
                form.reset();
            } else {
                throw new Error(data.message || 'Subscription failed.');
            }
        } catch (err) {
            const msg = err.message || 'Something went wrong. Please try again.';
            setMessage(msg, 'error');
            showToast(msg, 'error');
        } finally {
            btn.disabled    = false;
            btn.textContent = 'Subscribe';
        }
    });
};

// ============================================================
// Hero Search Form
// ============================================================
const initHeroSearch = () => {
    const form = document.getElementById('hero-search-form');
    if (!form) return;

    form.addEventListener('submit', (e) => {
        e.preventDefault();

        const destination = form.querySelector('[name="destination"]')?.value.trim();
        const date        = form.querySelector('[name="date"]')?.value;
        const guests      = form.querySelector('[name="guests"]')?.value;

        const params = new URLSearchParams();
        if (destination) params.set('destination', destination);
        if (date)        params.set('date', date);
        if (guests)      params.set('guests', guests);

        window.location.href = `/tours?${params.toString()}`;
    });
};

// ============================================================
// Smooth Scroll for anchor links
// ============================================================
const initSmoothScroll = () => {
    document.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener('click', (e) => {
            const id = link.getAttribute('href').slice(1);
            const target = document.getElementById(id);
            if (!target) return;

            e.preventDefault();
            const offset = parseInt(
                getComputedStyle(document.documentElement)
                    .getPropertyValue('--nav-height') || '72',
                10
            );
            const top = target.getBoundingClientRect().top + window.scrollY - offset;
            window.scrollTo({ top, behavior: 'smooth' });
        });
    });
};

// ============================================================
// Stats counter animation
// ============================================================
const animateCounter = (el, target, duration = 1500) => {
    const start     = performance.now();
    const startVal  = 0;
    const isDecimal = target % 1 !== 0;

    const tick = (now) => {
        const elapsed  = now - start;
        const progress = Math.min(elapsed / duration, 1);
        // Ease-out cubic
        const eased    = 1 - Math.pow(1 - progress, 3);
        const current  = startVal + eased * (target - startVal);

        el.textContent = isDecimal
            ? current.toFixed(1)
            : Math.floor(current).toLocaleString();

        if (progress < 1) requestAnimationFrame(tick);
        else el.textContent = target.toLocaleString() + (el.dataset.suffix || '');
    };

    requestAnimationFrame(tick);
};

const initStats = () => {
    const statEls = document.querySelectorAll('[data-count]');
    if (!statEls.length || !('IntersectionObserver' in window)) return;

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const el     = entry.target;
                    const target = parseFloat(el.dataset.count);
                    animateCounter(el, target);
                    observer.unobserve(el);
                }
            });
        },
        { threshold: 0.5 }
    );

    statEls.forEach((el) => observer.observe(el));
};

// ============================================================
// Back to Top button
// ============================================================
const initBackToTop = () => {
    const btn = document.getElementById('back-to-top');
    if (!btn) return;

    window.addEventListener('scroll', () => {
        btn.classList.toggle('is-visible', window.scrollY > 500);
    }, { passive: true });

    btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
};

// ============================================================
// Init
// ============================================================
ready(() => {
    initNav();
    initHeaderScroll();
    initReveal();
    initNewsletter();
    initHeroSearch();
    initSmoothScroll();
    initStats();
    initBackToTop();
});
