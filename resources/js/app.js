import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const nav = document.getElementById('site-nav');
const progressBar = document.getElementById('scroll-progress');
const scrollCue = document.getElementById('scroll-cue');
let menuIsOpen = false;

function updateNav() {
    if (!nav) return;

    nav.classList.toggle('is-solid', window.scrollY > 24 || menuIsOpen);

    if (progressBar) {
        const max = document.documentElement.scrollHeight - window.innerHeight;
        progressBar.style.transform = `scaleX(${max > 0 ? window.scrollY / max : 0})`;
    }

    if (scrollCue) {
        scrollCue.style.opacity = window.scrollY > 60 ? '0' : '';
    }
}

window.addEventListener('scroll', updateNav, { passive: true });
updateNav();

const spyLinks = new Map(
    [...document.querySelectorAll('[data-spy-link]')].map((link) => [link.dataset.spyLink, link]),
);

if (spyLinks.size) {
    const spy = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    spyLinks.forEach((link, id) => link.classList.toggle('is-active', id === entry.target.id));
                }
            });
        },
        { rootMargin: '-38% 0px -58% 0px' },
    );

    spyLinks.forEach((_, id) => {
        const section = document.getElementById(id);
        if (section) spy.observe(section);
    });
}

const menuButton = document.getElementById('mobile-menu-button');
const mobileMenu = document.getElementById('mobile-menu');

function setMenu(open) {
    if (!menuButton || !mobileMenu) return;

    menuIsOpen = open;
    mobileMenu.classList.toggle('is-open', open);
    menuButton.setAttribute('aria-expanded', open ? 'true' : 'false');
    menuButton.querySelector('[data-icon="open"]')?.classList.toggle('hidden', open);
    menuButton.querySelector('[data-icon="close"]')?.classList.toggle('hidden', !open);
    updateNav();
}

if (menuButton && mobileMenu) {
    menuButton.addEventListener('click', () => setMenu(!menuIsOpen));
    mobileMenu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setMenu(false));
    });
}

const scrollTarget = document.body.dataset.scrollTarget;

if (scrollTarget) {
    document.getElementById(scrollTarget)?.scrollIntoView({ behavior: 'instant', block: 'start' });

    const shaky = document.querySelector('.shake-once');
    if (shaky) {
        shaky.classList.remove('shake-once');
        void shaky.offsetWidth;
        shaky.classList.add('shake-once');
    }
}

const mm = gsap.matchMedia();

mm.add('(prefers-reduced-motion: no-preference)', () => {
    gsap.set('[data-hero="line"]', { autoAlpha: 0, y: 46 });
    gsap.set('[data-hero="copy"], [data-hero="trust"], [data-hero="cue"]', { autoAlpha: 0, y: 22 });
    gsap.set('[data-hero="cta"]', { autoAlpha: 0, y: 18, scale: 0.94 });
    gsap.set('[data-hero="media"]', { autoAlpha: 0, x: 44, rotate: 2, scale: 0.92 });

    gsap.timeline({ defaults: { ease: 'power3.out' } })
        .to('[data-hero="line"]', { autoAlpha: 1, y: 0, duration: 0.85, stagger: 0.12 }, 0.1)
        .to('[data-hero="copy"]', { autoAlpha: 1, y: 0, duration: 0.65 }, 0.55)
        .to('[data-hero="cta"]', { autoAlpha: 1, y: 0, scale: 1, duration: 0.55, stagger: 0.1, ease: 'back.out(1.5)' }, 0.75)
        .to('[data-hero="media"]', { autoAlpha: 1, x: 0, rotate: 0, scale: 1, duration: 0.95 }, 0.52)
        .to('[data-hero="trust"], [data-hero="cue"]', { autoAlpha: 1, y: 0, duration: 0.55 }, 1.05);

    const reveals = [...document.querySelectorAll('[data-reveal]')];
    const skip = scrollTarget ? reveals.filter((el) => el.closest(`#${scrollTarget}`)) : [];
    if (skip.length) gsap.set(skip, { autoAlpha: 1 });

    const animated = reveals.filter((el) => !skip.includes(el));
    animated.forEach((el) => {
        const variant = el.dataset.reveal;
        gsap.set(el, {
            autoAlpha: 0,
            x: variant === 'left' ? -34 : variant === 'right' ? 34 : variant === 'line' ? -14 : 0,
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
                duration: 0.72,
                stagger: 0.08,
                ease: 'power3.out',
                overwrite: true,
            }),
    });

    document.querySelectorAll('[data-scale-media]').forEach((el) => {
        gsap.fromTo(
            el,
            { scale: 0.88, opacity: 0.2 },
            {
                scale: 1,
                opacity: 1,
                ease: 'none',
                scrollTrigger: {
                    trigger: el,
                    start: 'top 92%',
                    end: 'center 44%',
                    scrub: true,
                },
            },
        );

        gsap.to(el, {
            opacity: 0.28,
            filter: 'brightness(0.62)',
            ease: 'none',
            scrollTrigger: {
                trigger: el,
                start: 'center 32%',
                end: 'bottom top',
                scrub: true,
            },
        });
    });

    return () => {};
});

mm.add('(min-width: 1024px) and (prefers-reduced-motion: no-preference)', () => {
    document.querySelectorAll('[data-pin-section]').forEach((section) => {
        const pin = section.querySelector('[data-pin-title]');
        if (!pin) return;

        ScrollTrigger.create({
            trigger: section,
            pin,
            start: 'top top+=96',
            end: 'bottom bottom',
            pinSpacing: false,
        });
    });

    return () => {};
});

mm.add('(min-width: 768px) and (prefers-reduced-motion: no-preference) and (pointer: fine)', () => {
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

    gsap.to('[data-hero-inner]', {
        yPercent: -8,
        opacity: 0.42,
        ease: 'none',
        scrollTrigger: {
            trigger: '#home',
            start: 'top top',
            end: 'bottom top',
            scrub: true,
        },
    });

    document.querySelectorAll('[data-magnetic]').forEach((el) => {
        const toX = gsap.quickTo(el, 'x', { duration: 0.3, ease: 'power3.out' });
        const toY = gsap.quickTo(el, 'y', { duration: 0.3, ease: 'power3.out' });

        el.addEventListener('pointermove', (event) => {
            const rect = el.getBoundingClientRect();
            toX((event.clientX - (rect.left + rect.width / 2)) * 0.2);
            toY((event.clientY - (rect.top + rect.height / 2)) * 0.3);
        });

        el.addEventListener('pointerleave', () => {
            toX(0);
            toY(0);
        });
    });

    return () => {};
});

const serviceSelect = document.getElementById('service');

document.querySelectorAll('a[data-service]').forEach((link) => {
    link.addEventListener('click', () => {
        if (!serviceSelect) return;

        const option = [...serviceSelect.options].find((o) => o.value === link.dataset.service);
        if (option) {
            serviceSelect.value = option.value;
            serviceSelect.classList.remove('flash-field');
            void serviceSelect.offsetWidth;
            serviceSelect.classList.add('flash-field');
        }
    });
});

const inquiryForm = document.getElementById('inquiry-form');

if (inquiryForm) {
    const submitBtn = inquiryForm.querySelector('.btn-submit');

    inquiryForm.addEventListener('submit', (event) => {
        if (submitBtn.classList.contains('is-loading')) {
            event.preventDefault();
            return;
        }

        submitBtn.classList.add('is-loading');
        setTimeout(() => (submitBtn.disabled = true), 0);
    });
}

const fab = document.getElementById('whatsapp-fab');
const contactSection = document.getElementById('contact');

if (fab && contactSection) {
    let pastHero = false;
    let contactOnScreen = false;

    const updateFab = () => fab.toggleAttribute('data-visible', pastHero && !contactOnScreen);

    window.addEventListener(
        'scroll',
        () => {
            const hero = document.getElementById('home');
            pastHero = window.scrollY > (hero ? hero.offsetHeight * 0.6 : 400);
            updateFab();
        },
        { passive: true },
    );

    new IntersectionObserver(
        ([entry]) => {
            contactOnScreen = entry.isIntersecting;
            updateFab();
        },
        { threshold: 0.12 },
    ).observe(contactSection);
}
