/**
 * BTI Travel — Back to Iceland Travel
 * Vanilla ES6+. Bootstrap handles collapse/dropdowns.
 */

const ready = (fn) => {
    if (document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
};

// PHP marks legal/policy templates with body.legal-page; on those pages the
// header must stay in its solid (is-scrolled) state always, regardless of
// scroll position or nav state. The body class is a one-way lock — JS never
// removes it — so anchoring on it makes the rule impossible to accidentally
// strip from any code path (mobile nav close, document click, scroll, etc).
const isHeaderForcedSolid = () =>
    document.body.classList.contains('legal-page') ||
    document.querySelector('.site-header')?.dataset.navForceSolid === 'true';

// Header: transparent → solid on scroll. Exposed so the nav can re-sync on close.
const updateHeaderScrolled = () => {
    const header = document.querySelector('.site-header');
    if (!header) return;
    if (isHeaderForcedSolid()) {
        header.classList.add('is-scrolled');
        return;
    }
    header.classList.toggle('is-scrolled', window.scrollY > 60);
};
const initHeader = () => {
    const header = document.querySelector('.site-header');
    if (!header) return;
    window.addEventListener('scroll', updateHeaderScrolled, { passive: true });
    updateHeaderScrolled();
};

// Mobile nav toggle
const initNav = () => {
    const toggle = document.querySelector('.menu-toggle');
    const nav    = document.querySelector('.site-nav');
    const header = document.querySelector('.site-header');
    if (!toggle || !nav) return;

    // Track when WE forced solid (vs PHP) so close() can revert only its
    // own change, never the page-level lock.
    let forcedSolidByNav = false;

    const open  = () => {
        nav.classList.add('is-open');
        document.body.classList.add('nav-open');
        toggle.setAttribute('aria-expanded', 'true');
        if (header && !isHeaderForcedSolid()) {
            header.dataset.navForceSolid = 'true';
            header.classList.add('is-scrolled');
            forcedSolidByNav = true;
        }
    };
    const close = () => {
        nav.classList.remove('is-open');
        document.body.classList.remove('nav-open');
        toggle.setAttribute('aria-expanded', 'false');
        if (header && forcedSolidByNav && !document.body.classList.contains('legal-page')) {
            delete header.dataset.navForceSolid;
            forcedSolidByNav = false;
            updateHeaderScrolled();
        }
    };

    toggle.addEventListener('click', () =>
        toggle.getAttribute('aria-expanded') === 'true' ? close() : open()
    );
    document.addEventListener('click', (e) => {
        if (!nav.contains(e.target) && !toggle.contains(e.target)) close();
    });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });

    // Close on real nav link tap (skip the inert "All Tours" parent)
    nav.querySelectorAll('a[href]:not([href="#"])').forEach((a) =>
        a.addEventListener('click', () => close())
    );

    // Drop the open state if viewport grows past the mobile breakpoint
    const mq = window.matchMedia('(min-width: 768px)');
    mq.addEventListener('change', (e) => { if (e.matches) close(); });
};

// Hero Swiper slider
const initHeroSwiper = () => {
    const el = document.querySelector('.hero-swiper');
    if (!el || typeof window.Swiper === 'undefined') return;

    // Remove loop so each video plays once and we control the transition
    el.querySelectorAll('.hero-slide__video').forEach(v => v.removeAttribute('loop'));

    const isMobile = window.matchMedia('(max-width: 767px)').matches;

    const swiper = new window.Swiper(el, {
        loop:       true,
        speed:      isMobile ? 600 : 3000,
        effect:     isMobile ? 'slide' : 'fade',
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

// Review carousel — drag, dots, active sync
const initReviewStrips = () => {
    const track = document.getElementById('rev-track');
    const dotsEl = document.getElementById('rev-dots');
    if (!track) return;

    const dots = dotsEl ? Array.from(dotsEl.querySelectorAll('.rev-dot')) : [];
    const cards = Array.from(track.querySelectorAll('.rev-card'));

    // ── Dot sync via IntersectionObserver ──────────────
    // Cards include the index-0 empty spacer; dots start at index 1.
    // Map dot[n] → card with data-index = n+1.
    if (dots.length && 'IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const cardIdx = parseInt(entry.target.dataset.index, 10);
                    if (cardIdx === 0) return; // ignore spacer
                    dots.forEach((d) => {
                        d.classList.toggle('is-active', parseInt(d.dataset.index, 10) === cardIdx);
                    });
                }
            });
        }, { root: track, threshold: 0.6 });
        cards.forEach((c) => io.observe(c));
    }

    // ── Dot click → scroll to card ──────────────────────
    dots.forEach((dot) => {
        dot.addEventListener('click', () => {
            const targetIdx = dot.dataset.index;
            const card = track.querySelector(`.rev-card[data-index="${targetIdx}"]`);
            if (!card) return;
            track.scrollTo({ left: card.offsetLeft - track.offsetLeft, behavior: 'smooth' });
        });
    });

    // ── Mouse drag ──────────────────────────────────────
    let isDragging = false;
    let startX = 0;
    let scrollLeft = 0;

    track.addEventListener('mousedown', (e) => {
        isDragging = true;
        startX = e.pageX - track.offsetLeft;
        scrollLeft = track.scrollLeft;
        track.classList.add('is-grabbing');
    });

    window.addEventListener('mouseup', () => {
        isDragging = false;
        track.classList.remove('is-grabbing');
    });

    window.addEventListener('mousemove', (e) => {
        if (!isDragging) return;
        e.preventDefault();
        const x = e.pageX - track.offsetLeft;
        track.scrollLeft = scrollLeft - (x - startX);
    });
};

// Gems of Iceland — lightbox gallery
const initGemsGallery = () => {
    const gallery   = document.querySelector('[data-gallery="gems"]');
    const lightbox  = document.getElementById('gems-lightbox');
    const backdrop  = document.getElementById('gems-lightbox-backdrop');
    if (!gallery || !lightbox || !backdrop) return;

    const images = window.gemsGalleryImages || [];
    if (!images.length) return;

    const imgEl          = lightbox.querySelector('.gems-lightbox__img');
    const counterEl      = lightbox.querySelector('.gems-lightbox__counter');
    const thumbsEl       = lightbox.querySelector('.gems-lightbox__thumbs');
    const prevBtn        = lightbox.querySelector('.gems-lightbox__prev');
    const nextBtn        = lightbox.querySelector('.gems-lightbox__next');
    const closeBtn       = lightbox.querySelector('.gems-lightbox__close');
    const thumbBtns      = lightbox.querySelectorAll('.gems-lightbox__thumb');

    let current = 0;
    let isOpen  = false;

    const total = images.length;

    const goTo = (index) => {
        current = ((index % total) + total) % total;
        const { src, alt } = images[current];

        imgEl.classList.add('is-loading');
        const tmp = new Image();
        tmp.onload = () => {
            imgEl.src = src;
            imgEl.alt = alt;
            imgEl.classList.remove('is-loading');
        };
        tmp.src = src;

        counterEl.textContent = `${current + 1} / ${total}`;

        // Sync active thumbnail
        thumbBtns.forEach((btn, i) => btn.classList.toggle('is-active', i === current));

        // Scroll active thumb into view
        const activeThumb = thumbBtns[current];
        if (activeThumb && thumbsEl) {
            activeThumb.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        }
    };

    const open = (index) => {
        isOpen = true;
        lightbox.classList.add('is-open');
        lightbox.setAttribute('aria-hidden', 'false');
        backdrop.classList.add('is-open');
        document.body.style.overflow = 'hidden';
        goTo(index);
        // Delay focus so transition doesn't conflict
        requestAnimationFrame(() => closeBtn.focus());
    };

    const close = () => {
        isOpen = false;
        lightbox.classList.remove('is-open');
        lightbox.setAttribute('aria-hidden', 'true');
        backdrop.classList.remove('is-open');
        document.body.style.overflow = '';
    };

    // Open from gallery grid
    gallery.querySelectorAll('[data-lightbox="gems"]').forEach((item) => {
        item.addEventListener('click', () => open(parseInt(item.dataset.index, 10) || 0));
    });

    prevBtn.addEventListener('click', () => goTo(current - 1));
    nextBtn.addEventListener('click', () => goTo(current + 1));
    closeBtn.addEventListener('click', close);
    backdrop.addEventListener('click', close);

    // Thumbnail strip
    thumbBtns.forEach((btn, i) => btn.addEventListener('click', () => goTo(i)));

    // Keyboard
    document.addEventListener('keydown', (e) => {
        if (!isOpen) return;
        if (e.key === 'ArrowLeft')  { e.preventDefault(); goTo(current - 1); }
        if (e.key === 'ArrowRight') { e.preventDefault(); goTo(current + 1); }
        if (e.key === 'Escape')     close();
    });

    // Touch swipe
    let touchStartX = 0;
    lightbox.addEventListener('touchstart', (e) => {
        touchStartX = e.touches[0].clientX;
    }, { passive: true });
    lightbox.addEventListener('touchend', (e) => {
        const delta = touchStartX - e.changedTouches[0].clientX;
        if (Math.abs(delta) > 48) {
            delta > 0 ? goTo(current + 1) : goTo(current - 1);
        }
    }, { passive: true });
};

// ============================================================
// Footer Gallery — moving carousel + lightbox
// Reused by the Tailor-Made Tours "welcome" gallery via initMarqueeGallery.
// ============================================================
const initMarqueeGallery = (key, imagesGlobalKey) => {
    const carousel = document.querySelector(`.footer-gallery__carousel[data-gallery="${key}"]`);
    const lightbox = document.getElementById(`${key}-lightbox`);
    const backdrop = document.getElementById(`${key}-lightbox-backdrop`);
    if (!carousel || !lightbox || !backdrop) return;

    const images = window[imagesGlobalKey] || [];
    if (!images.length) return;

    // ── Marquee-style Swiper carousel ──────────────────────
    if (window.Swiper) {
        new window.Swiper(carousel, {
            slidesPerView: 'auto',
            spaceBetween: 0,
            loop: true,
            loopAdditionalSlides: 4,
            speed: 6000,
            allowTouchMove: true,
            grabCursor: true,
            autoplay: {
                delay: 0,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            freeMode: {
                enabled: true,
                momentum: false,
            },
        });
    }

    // ── Lightbox ───────────────────────────────────────────
    const imgEl     = lightbox.querySelector('.fg-lightbox__img');
    const counterEl = lightbox.querySelector('.fg-lightbox__counter');
    const thumbsEl  = lightbox.querySelector('.fg-lightbox__thumbs');
    const prevBtn   = lightbox.querySelector('.fg-lightbox__prev');
    const nextBtn   = lightbox.querySelector('.fg-lightbox__next');
    const closeBtn  = lightbox.querySelector('.fg-lightbox__close');
    const thumbBtns = lightbox.querySelectorAll('.fg-lightbox__thumb');

    let current = 0;
    let isOpen  = false;
    const total = images.length;

    const goTo = (index) => {
        current = ((index % total) + total) % total;
        const { src, alt } = images[current];

        imgEl.classList.add('is-loading');
        const tmp = new Image();
        tmp.onload = () => {
            imgEl.src = src;
            imgEl.alt = alt || '';
            imgEl.classList.remove('is-loading');
        };
        tmp.src = src;

        counterEl.textContent = `${current + 1} / ${total}`;

        thumbBtns.forEach((btn, i) => btn.classList.toggle('is-active', i === current));
        const activeThumb = thumbBtns[current];
        if (activeThumb && thumbsEl) {
            activeThumb.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        }
    };

    const open = (index) => {
        isOpen = true;
        lightbox.classList.add('is-open');
        lightbox.setAttribute('aria-hidden', 'false');
        backdrop.classList.add('is-open');
        document.body.style.overflow = 'hidden';
        goTo(index);
        requestAnimationFrame(() => closeBtn.focus());
    };

    const close = () => {
        isOpen = false;
        lightbox.classList.remove('is-open');
        lightbox.setAttribute('aria-hidden', 'true');
        backdrop.classList.remove('is-open');
        document.body.style.overflow = '';
    };

    // Open from carousel slide
    carousel.querySelectorAll(`[data-lightbox="${key}"]`).forEach((item) => {
        item.addEventListener('click', (e) => {
            e.preventDefault();
            open(parseInt(item.dataset.index, 10) || 0);
        });
    });

    prevBtn.addEventListener('click', () => goTo(current - 1));
    nextBtn.addEventListener('click', () => goTo(current + 1));
    closeBtn.addEventListener('click', close);
    backdrop.addEventListener('click', close);

    thumbBtns.forEach((btn, i) => btn.addEventListener('click', () => goTo(i)));

    document.addEventListener('keydown', (e) => {
        if (!isOpen) return;
        if (e.key === 'ArrowLeft')  { e.preventDefault(); goTo(current - 1); }
        if (e.key === 'ArrowRight') { e.preventDefault(); goTo(current + 1); }
        if (e.key === 'Escape')     close();
    });

    let touchStartX = 0;
    lightbox.addEventListener('touchstart', (e) => {
        touchStartX = e.touches[0].clientX;
    }, { passive: true });
    lightbox.addEventListener('touchend', (e) => {
        const delta = touchStartX - e.changedTouches[0].clientX;
        if (Math.abs(delta) > 48) {
            delta > 0 ? goTo(current + 1) : goTo(current - 1);
        }
    }, { passive: true });
};

const initFooterGallery  = () => initMarqueeGallery('footer',  'footerGalleryImages');
const initWelcomeGallery = () => initMarqueeGallery('welcome', 'welcomeGalleryImages');

// ============================================================
// Grid Lightbox — for static photo grids (no swiper carousel).
// Used by About page Fleet + About Us Gallery sections.
// ============================================================
const initGridLightbox = (key, imagesGlobalKey) => {
    const grid     = document.querySelector(`[data-gallery="${key}"]`);
    const lightbox = document.getElementById(`${key}-lightbox`);
    const backdrop = document.getElementById(`${key}-lightbox-backdrop`);
    if (!grid || !lightbox || !backdrop) return;

    const images = window[imagesGlobalKey] || [];
    if (!images.length) return;

    const imgEl     = lightbox.querySelector('.fg-lightbox__img');
    const counterEl = lightbox.querySelector('.fg-lightbox__counter');
    const thumbsEl  = lightbox.querySelector('.fg-lightbox__thumbs');
    const prevBtn   = lightbox.querySelector('.fg-lightbox__prev');
    const nextBtn   = lightbox.querySelector('.fg-lightbox__next');
    const closeBtn  = lightbox.querySelector('.fg-lightbox__close');
    const thumbBtns = lightbox.querySelectorAll('.fg-lightbox__thumb');

    let current = 0;
    let isOpen  = false;
    const total = images.length;

    const goTo = (index) => {
        current = ((index % total) + total) % total;
        const { src, alt } = images[current];

        imgEl.classList.add('is-loading');
        const tmp = new Image();
        tmp.onload = () => {
            imgEl.src = src;
            imgEl.alt = alt || '';
            imgEl.classList.remove('is-loading');
        };
        tmp.src = src;

        counterEl.textContent = `${current + 1} / ${total}`;

        thumbBtns.forEach((btn, i) => btn.classList.toggle('is-active', i === current));
        const activeThumb = thumbBtns[current];
        if (activeThumb && thumbsEl) {
            activeThumb.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        }
    };

    const open = (index) => {
        isOpen = true;
        lightbox.classList.add('is-open');
        lightbox.setAttribute('aria-hidden', 'false');
        backdrop.classList.add('is-open');
        document.body.style.overflow = 'hidden';
        goTo(index);
        requestAnimationFrame(() => closeBtn.focus());
    };

    const close = () => {
        isOpen = false;
        lightbox.classList.remove('is-open');
        lightbox.setAttribute('aria-hidden', 'true');
        backdrop.classList.remove('is-open');
        document.body.style.overflow = '';
    };

    grid.querySelectorAll(`[data-lightbox="${key}"]`).forEach((item) => {
        item.addEventListener('click', (e) => {
            e.preventDefault();
            open(parseInt(item.dataset.index, 10) || 0);
        });
    });

    prevBtn.addEventListener('click', () => goTo(current - 1));
    nextBtn.addEventListener('click', () => goTo(current + 1));
    closeBtn.addEventListener('click', close);
    backdrop.addEventListener('click', close);
    thumbBtns.forEach((btn, i) => btn.addEventListener('click', () => goTo(i)));

    document.addEventListener('keydown', (e) => {
        if (!isOpen) return;
        if (e.key === 'ArrowLeft')  { e.preventDefault(); goTo(current - 1); }
        if (e.key === 'ArrowRight') { e.preventDefault(); goTo(current + 1); }
        if (e.key === 'Escape')     close();
    });

    let touchStartX = 0;
    lightbox.addEventListener('touchstart', (e) => {
        touchStartX = e.touches[0].clientX;
    }, { passive: true });
    lightbox.addEventListener('touchend', (e) => {
        const delta = touchStartX - e.changedTouches[0].clientX;
        if (Math.abs(delta) > 48) {
            delta > 0 ? goTo(current + 1) : goTo(current - 1);
        }
    }, { passive: true });
};

const initFleetGallery   = () => initGridLightbox('fleet',          'fleetGalleryImages');
const initAboutGallery   = () => initGridLightbox('about-gallery',  'aboutGalleryImages');

// ============================================================
// Timeline — click-and-drag horizontal scroll (scrollbar is hidden in CSS).
// Suppresses the click that would otherwise open the lightbox when the user
// was actually dragging instead of clicking a card.
// ============================================================
const initTimelineDragScroll = () => {
    const el = document.querySelector('.about-timeline');
    if (!el) return;

    let isDown    = false;
    let startX    = 0;
    let startLeft = 0;
    let moved     = 0;
    let lastX     = 0;
    let lastT     = 0;
    let velocity  = 0;   // px per frame (~16ms), positive = pointer moving right
    let rafId     = 0;

    const cancelMomentum = () => {
        if (rafId) { cancelAnimationFrame(rafId); rafId = 0; }
    };

    // Inertia tween after the user releases — decay velocity each frame
    // and stop once it falls below a threshold or hits a scroll boundary.
    const runMomentum = () => {
        const decay = 0.94;
        const step = () => {
            velocity *= decay;
            const max = el.scrollWidth - el.clientWidth;
            el.scrollLeft = Math.max(0, Math.min(max, el.scrollLeft - velocity));
            const atEdge = el.scrollLeft <= 0 || el.scrollLeft >= max;
            if (Math.abs(velocity) > 0.4 && !atEdge) {
                rafId = requestAnimationFrame(step);
            } else {
                rafId = 0;
                el.classList.remove('is-dragging');
            }
        };
        rafId = requestAnimationFrame(step);
    };

    const onDown = (e) => {
        // Ignore right/middle clicks
        if (e.button !== undefined && e.button !== 0) return;
        cancelMomentum();
        isDown    = true;
        moved     = 0;
        startX    = e.pageX;
        lastX     = e.pageX;
        lastT     = performance.now();
        velocity  = 0;
        startLeft = el.scrollLeft;
        el.classList.add('is-dragging');
    };

    const onMove = (e) => {
        if (!isDown) return;
        const now = performance.now();
        const dx  = e.pageX - startX;
        moved = Math.max(moved, Math.abs(dx));
        el.scrollLeft = startLeft - dx;

        // Track velocity in px/frame so momentum reads naturally
        const dt = (now - lastT) || 16;
        velocity = ((e.pageX - lastX) / dt) * 16;
        lastX = e.pageX;
        lastT = now;
    };

    const onUp = () => {
        if (!isDown) return;
        isDown = false;
        if (Math.abs(velocity) > 1) {
            runMomentum();
        } else {
            el.classList.remove('is-dragging');
        }
    };

    el.addEventListener('mousedown', onDown);
    window.addEventListener('mousemove', onMove);
    window.addEventListener('mouseup',   onUp);

    // Translate vertical wheel into horizontal scroll for a smoother trackpad/wheel feel.
    el.addEventListener('wheel', (e) => {
        if (Math.abs(e.deltaY) > Math.abs(e.deltaX)) {
            el.scrollLeft += e.deltaY;
            e.preventDefault();
        }
    }, { passive: false });

    // If the cursor traveled more than a few px, treat the gesture as a drag
    // and suppress the click so card lightboxes don't fire mid-drag.
    el.addEventListener('click', (e) => {
        if (moved > 6) {
            e.stopPropagation();
            e.preventDefault();
        }
    }, true);
};

// ============================================================
// Timeline lightbox — each card has its own image set (FileBird folder).
// Thumbs are rebuilt on every open so each card shows only its own photos.
// ============================================================
const initTimelineLightbox = () => {
    const grid     = document.querySelector('[data-gallery="about-timeline"]');
    const lightbox = document.getElementById('about-timeline-lightbox');
    const backdrop = document.getElementById('about-timeline-lightbox-backdrop');
    const map      = window.aboutTimelineImagesMap || {};
    if (!grid || !lightbox || !backdrop) return;

    const imgEl     = lightbox.querySelector('.fg-lightbox__img');
    const counterEl = lightbox.querySelector('.fg-lightbox__counter');
    const thumbsEl  = lightbox.querySelector('.fg-lightbox__thumbs');
    const prevBtn   = lightbox.querySelector('.fg-lightbox__prev');
    const nextBtn   = lightbox.querySelector('.fg-lightbox__next');
    const closeBtn  = lightbox.querySelector('.fg-lightbox__close');

    let images  = [];
    let current = 0;
    let isOpen  = false;
    let trigger = null;

    const goTo = (index) => {
        if (!images.length) return;
        const total = images.length;
        current = ((index % total) + total) % total;
        const { src, alt } = images[current];

        imgEl.classList.add('is-loading');
        const tmp = new Image();
        tmp.onload = () => {
            imgEl.src = src;
            imgEl.alt = alt || '';
            imgEl.classList.remove('is-loading');
        };
        tmp.src = src;

        counterEl.textContent = `${current + 1} / ${total}`;

        thumbsEl.querySelectorAll('.fg-lightbox__thumb').forEach((btn, i) => {
            btn.classList.toggle('is-active', i === current);
        });
        const activeThumb = thumbsEl.children[current];
        if (activeThumb) {
            activeThumb.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        }
    };

    const buildThumbs = () => {
        thumbsEl.innerHTML = '';
        images.forEach((img, i) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'fg-lightbox__thumb';
            btn.setAttribute('aria-label', `View image ${i + 1} of ${images.length}`);
            const t = document.createElement('img');
            t.src = img.thumb || img.src;
            t.alt = '';
            t.loading = 'lazy';
            btn.appendChild(t);
            btn.addEventListener('click', () => goTo(i));
            thumbsEl.appendChild(btn);
        });
        // Hide nav + thumbs strip when there's only one image
        const single = images.length <= 1;
        prevBtn.style.display = single ? 'none' : '';
        nextBtn.style.display = single ? 'none' : '';
        thumbsEl.parentElement.style.display = single ? 'none' : '';
    };

    const open = (cardIndex, sourceEl) => {
        const set = map[cardIndex] || map[String(cardIndex)] || [];
        if (!set.length) return;
        images  = set;
        trigger = sourceEl || null;
        buildThumbs();
        isOpen = true;
        lightbox.classList.add('is-open');
        lightbox.setAttribute('aria-hidden', 'false');
        backdrop.classList.add('is-open');
        document.body.style.overflow = 'hidden';
        goTo(0);
        requestAnimationFrame(() => closeBtn.focus());
    };

    const close = () => {
        // Move focus out before applying aria-hidden so assistive tech
        // doesn't see a focused element inside an aria-hidden subtree.
        if (lightbox.contains(document.activeElement)) {
            document.activeElement.blur();
        }
        isOpen = false;
        lightbox.classList.remove('is-open');
        lightbox.setAttribute('aria-hidden', 'true');
        backdrop.classList.remove('is-open');
        document.body.style.overflow = '';
        if (trigger && typeof trigger.focus === 'function') trigger.focus();
        trigger = null;
    };

    grid.querySelectorAll('[data-lightbox="about-timeline"]').forEach((item) => {
        item.addEventListener('click', (e) => {
            e.preventDefault();
            open(parseInt(item.dataset.index, 10) || 0, item);
        });
    });

    prevBtn.addEventListener('click', () => goTo(current - 1));
    nextBtn.addEventListener('click', () => goTo(current + 1));
    closeBtn.addEventListener('click', close);
    backdrop.addEventListener('click', close);

    document.addEventListener('keydown', (e) => {
        if (!isOpen) return;
        if (e.key === 'ArrowLeft')  { e.preventDefault(); goTo(current - 1); }
        if (e.key === 'ArrowRight') { e.preventDefault(); goTo(current + 1); }
        if (e.key === 'Escape')     close();
    });

    let touchStartX = 0;
    lightbox.addEventListener('touchstart', (e) => {
        touchStartX = e.touches[0].clientX;
    }, { passive: true });
    lightbox.addEventListener('touchend', (e) => {
        const delta = touchStartX - e.changedTouches[0].clientX;
        if (Math.abs(delta) > 48) {
            delta > 0 ? goTo(current + 1) : goTo(current - 1);
        }
    }, { passive: true });
};

// ============================================================
// Tailor-Made Tours — contact form → Google Apps Script Web App
// Submits as application/x-www-form-urlencoded so the Apps Script can
// read the fields via e.parameter (no CORS preflight required).
// ============================================================
const initTmtForm = () => {
    const form = document.querySelector('form[data-tmt-form]');
    if (!form) return;

    const endpoint = form.dataset.endpoint;
    if (!endpoint) return;

    const submitBtn = form.querySelector('.tmt-form__submit');
    const statusEl  = form.querySelector('.tmt-form__status');
    const phoneEl   = form.querySelector('input[name="phone"]');
    const emailEl   = form.querySelector('input[name="email"]');
    const whenEl    = form.querySelector('input[name="when"]');

    const setStatus = (text, kind) => {
        if (!statusEl) return;
        statusEl.textContent = text;
        statusEl.classList.remove('is-success', 'is-error');
        if (kind) statusEl.classList.add(`is-${kind}`);
    };

    // ── Per-field error helpers ──────────────────────────────
    const fieldOf = (input) => input?.closest('.tmt-form__field');
    const errorOf = (input) => {
        const id = input?.getAttribute('aria-describedby');
        return id ? form.querySelector(`#${id}`) : null;
    };

    const setFieldError = (input, message) => {
        const wrap = fieldOf(input);
        const err  = errorOf(input);
        if (!wrap || !err) return;
        if (message) {
            err.textContent = message;
            wrap.classList.add('has-error');
            input.setAttribute('aria-invalid', 'true');
        } else {
            err.textContent = '';
            wrap.classList.remove('has-error');
            input.removeAttribute('aria-invalid');
        }
    };

    const clearAllFieldErrors = () => {
        form.querySelectorAll('.tmt-form__field.has-error').forEach((wrap) => {
            wrap.classList.remove('has-error');
            const err = wrap.querySelector('.tmt-form__error');
            if (err) err.textContent = '';
            const input = wrap.querySelector('input,textarea');
            input?.removeAttribute('aria-invalid');
        });
    };

    // ── Phone: strip non-digits as user types / pastes ───────
    if (phoneEl) {
        const sanitize = () => {
            const cleaned = phoneEl.value.replace(/\D+/g, '');
            if (phoneEl.value !== cleaned) phoneEl.value = cleaned;
        };
        phoneEl.addEventListener('input', sanitize);
        phoneEl.addEventListener('paste', () => requestAnimationFrame(sanitize));
        // Block any non-digit/non-control key
        phoneEl.addEventListener('keydown', (e) => {
            if (e.ctrlKey || e.metaKey || e.altKey) return;
            if (e.key.length !== 1) return; // allow Tab, Backspace, arrows, etc.
            if (!/[0-9]/.test(e.key)) e.preventDefault();
        });
    }

    // ── Clear a field's error as the user edits it ───────────
    form.querySelectorAll('input,textarea').forEach((el) => {
        el.addEventListener('input', () => {
            if (fieldOf(el)?.classList.contains('has-error')) setFieldError(el, '');
        });
    });

    // ── Validation ───────────────────────────────────────────
    const isValidEmail = (v) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);

    const validate = () => {
        let firstInvalid = null;
        const fail = (el, msg) => {
            setFieldError(el, msg);
            if (!firstInvalid) firstInvalid = el;
        };

        // Email — required, must look like an address
        if (emailEl) {
            const v = emailEl.value.trim();
            if (!v) fail(emailEl, 'Please enter your email address.');
            else if (!isValidEmail(v)) fail(emailEl, 'Please enter a valid email address.');
        }

        // Phone — optional, but if present must be all digits
        if (phoneEl) {
            const v = phoneEl.value.trim();
            if (v && !/^[0-9]{6,20}$/.test(v)) {
                fail(phoneEl, 'Phone must be digits only (6–20 numbers).');
            }
        }

        // When — optional, but if set must be today or later
        if (whenEl && whenEl.value) {
            const today = new Date(); today.setHours(0, 0, 0, 0);
            const picked = new Date(whenEl.value + 'T00:00:00');
            if (isNaN(picked.getTime()) || picked < today) {
                fail(whenEl, 'Please select today or a future date.');
            }
        }

        return firstInvalid;
    };

    const encode = (data) => Object.keys(data)
        .map((k) => encodeURIComponent(k) + '=' + encodeURIComponent(data[k]))
        .join('&');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        // Honeypot — silently succeed for bots
        if (form.elements.website && form.elements.website.value) {
            setStatus('Thanks! We will be in touch shortly.', 'success');
            form.reset();
            return;
        }

        clearAllFieldErrors();
        setStatus('', '');

        const firstInvalid = validate();
        if (firstInvalid) {
            firstInvalid.focus({ preventScroll: false });
            return;
        }

        // Collect every named field into a flat object
        const payload = {};
        new FormData(form).forEach((value, key) => {
            payload[key] = typeof value === 'string' ? value : '';
        });
        payload.submitted_at = new Date().toISOString();

        if (submitBtn) {
            submitBtn.disabled    = true;
            submitBtn.dataset.label = submitBtn.textContent;
            submitBtn.textContent = 'Sending…';
        }

        try {
            await fetch(endpoint, {
                method:  'POST',
                mode:    'no-cors', // Apps Script returns opaque; trust no-throw as success
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body:    encode(payload),
            });

            setStatus('Thanks! Your enquiry has been sent. We will be in touch shortly.', 'success');
            form.reset();
            if (typeof showToast === 'function') showToast('Enquiry submitted!', 'success');
        } catch (err) {
            setStatus('Sorry, something went wrong. Please try again or email us directly.', 'error');
        } finally {
            if (submitBtn) {
                submitBtn.disabled    = false;
                submitBtn.textContent = submitBtn.dataset.label || 'Submit';
            }
        }
    });
};

// ============================================================
// Tour Photo Gallery Lightbox
// ============================================================
const initTourGalleryLightbox = () => {
    const lb       = document.getElementById('gallery-lb');
    const mainImg  = document.getElementById('gallery-lb-img');
    const thumbsEl = document.getElementById('gallery-lb-thumbs');
    const counter  = document.getElementById('gallery-lb-counter');
    const prevBtn  = document.getElementById('gallery-lb-prev');
    const nextBtn  = document.getElementById('gallery-lb-next');
    const closeBtn = document.getElementById('gallery-lb-close');
    if (!lb || !mainImg) return;

    const containers = document.querySelectorAll('.tour-gallery[data-gallery], .tpv-gallery[data-gallery]');
    if (!containers.length) return;

    let images  = [];
    let current = 0;

    const goTo = (index) => {
        current = (index + images.length) % images.length;
        mainImg.classList.add('is-fading');
        setTimeout(() => {
            mainImg.src = images[current].src;
            mainImg.alt = images[current].alt || '';
            mainImg.classList.remove('is-fading');
        }, 180);
        counter.textContent = `${current + 1} / ${images.length}`;
        // Sync active thumbnail
        thumbsEl.querySelectorAll('.gallery-lb__thumb-btn').forEach((btn, i) => {
            btn.classList.toggle('gallery-lb__thumb-btn--active', i === current);
        });
        thumbsEl.children[current]?.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
    };

    const open = (imgs, startIndex) => {
        images = imgs;
        // Rebuild thumbnail strip
        thumbsEl.innerHTML = '';
        images.forEach((img, i) => {
            const btn = document.createElement('button');
            btn.className = 'gallery-lb__thumb-btn';
            btn.setAttribute('aria-label', `View photo ${i + 1}`);
            const im = document.createElement('img');
            im.src     = img.thumb;
            im.alt     = img.alt || '';
            im.loading = 'lazy';
            btn.appendChild(im);
            btn.addEventListener('click', () => goTo(i));
            thumbsEl.appendChild(btn);
        });
        goTo(startIndex);
        lb.removeAttribute('hidden');
        document.body.style.overflow = 'hidden';
        closeBtn?.focus();
    };

    const close = () => {
        lb.setAttribute('hidden', '');
        document.body.style.overflow = '';
        mainImg.src = '';
        thumbsEl.innerHTML = '';
    };

    prevBtn?.addEventListener('click', () => goTo(current - 1));
    nextBtn?.addEventListener('click', () => goTo(current + 1));
    closeBtn?.addEventListener('click', close);

    // Click outside the stage/thumbs to close (dark area)
    lb.addEventListener('click', (e) => {
        if (e.target === lb || e.target.classList.contains('gallery-lb__stage')) close();
    });

    // Keyboard
    document.addEventListener('keydown', (e) => {
        if (lb.hasAttribute('hidden')) return;
        if (e.key === 'ArrowLeft')  { e.preventDefault(); goTo(current - 1); }
        if (e.key === 'ArrowRight') { e.preventDefault(); goTo(current + 1); }
        if (e.key === 'Escape')     close();
    });

    // Touch swipe
    let touchStartX = 0;
    lb.addEventListener('touchstart', (e) => { touchStartX = e.touches[0].clientX; }, { passive: true });
    lb.addEventListener('touchend',   (e) => {
        const delta = touchStartX - e.changedTouches[0].clientX;
        if (Math.abs(delta) > 48) { delta > 0 ? goTo(current + 1) : goTo(current - 1); }
    }, { passive: true });

    // Wire up triggers inside .tour-gallery[data-gallery] containers
    containers.forEach((container) => {
        let imgs;
        try { imgs = JSON.parse(container.dataset.gallery); } catch (err) { return; }
        container.querySelectorAll('.tour-gallery__trigger').forEach((btn) => {
            btn.addEventListener('click', () => open(imgs, parseInt(btn.dataset.index, 10) || 0));
        });
    });

    // Wire up hero "View all photos" button (references gallery by data-gallery-global id)
    document.querySelectorAll('[data-gallery-global]').forEach((btn) => {
        const target = document.getElementById(btn.dataset.galleryGlobal);
        if (!target) return;
        let imgs;
        try { imgs = JSON.parse(target.dataset.gallery); } catch (err) { return; }
        btn.addEventListener('click', () => open(imgs, parseInt(btn.dataset.index, 10) || 0));
    });
};


// ============================================================
// Tour Tabs (single-tour.php)
// ============================================================
const initTourTabs = () => {
    const tabBtns   = document.querySelectorAll('.tour-tabs__btn');
    const tabPanels = document.querySelectorAll('.tour-tabs__panel');
    if (!tabBtns.length) return;

    tabBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.tab;

            tabBtns.forEach((b) => {
                b.classList.remove('active');
                b.setAttribute('aria-selected', 'false');
            });
            tabPanels.forEach((p) => {
                p.classList.remove('active');
                p.hidden = true;
            });

            btn.classList.add('active');
            btn.setAttribute('aria-selected', 'true');

            const panel = document.getElementById('tab-' + target);
            if (panel) {
                panel.classList.add('active');
                panel.hidden = false;
            }
        });
    });
};

// ============================================================
// Tour Category Filter (page-private-tours.php)
// ============================================================
const initTourFilter = () => {
    const filterBtns    = document.querySelectorAll('.tours-filter-tabs__btn');
    const dropdownItems = document.querySelectorAll('.tours-filter-dropdown__item');
    const dropdownLabel = document.querySelector('.tours-filter-dropdown__label');
    const tourItems     = document.querySelectorAll('.tour-filter-item');
    if (!filterBtns.length && !dropdownItems.length) return;

    const applyFilter = (filter, label) => {
        filterBtns.forEach((b) => {
            const isActive = b.dataset.filter === filter;
            b.classList.toggle('active', isActive);
            b.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });

        dropdownItems.forEach((d) => {
            d.classList.toggle('active', d.dataset.filter === filter);
        });

        if (dropdownLabel && label) dropdownLabel.textContent = label;

        tourItems.forEach((item) => {
            const slugs = (item.dataset.category || '').split(/\s+/).filter(Boolean);
            if (filter === 'all' || slugs.includes(filter)) {
                item.style.display = '';
                item.setAttribute('aria-hidden', 'false');
            } else {
                item.style.display = 'none';
                item.setAttribute('aria-hidden', 'true');
            }
        });
    };

    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            applyFilter(btn.dataset.filter, btn.textContent.trim());
        });
    });

    dropdownItems.forEach((item) => {
        item.addEventListener('click', () => {
            applyFilter(item.dataset.filter, item.textContent.trim());
        });
    });
};

// ============================================================
// BREADCRUMB — HOME-DIRECT VARIANT
//
// The breadcrumb is rendered server-side by template-parts/breadcrumb.php
// as the full hierarchy (Home | Category | Destination).  When the user
// arrived directly from the Homepage we collapse Level 3 to two segments
// (Home | Destination) via a JS DOM rewrite.
//
// Two sessionStorage keys (cleared automatically when the tab closes):
//   bti_prev_path  — path of the page visited *before* the current one.
//                    Written on every genuine navigation; NOT updated on reload
//                    so it is stable across page refreshes.
//   bti_bc_var     — { [path]: 'short' | 'full' } — the variant that was
//                    chosen for each destination path on the last fresh navigation.
//                    Lets a reload reproduce the same breadcrumb without
//                    re-evaluating prev_path (which has already moved on).
// ============================================================

const PREV_PATH_KEY = 'bti_prev_path';
const BC_VAR_KEY    = 'bti_bc_var';

// Paths that count as "the homepage" for the Home→Destination shortcut.
const HOME_PATHS = new Set(['/', '']);

/** Returns true when the current navigation entry is a reload. */
const _isReload = () => {
    try { return performance.getEntriesByType('navigation')[0]?.type === 'reload'; }
    catch { return false; }
};

/** Reads the persisted variant map ({ path → 'short'|'full' }). */
const _getVarStore = () => {
    try { return JSON.parse(sessionStorage.getItem(BC_VAR_KEY) || '{}'); }
    catch { return {}; }
};

/**
 * initPrevPath — call once per page load.
 *
 * Reads the path stored from the *previous* navigation, then overwrites it
 * with the current path so the *next* page can read it.
 * On reload: skips the write so the stored value stays the page before this
 * one (not this page itself), keeping the variant logic stable on refresh.
 *
 * @returns {string|null} The previous page's path, or null on a brand-new session.
 */
const initPrevPath = () => {
    const current = window.location.pathname + window.location.search;
    let prev = null;
    try { prev = sessionStorage.getItem(PREV_PATH_KEY); } catch {}
    if (!_isReload()) {
        try { sessionStorage.setItem(PREV_PATH_KEY, current); } catch {}
    }
    return prev;
};

/**
 * initBreadcrumbVariant — call once per page load, after initPrevPath().
 *
 * Only acts on Level 3 pages (data-bc-level="3").
 * Decides whether to render the short variant (Home | Destination) by:
 *   1. On reload: looking up the cached decision from the last fresh visit.
 *   2. On fresh navigation: checking whether prevPath is the homepage.
 * Mutates the DOM only when the short variant is chosen; PHP's full hierarchy
 * is the default and requires no changes.
 *
 * @param {string|null} prevPath  Value returned by initPrevPath().
 */
const initBreadcrumbVariant = (prevPath) => {
    const bar = document.querySelector('.bti-breadcrumb-bar[data-bc-level="3"]');
    if (!bar) return;

    const nav = bar.querySelector('.bti-breadcrumb');
    if (!nav) return;

    const currentPath = window.location.pathname + window.location.search;
    const reload      = _isReload();
    const store       = _getVarStore();

    let variant;

    if (reload && store[currentPath] !== undefined) {
        // Reload: restore the variant decided during the last genuine navigation.
        variant = store[currentPath];
    } else if (!reload) {
        // Fresh navigation: came directly from Home → short; anything else → full.
        variant = (prevPath !== null && HOME_PATHS.has(prevPath)) ? 'short' : 'full';
        store[currentPath] = variant;
        try { sessionStorage.setItem(BC_VAR_KEY, JSON.stringify(store)); } catch {}
    } else {
        // Reload with no cached variant (deep link, new session) → full hierarchy.
        variant = 'full';
    }

    if (variant !== 'short') return; // PHP's full trail is already correct.

    // ── Rewrite nav: Home | [Current] ────────────────────────
    // Extract the existing Home link and current-page span from the
    // PHP-rendered full trail, then rebuild with only those two nodes.
    const homeLink    = nav.querySelector('a');
    const currentSpan = nav.querySelector('[aria-current="page"]');
    if (!homeLink || !currentSpan) return;

    const homeHref  = homeLink.getAttribute('href');
    const homeText  = homeLink.textContent;
    const tourText  = currentSpan.textContent;

    nav.innerHTML = '';

    const a = document.createElement('a');
    a.href        = homeHref;
    a.textContent = homeText;
    nav.appendChild(a);

    const sep = document.createElement('span');
    sep.className = 'bti-breadcrumb__sep';
    sep.setAttribute('aria-hidden', 'true');
    sep.textContent = '|';
    nav.appendChild(sep);

    const span = document.createElement('span');
    span.setAttribute('aria-current', 'page');
    span.textContent = tourText;
    nav.appendChild(span);
};

/**
 * initCookieConsent
 * - Shows the bottom-right cookie banner unless consent is stored.
 * - "Accept All" persists consent in localStorage; banner stays hidden across visits.
 * - X (close) dismisses for the current session only — banner returns next visit.
 * - Footer "Cookies" button (.js-cookie-open) re-opens the banner anytime.
 */
const initCookieConsent = () => {
    const banner = document.getElementById('cookie-banner');
    if (!banner) return;

    const STORAGE_KEY = 'bti_cookie_consent';
    const acceptBtn  = banner.querySelector('.js-cookie-accept');
    const closeBtn   = banner.querySelector('.js-cookie-close');
    const reopenBtns = document.querySelectorAll('.js-cookie-open');

    const show = () => { banner.hidden = false; };
    const hide = () => { banner.hidden = true; };

    let stored = null;
    try { stored = localStorage.getItem(STORAGE_KEY); } catch (_) { /* storage blocked */ }

    if (stored !== 'accepted') show();

    acceptBtn?.addEventListener('click', () => {
        try { localStorage.setItem(STORAGE_KEY, 'accepted'); } catch (_) {}
        hide();
    });

    closeBtn?.addEventListener('click', hide);

    reopenBtns.forEach((btn) => btn.addEventListener('click', show));
};

// Init
ready(() => {
    const prevPath = initPrevPath();   // must run first — reads then writes prev_path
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
    initGemsGallery();
    initFooterGallery();
    initWelcomeGallery();
    initFleetGallery();
    initAboutGallery();
    initTimelineLightbox();
    initTimelineDragScroll();
    initTmtForm();
    initReviewStrips();
    initTourTabs();
    initTourFilter();
    initTourGalleryLightbox();
    initBreadcrumbVariant(prevPath);   // depends on initPrevPath result
    initCookieConsent();
});
