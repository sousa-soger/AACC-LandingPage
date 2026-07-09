/*
|--------------------------------------------------------------------------
| Landing page behaviour & motion
|--------------------------------------------------------------------------
| Structure:
|   1. Navbar        — solid-on-scroll, reading-progress bar, scrollspy
|   2. Mobile menu   — open/close (the animation itself is CSS, app.css)
|   3. Failed-submit — jump back to the form and replay the shake
|   4. GSAP motion   — hero entrance, scroll reveals, parallax, magnetic
|                      buttons. ALL of it sits inside gsap.matchMedia()
|                      keyed to prefers-reduced-motion, so visitors who
|                      opt out of motion get an instantly-visible page.
|   5. Commerce bits — service-card → pre-selected form dropdown,
|                      submit-button loading state, WhatsApp FAB
|
| GSAP + ScrollTrigger are 100% free for commercial use (since GSAP 3.13).
*/

import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

/* ────────────────────────────────────────────────────────────────────
   1. Navbar: solid background once scrolled, progress bar, scrollspy
   ──────────────────────────────────────────────────────────────────── */

const nav = document.getElementById('site-nav');
const progressBar = document.getElementById('scroll-progress');
const scrollCue = document.getElementById('scroll-cue');
let menuIsOpen = false;

function updateNav() {
    // Solid when the page is scrolled, or while the mobile menu is open
    // (a transparent bar behind an open menu would be unreadable).
    nav.classList.toggle('is-solid', window.scrollY > 24 || menuIsOpen);

    // Reading progress along the navbar's bottom edge.
    const max = document.documentElement.scrollHeight - window.innerHeight;
    progressBar.style.transform = `scaleX(${max > 0 ? window.scrollY / max : 0})`;

    // Fade the hero's scroll cue out after the first bit of scrolling.
    if (scrollCue) {
        scrollCue.style.opacity = window.scrollY > 60 ? '0' : '';
    }
}

// The work above is just two class toggles and a transform write, so it's
// cheap enough to run directly on every scroll event ({ passive } keeps
// the browser's scrolling thread unblocked).
window.addEventListener('scroll', updateNav, { passive: true });
updateNav();

// Scrollspy: highlight the nav link of the section currently on screen.
// The rootMargin shrinks the viewport to a horizontal band around its
// middle, so exactly one section "wins" at a time.
const spyLinks = new Map(
    [...document.querySelectorAll('[data-spy-link]')].map((link) => [link.dataset.spyLink, link]),
);

const spy = new IntersectionObserver(
    (entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                spyLinks.forEach((link, id) => link.classList.toggle('is-active', id === entry.target.id));
            }
        });
    },
    { rootMargin: '-40% 0px -55% 0px' },
);

spyLinks.forEach((_, id) => {
    const section = document.getElementById(id);
    if (section) spy.observe(section);
});

/* ────────────────────────────────────────────────────────────────────
   2. Mobile menu toggle (motion lives in app.css via .is-open)
   ──────────────────────────────────────────────────────────────────── */

const menuButton = document.getElementById('mobile-menu-button');
const mobileMenu = document.getElementById('mobile-menu');

function setMenu(open) {
    menuIsOpen = open;
    mobileMenu.classList.toggle('is-open', open);
    menuButton.setAttribute('aria-expanded', open ? 'true' : 'false');
    menuButton.querySelector('[data-icon="open"]').classList.toggle('hidden', open);
    menuButton.querySelector('[data-icon="close"]').classList.toggle('hidden', !open);
    updateNav();
}

if (menuButton && mobileMenu) {
    menuButton.addEventListener('click', () => setMenu(!menuIsOpen));

    // Close the menu after tapping any link inside it, so it doesn't
    // stay open covering the section the visitor just scrolled to.
    mobileMenu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setMenu(false));
    });
}

/* ────────────────────────────────────────────────────────────────────
   3. Failed form submit: jump back down to the form
   ──────────────────────────────────────────────────────────────────── */

const scrollTarget = document.body.dataset.scrollTarget;

if (scrollTarget) {
    document.getElementById(scrollTarget)?.scrollIntoView({ behavior: 'instant', block: 'start' });

    // Replay the "shake" on the form card — the CSS animation may have
    // already run while the page was still up at the hero.
    const shaky = document.querySelector('.shake-once');
    if (shaky) {
        shaky.classList.remove('shake-once');
        void shaky.offsetWidth; // force a reflow so the animation restarts
        shaky.classList.add('shake-once');
    }
}

/* ────────────────────────────────────────────────────────────────────
   4. GSAP motion — everything below respects prefers-reduced-motion
   ──────────────────────────────────────────────────────────────────── */

const mm = gsap.matchMedia();

/* 4a. Entrance + scroll reveals (all screen sizes, motion allowed). */
mm.add('(prefers-reduced-motion: no-preference)', () => {
    /* Hero entrance timeline. Elements are pre-hidden by app.css
       (visibility) the moment the .js class exists, so there's no flash
       of unstyled content — GSAP takes over from that hidden state. */
    gsap.set('[data-hero="pill"]', { autoAlpha: 0, y: -16 });
    gsap.set('[data-hero="line"]', { autoAlpha: 0, yPercent: 110 });
    gsap.set('[data-hero="dash"]', { autoAlpha: 0, scaleX: 0 });
    gsap.set('[data-hero="copy"], [data-hero="trust"], [data-hero="cue"]', { autoAlpha: 0, y: 18 });
    gsap.set('[data-hero="cta"]', { autoAlpha: 0, y: 18, scale: 0.92 });

    gsap.timeline({ defaults: { ease: 'power3.out' } })
        .to('[data-hero="pill"]', { autoAlpha: 1, y: 0, duration: 0.5 }, 0.1)
        .to('[data-hero="line"]', { autoAlpha: 1, yPercent: 0, duration: 0.8, stagger: 0.14 }, 0.25)
        .to('[data-hero="dash"]', { autoAlpha: 1, scaleX: 1, duration: 0.5 }, 0.75)
        .to('[data-hero="copy"]', { autoAlpha: 1, y: 0, duration: 0.6, stagger: 0.1 }, 0.85)
        .to('[data-hero="cta"]', { autoAlpha: 1, y: 0, scale: 1, duration: 0.55, stagger: 0.12, ease: 'back.out(1.6)' }, 1.05)
        .to('[data-hero="trust"], [data-hero="cue"]', { autoAlpha: 1, y: 0, duration: 0.6 }, 1.35);

    /* Scroll reveals: any element with data-reveal animates in the first
       time it enters the viewport. The attribute value picks a direction:
         (empty)/card → rise up   left/right → slide in   line → kicker nudge */
    const reveals = [...document.querySelectorAll('[data-reveal]')];

    // If we just jumped down to a failed form, show the contact section
    // instantly — the visitor is there to fix errors, not watch reveals.
    const skip = scrollTarget
        ? reveals.filter((el) => el.closest(`#${scrollTarget}`))
        : [];
    if (skip.length) gsap.set(skip, { autoAlpha: 1 });

    const animated = reveals.filter((el) => !skip.includes(el));
    animated.forEach((el) => {
        const variant = el.dataset.reveal;
        gsap.set(el, {
            autoAlpha: 0,
            x: variant === 'left' ? -36 : variant === 'right' ? 36 : variant === 'line' ? -16 : 0,
            y: variant === 'left' || variant === 'right' || variant === 'line' ? 0 : 28,
        });
    });

    ScrollTrigger.batch(animated, {
        start: 'top 88%',
        once: true,
        onEnter: (batch) =>
            gsap.to(batch, {
                autoAlpha: 1,
                x: 0,
                y: 0,
                duration: 0.7,
                stagger: 0.09,
                ease: 'power3.out',
                overwrite: true,
            }),
    });

    return () => {}; // cleanup handled by matchMedia
});

/* 4b. Depth effects — desktop pointers only, keeps phones cheap. */
mm.add('(min-width: 768px) and (prefers-reduced-motion: no-preference) and (pointer: fine)', () => {
    // Parallax: background glows/stripes drift at their own speed while
    // their section scrolls through the viewport. data-parallax="<px>".
    document.querySelectorAll('[data-parallax]').forEach((el) => {
        gsap.to(el, {
            y: parseFloat(el.dataset.parallax),
            ease: 'none',
            scrollTrigger: {
                trigger: el.closest('section'),
                start: 'top bottom',
                end: 'bottom top',
                scrub: true,
            },
        });
    });

    // The hero content itself eases upward and dims as you scroll away.
    gsap.to('[data-hero-inner]', {
        yPercent: -10,
        opacity: 0.35,
        ease: 'none',
        scrollTrigger: {
            trigger: '#home',
            start: 'top top',
            end: 'bottom top',
            scrub: true,
        },
    });

    // Magnetic CTAs: the hero buttons lean a few pixels toward the cursor.
    document.querySelectorAll('[data-magnetic]').forEach((el) => {
        const toX = gsap.quickTo(el, 'x', { duration: 0.3, ease: 'power3.out' });
        const toY = gsap.quickTo(el, 'y', { duration: 0.3, ease: 'power3.out' });

        el.addEventListener('pointermove', (e) => {
            const r = el.getBoundingClientRect();
            toX((e.clientX - (r.left + r.width / 2)) * 0.2);
            toY((e.clientY - (r.top + r.height / 2)) * 0.3);
        });
        el.addEventListener('pointerleave', () => {
            toX(0);
            toY(0);
        });
    });
});

/* ────────────────────────────────────────────────────────────────────
   5a. Service cards pre-select the form dropdown
   ──────────────────────────────────────────────────────────────────── */

const serviceSelect = document.getElementById('service');

document.querySelectorAll('a[data-service]').forEach((link) => {
    link.addEventListener('click', () => {
        // The anchor itself handles scrolling to #contact; we just set
        // the dropdown so the visitor lands on a pre-filled form.
        if (!serviceSelect) return;

        const option = [...serviceSelect.options].find((o) => o.value === link.dataset.service);
        if (option) {
            serviceSelect.value = option.value;
            serviceSelect.classList.remove('flash-field');
            void serviceSelect.offsetWidth;
            serviceSelect.classList.add('flash-field'); // brief gold pulse (app.css)
        }
    });
});

/* ────────────────────────────────────────────────────────────────────
   5b. Submit button: spinner + double-submit guard
   ──────────────────────────────────────────────────────────────────── */

const inquiryForm = document.getElementById('inquiry-form');

if (inquiryForm) {
    const submitBtn = inquiryForm.querySelector('.btn-submit');

    inquiryForm.addEventListener('submit', (e) => {
        if (submitBtn.classList.contains('is-loading')) {
            e.preventDefault(); // already sending — ignore repeat clicks
            return;
        }
        submitBtn.classList.add('is-loading');
        // Disable a tick later so the browser still includes the submit
        // in this request; disabling instantly is fine too, but this is safest.
        setTimeout(() => (submitBtn.disabled = true), 0);
    });
}

/* ────────────────────────────────────────────────────────────────────
   5c. Floating WhatsApp button
   ──────────────────────────────────────────────────────────────────── */

const fab = document.getElementById('whatsapp-fab');
const contactSection = document.getElementById('contact');

if (fab && contactSection) {
    let pastHero = false;
    let contactOnScreen = false;

    const updateFab = () => fab.toggleAttribute('data-visible', pastHero && !contactOnScreen);

    // Show once the visitor has scrolled past ~60% of the hero…
    window.addEventListener(
        'scroll',
        () => {
            const hero = document.getElementById('home');
            pastHero = window.scrollY > (hero ? hero.offsetHeight * 0.6 : 400);
            updateFab();
        },
        { passive: true },
    );

    // …but hide while the contact section (with its own WhatsApp buttons)
    // is on screen, so the button never covers the form.
    new IntersectionObserver(
        ([entry]) => {
            contactOnScreen = entry.isIntersecting;
            updateFab();
        },
        { threshold: 0.12 },
    ).observe(contactSection);
}
