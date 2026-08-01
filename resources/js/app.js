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

    if (scrollCue) scrollCue.style.opacity = window.scrollY > 80 ? '0' : '';
}

window.addEventListener('scroll', updateNav, { passive: true });
updateNav();

const spyLinks = new Map([...document.querySelectorAll('[data-spy-link]')].map((link) => [link.dataset.spyLink, link]));
if (spyLinks.size) {
    const spy = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) spyLinks.forEach((link, id) => link.classList.toggle('is-active', id === entry.target.id));
        });
    }, { rootMargin: '-35% 0px -58% 0px' });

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

menuButton?.addEventListener('click', () => setMenu(!menuIsOpen));
mobileMenu?.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setMenu(false)));

const scrollTarget = document.body.dataset.scrollTarget;
if (scrollTarget) document.getElementById(scrollTarget)?.scrollIntoView({ behavior: 'instant', block: 'start' });

const mm = gsap.matchMedia();

mm.add('(prefers-reduced-motion: no-preference)', () => {
    gsap.set('[data-hero="logo"]', { autoAlpha: 0, y: 38, scale: .96 });
    gsap.set('[data-hero="line"]', { autoAlpha: 0, y: 48 });
    gsap.set('[data-hero="copy"], [data-hero="trust"], [data-hero="cue"]', { autoAlpha: 0, y: 22 });
    gsap.set('[data-hero="cta"]', { autoAlpha: 0, y: 18, scale: .94 });

    gsap.timeline({ defaults: { ease: 'power3.out' } })
        .to('[data-hero="logo"]', { autoAlpha: 1, y: 0, scale: 1, duration: 1 }, .1)
        .to('[data-hero="line"]', { autoAlpha: 1, y: 0, duration: .9 }, .32)
        .to('[data-hero="copy"]', { autoAlpha: 1, y: 0, duration: .65 }, .67)
        .to('[data-hero="cta"]', { autoAlpha: 1, y: 0, scale: 1, duration: .55, stagger: .1, ease: 'back.out(1.35)' }, .82)
        .to('[data-hero="trust"], [data-hero="cue"]', { autoAlpha: 1, y: 0, duration: .55 }, 1.1);

    const reveals = [...document.querySelectorAll('[data-reveal]')];
    const immediate = scrollTarget ? reveals.filter((el) => el.closest(`#${scrollTarget}`)) : [];
    if (immediate.length) gsap.set(immediate, { autoAlpha: 1 });

    const animated = reveals.filter((el) => !immediate.includes(el));
    animated.forEach((el) => {
        const variant = el.dataset.reveal;
        gsap.set(el, {
            autoAlpha: 0,
            x: variant === 'left' ? -34 : variant === 'right' ? 34 : variant === 'line' ? -18 : 0,
            y: ['left', 'right', 'line'].includes(variant) ? 0 : 30,
        });
    });

    ScrollTrigger.batch(animated, {
        start: 'top 88%',
        once: true,
        onEnter: (batch) => gsap.to(batch, { autoAlpha: 1, x: 0, y: 0, duration: .75, stagger: .07, ease: 'power3.out', overwrite: true }),
    });

    document.querySelectorAll('[data-scale-media]').forEach((el) => {
        gsap.fromTo(el, { scale: .82, opacity: .25 }, {
            scale: 1,
            opacity: 1,
            ease: 'none',
            scrollTrigger: { trigger: el, start: 'top 94%', end: 'center 48%', scrub: true },
        });
        gsap.to(el, {
            opacity: .28,
            filter: 'brightness(.62)',
            ease: 'none',
            scrollTrigger: { trigger: el, start: 'center 28%', end: 'bottom top', scrub: true },
        });
    });

    document.querySelectorAll('[data-scrub-text]').forEach((paragraph) => {
        const words = paragraph.textContent.trim().split(/\s+/);
        paragraph.innerHTML = words.map((word) => `<span class="inline-block">${word}&nbsp;</span>`).join('');
        gsap.fromTo(paragraph.children, { opacity: .12 }, {
            opacity: 1,
            stagger: .08,
            ease: 'none',
            scrollTrigger: { trigger: paragraph, start: 'top 82%', end: 'bottom 48%', scrub: true },
        });
    });

    return () => ScrollTrigger.refresh();
});

mm.add('(min-width: 1024px) and (prefers-reduced-motion: no-preference)', () => {
    document.querySelectorAll('[data-pin-section]').forEach((section) => {
        const pin = section.querySelector('[data-pin-title]');
        if (!pin) return;
        ScrollTrigger.create({ trigger: section, pin, start: 'top top+=112', end: 'bottom bottom', pinSpacing: false });
    });

    gsap.to('[data-hero-backdrop]', {
        yPercent: 12,
        scale: 1.16,
        ease: 'none',
        scrollTrigger: { trigger: '#home', start: 'top top', end: 'bottom top', scrub: true },
    });

    document.querySelectorAll('[data-magnetic]').forEach((el) => {
        const toX = gsap.quickTo(el, 'x', { duration: .3, ease: 'power3.out' });
        const toY = gsap.quickTo(el, 'y', { duration: .3, ease: 'power3.out' });
        el.addEventListener('pointermove', (event) => {
            const rect = el.getBoundingClientRect();
            toX((event.clientX - (rect.left + rect.width / 2)) * .16);
            toY((event.clientY - (rect.top + rect.height / 2)) * .22);
        });
        el.addEventListener('pointerleave', () => { toX(0); toY(0); });
    });
});

const serviceSelect = document.getElementById('service');
document.querySelectorAll('a[data-service]').forEach((link) => {
    link.addEventListener('click', () => {
        if (!serviceSelect) return;
        const option = [...serviceSelect.options].find((item) => item.value === link.dataset.service);
        if (option) {
            serviceSelect.value = option.value;
            serviceSelect.classList.remove('flash-field');
            void serviceSelect.offsetWidth;
            serviceSelect.classList.add('flash-field');
        }
    });
});

const slides = [...document.querySelectorAll('[data-assurance-slide]')];
let activeSlide = 0;

function showSlide(nextIndex) {
    if (!slides.length) return;
    activeSlide = (nextIndex + slides.length) % slides.length;
    slides.forEach((slide, index) => {
        if (index === activeSlide) {
            slide.classList.remove('hidden');
            gsap.fromTo(slide, { autoAlpha: 0, y: 18 }, { autoAlpha: 1, y: 0, duration: .5, ease: 'power3.out' });
        } else {
            slide.classList.add('hidden');
        }
    });
}

document.querySelector('[data-assurance-prev]')?.addEventListener('click', () => showSlide(activeSlide - 1));
document.querySelector('[data-assurance-next]')?.addEventListener('click', () => showSlide(activeSlide + 1));

const inquiryForm = document.getElementById('inquiry-form');
if (inquiryForm) {
    const submitBtn = inquiryForm.querySelector('.btn-submit');
    inquiryForm.addEventListener('submit', (event) => {
        if (submitBtn.classList.contains('is-loading')) {
            event.preventDefault();
            return;
        }
        submitBtn.classList.add('is-loading');
        setTimeout(() => { submitBtn.disabled = true; }, 0);
    });
}

const fab = document.getElementById('whatsapp-fab');
const contactSection = document.getElementById('contact');
if (fab && contactSection) {
    let pastHero = false;
    let contactOnScreen = false;
    const updateFab = () => fab.toggleAttribute('data-visible', pastHero && !contactOnScreen);
    window.addEventListener('scroll', () => {
        const hero = document.getElementById('home');
        pastHero = window.scrollY > (hero ? hero.offsetHeight * .62 : 500);
        updateFab();
    }, { passive: true });
    new IntersectionObserver(([entry]) => { contactOnScreen = entry.isIntersecting; updateFab(); }, { threshold: .12 }).observe(contactSection);
}
