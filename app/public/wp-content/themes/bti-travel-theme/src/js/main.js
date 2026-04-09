/**
 * BTI Travel — Back to Iceland Travel
 * Vanilla ES6+. Bootstrap handles collapse/dropdowns.
 */

const ready = (fn) => {
    if (document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
};

// Header: transparent → solid on scroll
const initHeader = () => {
    const header = document.querySelector('.site-header');
    if (!header) return;
    const update = () => header.classList.toggle('is-scrolled', window.scrollY > 60);
    window.addEventListener('scroll', update, { passive: true });
    update();
};

// Mobile nav toggle
const initNav = () => {
    const toggle = document.querySelector('.menu-toggle');
    const nav    = document.querySelector('.site-nav');
    if (!toggle || !nav) return;

    const open  = () => { nav.classList.add('is-open');    toggle.setAttribute('aria-expanded', 'true'); };
    const close = () => { nav.classList.remove('is-open'); toggle.setAttribute('aria-expanded', 'false'); };

    toggle.addEventListener('click', () =>
        toggle.getAttribute('aria-expanded') === 'true' ? close() : open()
    );
    document.addEventListener('click', (e) => {
        if (!nav.contains(e.target) && !toggle.contains(e.target)) close();
    });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
};

// Hero Swiper slider
const initHeroSwiper = () => {
    const el = document.querySelector('.hero-swiper');
    if (!el || typeof window.Swiper === 'undefined') return;

    // Remove loop so each video plays once and we control the transition
    el.querySelectorAll('.hero-slide__video').forEach(v => v.removeAttribute('loop'));

    const swiper = new window.Swiper(el, {
        loop:       true,
        speed:      3000,
        effect:     'fade',
        fadeEffect: { crossFade: true },
        autoplay:   false,   // driven by video duration
        pagination: {
            el:        el.querySelector('.hero-swiper__pagination'),
            clickable: true,
        },
    });

    const PRELOAD_BEFORE  = 5;  // seconds before end to warm up next video
    const TRANSITION_SECS = 3;  // must match speed / 1000

    let activeVideo  = null;
    let onTimeUpdate = null;
    let preloadDone  = false;

    const clearVideoHandler = () => {
        if (activeVideo && onTimeUpdate) {
            activeVideo.removeEventListener('timeupdate', onTimeUpdate);
        }
        activeVideo  = null;
        onTimeUpdate = null;
        preloadDone  = false;
    };

    const attachVideoHandler = (slideEl) => {
        clearVideoHandler();
        const video = slideEl?.querySelector('.hero-slide__video');
        if (!video) return;

        activeVideo = video;
        preloadDone = false;

        onTimeUpdate = () => {
            const remaining = video.duration - video.currentTime;
            if (isNaN(remaining) || remaining <= 0) return;

            // Warm up next video 5 sec before the end
            if (!preloadDone && remaining <= PRELOAD_BEFORE) {
                preloadDone = true;
                const nextSlide = el.querySelector('.swiper-slide-next');
                const nextVideo = nextSlide?.querySelector('.hero-slide__video');
                if (nextVideo) {
                    nextVideo.currentTime = 0;
                    nextVideo.play().catch(() => {});
                }
            }

            // Start the fade so it finishes right as the video ends
            if (remaining <= TRANSITION_SECS) {
                clearVideoHandler();
                swiper.slideNext();
            }
        };

        video.addEventListener('timeupdate', onTimeUpdate);

        // If already playing (was preloaded), don't restart it
        if (video.paused) {
            video.currentTime = 0;
            video.play().catch(() => {});
        }
    };

    // Mark the active slide and attach its video handler
    const markActive = () => {
        el.querySelectorAll('.hero-slide').forEach(s => s.classList.remove('is-active'));
        const active = el.querySelector('.swiper-slide-active .hero-slide')
                    || el.querySelector('.swiper-slide-active');
        active?.classList.add('is-active');
        attachVideoHandler(active);
    };

    // If the user manually jumps slides, tear down the current video handler
    swiper.on('slideChange',             clearVideoHandler);
    swiper.on('init',                    markActive);
    swiper.on('slideChangeTransitionEnd', markActive);
    markActive();
};

// Hero Ken Burns effect trigger (legacy fallback)
const initHero = () => {
    const hero = document.querySelector('.hero');
    if (!hero) return;
    requestAnimationFrame(() => hero.classList.add('is-loaded'));
};

// Scroll Reveal
const initReveal = () => {
    if (!('IntersectionObserver' in window)) return;
    const targets = document.querySelectorAll('.js-reveal');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -80px 0px' });
    targets.forEach((el) => observer.observe(el));
};

// Toast
const showToast = (message, type = 'success', duration = 4000) => {
    let toast = document.querySelector('.toast-custom');
    if (!toast) {
        toast = document.createElement('div');
        toast.setAttribute('role', 'status');
        toast.setAttribute('aria-live', 'polite');
        document.body.appendChild(toast);
    }
    toast.textContent = message;
    toast.className   = `toast-custom toast-custom--${type}`;
    void toast.offsetHeight;
    toast.classList.add('is-visible');
    clearTimeout(toast._timer);
    toast._timer = setTimeout(() => toast.classList.remove('is-visible'), duration);
};

// Newsletter (WordPress AJAX)
const initNewsletter = () => {
    const form = document.getElementById('newsletter-form');
    if (!form) return;

    const emailInput = form.querySelector('[name="email"]');
    const btn        = form.querySelector('[type="submit"]');
    const msgEl      = form.querySelector('.newsletter-section__message');

    const setMsg = (text, type) => {
        if (!msgEl) return;
        msgEl.textContent = text;
        msgEl.className   = `newsletter-section__message newsletter-section__message--${type}`;
    };

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const email = emailInput?.value.trim();
        if (!email) return;

        btn.disabled    = true;
        btn.textContent = 'Subscribing\u2026';
        setMsg('', '');

        try {
            if (typeof btiTravel !== 'undefined') {
                const body = new FormData();
                body.append('action', 'bti_newsletter');
                body.append('nonce',  btiTravel.nonce);
                body.append('email',  email);
                const res  = await fetch(btiTravel.ajaxUrl, { method: 'POST', body });
                const data = await res.json();
                if (data.success) {
                    setMsg(data.data?.message || 'Thank you!', 'success');
                    showToast("You're on the list!", 'success');
                    form.reset();
                } else {
                    throw new Error(data.data?.message || 'Subscription failed.');
                }
            } else {
                const res  = await fetch('/api/newsletter', {
                    method: 'POST', headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email }),
                });
                const data = await res.json();
                if (res.ok && data.success) { setMsg('Thanks!', 'success'); showToast("You're on the list!", 'success'); form.reset(); }
                else throw new Error(data.message || 'Failed.');
            }
        } catch (err) {
            const msg = err.message || 'Something went wrong.';
            setMsg(msg, 'error');
            showToast(msg, 'error');
        } finally {
            btn.disabled    = false;
            btn.textContent = 'Subscribe';
        }
    });
};

// Smooth Scroll
const initSmoothScroll = () => {
    document.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener('click', (e) => {
            const id     = link.getAttribute('href').slice(1);
            const target = document.getElementById(id);
            if (!target) return;
            e.preventDefault();
            const offset = parseInt(getComputedStyle(document.documentElement).getPropertyValue('--nav-height') || '80', 10);
            window.scrollTo({ top: target.getBoundingClientRect().top + window.scrollY - offset, behavior: 'smooth' });
        });
    });
};

// Back to Top
const initBackToTop = () => {
    const btn = document.getElementById('back-to-top');
    if (!btn) return;
    window.addEventListener('scroll', () => btn.classList.toggle('is-visible', window.scrollY > 500), { passive: true });
    btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
};

// Counter animation
const animateCounter = (el, target, duration = 1800) => {
    const start = performance.now();
    const isDecimal = target % 1 !== 0;
    const tick = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const eased    = 1 - Math.pow(1 - progress, 3);
        el.textContent = isDecimal ? (eased * target).toFixed(1) : Math.floor(eased * target).toLocaleString();
        if (progress < 1) requestAnimationFrame(tick);
        else el.textContent = target.toLocaleString() + (el.dataset.suffix || '');
    };
    requestAnimationFrame(tick);
};

const initStats = () => {
    const els = document.querySelectorAll('[data-count]');
    if (!els.length || !('IntersectionObserver' in window)) return;
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                animateCounter(entry.target, parseFloat(entry.target.dataset.count));
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    els.forEach((el) => observer.observe(el));
};

// Puffin Section — auto-scrolling + draggable + swipable slides
const initPuffinSlides = () => {
    const strip = document.querySelector('.puffin-section__slides');
    if (!strip) return;

    const SPEED    = 1.2;  // px per frame (~72px/s at 60fps)
    const PAUSE_MS = 2000; // ms before auto-scroll resumes

    let animId     = null;
    let paused     = false;
    let pauseTimer = null;

    // Clone all children for seamless infinite loop
    const originals = Array.from(strip.children);
    originals.forEach((child) => strip.appendChild(child.cloneNode(true)));

    const halfWidth = () => strip.scrollWidth / 2;

    const startTick = () => {
        if (animId) return;
        animId = requestAnimationFrame(tick);
    };

    const pause = (duration = PAUSE_MS) => {
        paused = true;
        clearTimeout(pauseTimer);
        if (isFinite(duration)) {
            pauseTimer = setTimeout(() => {
                paused = false;
                startTick(); // restart loop if it was stopped
            }, duration);
        }
    };

    // ── Auto-scroll tick ──────────────────────────────────────
    const tick = () => {
        if (!paused) {
            strip.scrollLeft += SPEED;
            if (strip.scrollLeft >= halfWidth()) {
                strip.scrollLeft -= halfWidth();
            }
        }
        animId = requestAnimationFrame(tick);
    };

    // ── Mouse drag ────────────────────────────────────────────
    let isDragging = false;
    let lastX      = 0;

    strip.addEventListener('mousedown', (e) => {
        isDragging         = true;
        lastX              = e.clientX;
        strip.style.cursor = 'grabbing';
        e.preventDefault(); // prevent text selection during drag
        pause(Infinity);
    });

    window.addEventListener('mousemove', (e) => {
        if (!isDragging) return;
        const delta = lastX - e.clientX;
        lastX = e.clientX;
        let next = strip.scrollLeft + delta;
        if (next < 0) next += halfWidth();
        if (next >= halfWidth()) next -= halfWidth();
        strip.scrollLeft = next;
    });

    window.addEventListener('mouseup', () => {
        if (!isDragging) return;
        isDragging         = false;
        strip.style.cursor = '';
        pause(PAUSE_MS);
    });

    // ── Touch swipe ───────────────────────────────────────────
    let touchStartX  = 0;
    let touchScrollL = 0;

    strip.addEventListener('touchstart', (e) => {
        touchStartX  = e.touches[0].clientX;
        touchScrollL = strip.scrollLeft;
        pause(Infinity);
    }, { passive: true });

    strip.addEventListener('touchmove', (e) => {
        const walk = (touchStartX - e.touches[0].clientX) * 1.2;
        let next   = touchScrollL + walk;
        if (next < 0) next += halfWidth();
        if (next >= halfWidth()) next -= halfWidth();
        strip.scrollLeft = next;
    }, { passive: true });

    strip.addEventListener('touchend', () => {
        pause(PAUSE_MS);
    }, { passive: true });

    // ── Mouse wheel ───────────────────────────────────────────
    strip.addEventListener('wheel', (e) => {
        let next = strip.scrollLeft + e.deltaY * 0.5;
        if (next < 0) next += halfWidth();
        if (next >= halfWidth()) next -= halfWidth();
        strip.scrollLeft = next;
        pause(PAUSE_MS);
    }, { passive: true });

    // ── Only animate when visible ─────────────────────────────
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    startTick();
                } else {
                    cancelAnimationFrame(animId);
                    animId = null;
                    clearTimeout(pauseTimer);
                    paused = false; // reset so it resumes cleanly when visible again
                }
            });
        }, { threshold: 0 }); // fire as soon as any pixel is visible
        io.observe(strip);
    } else {
        startTick();
    }
};

// Init
ready(() => {
    initHeader();
    initNav();
    initHeroSwiper();
    initHero();
    initReveal();
    initNewsletter();
    initSmoothScroll();
    initStats();
    initBackToTop();
    initPuffinSlides();
});
