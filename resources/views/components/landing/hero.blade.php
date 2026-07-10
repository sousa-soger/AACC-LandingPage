{{--
    Hero — dark opening section, laid out like the logo lockup:
    huge "ADVANCE" line, then "AUTO CARE CENTRE" flanked by red dashes,
    then the tagline and the two CTAs.

    Every element tagged data-hero="…" is animated in by the GSAP
    entrance timeline in resources/js/app.js. If JS is off or the visitor
    prefers reduced motion, everything simply renders visible.
--}}
@php
    // "Call Us" dials the first contact from config/site.php.
    $primaryPhone = config('site.contacts.0.phone');
@endphp

<section id="home" class="texture-noise relative scroll-mt-20 overflow-hidden bg-white text-brand-black">

    {{-- Decorative background: drifting glows + skewed "racing stripes".
         Purely visual, so it's hidden from screen readers. --}}
    <div class="pointer-events-none absolute inset-0" aria-hidden="true">
        <div data-parallax="-40" class="anim-drift absolute -top-24 right-[-10%] h-96 w-96 rounded-full bg-brand-red/12 blur-3xl"></div>
        <div data-parallax="30" class="anim-drift-slow absolute -left-24 bottom-[-20%] h-80 w-80 rounded-full bg-brand-gold/15 blur-3xl"></div>
        <div data-parallax="-60" class="absolute inset-y-0 right-[12%] hidden w-28 -skew-x-12 bg-brand-navy/[0.04] lg:block"></div>
        <div data-parallax="-90" class="absolute inset-y-0 right-[24%] hidden w-10 -skew-x-12 bg-brand-red/10 lg:block"></div>
    </div>

    <div data-hero-inner class="relative mx-auto max-w-7xl px-4 pb-28 pt-36 text-center sm:px-6 sm:pb-36 sm:pt-44 lg:px-8 lg:pb-44 lg:pt-52">

        {{-- Location pill --}}
        <p data-hero="pill" class="mb-8 inline-flex items-center gap-2 rounded-full border border-brand-gold/40 px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.2em] text-brand-gold">
            Kota Samarahan · Sarawak
        </p>

        {{-- Headline, echoing the logo: ADVANCE / AUTO CARE CENTRE.
             Each line sits in an overflow-hidden mask so it can slide up
             into view. The ::first-letter of line 1 is red, like the logo. --}}
        <h1 class="mx-auto max-w-5xl font-display font-bold uppercase leading-none tracking-wide">
            <span class="block overflow-hidden">
                <span data-hero="line" class="block text-7xl first-letter:text-brand-red sm:text-8xl lg:text-9xl">Advance</span>
            </span>
            <span class="mt-3 flex items-center justify-center gap-4 sm:mt-4">
                <span data-hero="dash" class="hidden h-0.5 w-10 shrink-0 bg-brand-red sm:block sm:w-14" aria-hidden="true"></span>
                <span class="block overflow-hidden">
                    <span data-hero="line" class="block text-2xl tracking-[0.15em] sm:text-5xl sm:tracking-[0.18em]">Auto Care <span class="text-brand-red">Centre</span></span>
                </span>
                <span data-hero="dash" class="hidden h-0.5 w-10 shrink-0 bg-brand-red sm:block sm:w-14" aria-hidden="true"></span>
            </span>
        </h1>

        <p data-hero="copy" class="mx-auto mt-8 max-w-2xl text-lg text-neutral-700 sm:text-xl">
            {{ config('site.tagline') }}
        </p>
        <p data-hero="copy" class="mx-auto mt-2 max-w-2xl text-base text-neutral-500">
            From routine maintenance to engine builds — we keep you moving.
        </p>

        {{-- CTAs --}}
        <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
            {{-- Primary: scrolls down to the booking form --}}
            <a
                href="#contact"
                data-hero="cta"
                data-magnetic
                class="btn-primary inline-flex w-full items-center justify-center rounded-full bg-brand-red px-8 py-3.5 text-base font-semibold text-white shadow-lg shadow-brand-red/25 hover:bg-brand-red-dark sm:w-auto"
            >
                Book Now
            </a>

            {{-- Secondary: click-to-call --}}
            <a
                href="tel:{{ $primaryPhone }}"
                data-hero="cta"
                data-magnetic
                class="btn-primary ring-on-hover inline-flex w-full items-center justify-center gap-2 rounded-full border border-brand-black/20 px-8 py-3.5 text-base font-semibold text-brand-black hover:border-brand-red hover:text-brand-red sm:w-auto"
            >
                <x-icon.phone class="h-4 w-4" />
                Call Us
            </a>
        </div>

        {{-- Small trust line under the buttons --}}
        <p data-hero="trust" class="mt-10 text-sm text-neutral-500">
            Open Mon–Sat, 8:00 AM – 5:00 PM · Desa Ilmu Commercial Centre
        </p>
    </div>

    {{-- Scroll cue: bobbing chevron, fades out after the first scroll --}}
    <div data-hero="cue" id="scroll-cue" class="pointer-events-none absolute inset-x-0 bottom-5 flex justify-center transition-opacity duration-500" aria-hidden="true">
        <svg class="scroll-cue h-6 w-6 text-neutral-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m6 9 6 6 6-6" />
        </svg>
    </div>

    {{-- Tricolor brand stripe (from the logo) closing the hero --}}
    <x-brand.stripe class="absolute inset-x-0 bottom-0" />
</section>
