@php
    $primaryPhone = config('site.contacts.0.phone');
    $primary = config('site.contacts.0');
    $whatsappUrl = 'https://wa.me/' . preg_replace('/\D+/', '', $primary['phone'])
        . '?text=' . rawurlencode(config('site.whatsapp_prefill'));
    $promo = collect(config('promotions.promotions'))->firstWhere('active', true);
@endphp

<section id="home" class="texture-noise relative min-h-[88svh] scroll-mt-24 overflow-hidden bg-brand-black text-white">
    <div class="pointer-events-none absolute inset-0" aria-hidden="true">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_70%_25%,rgba(225,29,43,0.34),transparent_34%),radial-gradient(circle_at_20%_10%,rgba(242,183,5,0.13),transparent_28%),linear-gradient(135deg,#070a10_0%,#121a29_48%,#07080c_100%)]"></div>
        <div data-parallax="-70" class="absolute -right-40 top-24 h-[34rem] w-[34rem] rounded-full bg-brand-red/20 blur-3xl"></div>
        <div data-parallax="55" class="absolute -left-44 bottom-[-10rem] h-[30rem] w-[30rem] rounded-full bg-brand-gold/10 blur-3xl"></div>
        <div class="absolute inset-y-0 left-[58%] hidden w-px bg-white/10 lg:block"></div>
    </div>

    <div data-hero-inner class="relative mx-auto grid min-h-[88svh] max-w-7xl items-center gap-10 px-4 pb-16 pt-24 sm:px-6 lg:grid-cols-[minmax(0,1.22fr)_minmax(280px,0.78fr)] lg:px-8 lg:pb-20 lg:pt-28">
        <div class="max-w-6xl">
            <x-brand.logo-on-dark data-hero="line" class="mb-10 block h-auto w-full max-w-4xl drop-shadow-[0_22px_50px_rgba(0,0,0,0.55)]" />

            <h1
                data-hero="line"
                class="max-w-5xl font-display font-extrabold leading-[0.92] tracking-normal text-white"
                style="font-size: clamp(2.7rem, 4.6vw, 4.9rem);"
            >
                Car care, prices and current offers before you visit.
            </h1>

            <p data-hero="copy" class="mt-7 max-w-3xl text-lg leading-8 text-white/68 sm:text-xl">
                Kota Samarahan workshop services, price ranges, promotion details and direct WhatsApp booking in one place, so customers can decide with confidence before driving over.
            </p>

            <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                <a
                    href="{{ $whatsappUrl }}"
                    target="_blank"
                    rel="noopener"
                    data-hero="cta"
                    data-magnetic
                    class="btn-primary inline-flex w-full items-center justify-center gap-2 rounded-full bg-brand-red px-7 py-4 text-base font-bold text-white shadow-2xl shadow-brand-red/35 hover:bg-brand-red-dark sm:w-auto"
                >
                    <x-icon.whatsapp class="h-5 w-5" />
                    WhatsApp for a quote
                </a>
                <a
                    href="#services"
                    data-hero="cta"
                    data-magnetic
                    class="btn-primary inline-flex w-full items-center justify-center rounded-full border border-white/18 bg-white px-7 py-4 text-base font-bold text-brand-black hover:bg-brand-gold sm:w-auto"
                >
                    View services and prices
                </a>
            </div>

            <p data-hero="trust" class="mt-7 max-w-2xl text-sm leading-6 text-white/48">
                Open {{ config('site.hours.0.days') }}, {{ config('site.hours.0.time') }}. Located at Desa Ilmu Commercial Centre, Kota Samarahan.
            </p>
        </div>

        @if ($promo)
            <a
                href="#promotions"
                data-hero="media"
                class="group mx-auto block w-full max-w-[23rem] overflow-hidden rounded-[2rem] border border-white/12 bg-white/8 p-3 shadow-2xl shadow-black/45 backdrop-blur lg:ml-auto"
                aria-label="View current promotion"
            >
                <div class="overflow-hidden rounded-[1.45rem] bg-white">
                    <img
                        src="{{ asset($promo['image']) }}"
                        alt="{{ $promo['title'] }}"
                        class="aspect-[47/64] w-full object-contain transition-transform duration-700 ease-out group-hover:scale-105"
                    >
                </div>
                <div class="mt-3 rounded-[1.4rem] bg-brand-black/92 p-5 shadow-2xl shadow-black/40">
                    <p class="text-sm font-bold uppercase tracking-[0.22em] text-brand-gold">{{ $promo['badge'] }}</p>
                    <p class="mt-2 font-display text-2xl font-extrabold leading-none text-white">{{ $promo['title'] }}</p>
                </div>
            </a>
        @endif
    </div>

    <div data-hero="cue" id="scroll-cue" class="pointer-events-none absolute inset-x-0 bottom-5 flex justify-center text-white/45" aria-hidden="true">
        <svg class="scroll-cue h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="m6 9 6 6 6-6" />
        </svg>
    </div>
</section>
