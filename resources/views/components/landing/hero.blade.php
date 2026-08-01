@php
    $primary = config('site.contacts.0');
    $whatsappUrl = 'https://wa.me/' . preg_replace('/\D+/', '', $primary['phone'])
        . '?text=' . rawurlencode(config('site.whatsapp_prefill'));
    $promo = collect(config('promotions.promotions'))->firstWhere('active', true);
@endphp

<section id="home" class="hero-stage texture-noise relative flex min-h-[100svh] scroll-mt-24 items-center overflow-hidden bg-brand-black text-white">
    @if ($promo)
        <div class="absolute inset-0" aria-hidden="true">
            <img src="{{ asset($promo['image']) }}" alt="" class="hero-poster-backdrop h-full w-full object-cover object-center" data-hero-backdrop>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(224,1,21,0.12),rgba(5,2,1,0.96)_72%),linear-gradient(to_bottom,rgba(5,2,1,0.4),#050201)]"></div>
        </div>
    @endif

    <div data-hero-inner class="relative mx-auto w-full max-w-[90rem] px-4 pb-16 pt-32 text-center sm:px-6 sm:pb-20 lg:px-10 lg:pt-36">
        <x-brand.logo-on-dark data-hero="logo" class="mx-auto block h-auto w-full max-w-5xl drop-shadow-[0_28px_80px_rgba(0,0,0,0.7)]" />

        <h1 data-hero="line" class="mx-auto mt-12 w-full max-w-6xl font-display font-extrabold leading-[0.91] text-white" style="font-size: clamp(3rem, 6.4vw, 6.9rem);">
            Car care made clear before you arrive.
        </h1>

        <p data-hero="copy" class="mx-auto mt-8 max-w-3xl text-base leading-7 text-white/68 sm:text-xl sm:leading-8">
            Workshop services, realistic price ranges and direct WhatsApp booking for drivers in Kota Samarahan.
        </p>

        <div class="mt-10 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" data-hero="cta" data-magnetic class="btn-primary inline-flex min-h-14 items-center justify-center gap-2 rounded-md bg-brand-red px-8 py-4 text-base font-bold text-white hover:bg-brand-red-dark">
                <x-icon.whatsapp class="h-5 w-5" />
                Ask for a quote
            </a>
            <a href="#prices" data-hero="cta" data-magnetic class="btn-primary inline-flex min-h-14 items-center justify-center rounded-md bg-white px-8 py-4 text-base font-bold text-brand-black hover:bg-brand-gold">
                Check price ranges
            </a>
        </div>

        <p data-hero="trust" class="mx-auto mt-8 max-w-2xl text-sm leading-6 text-white/48">
            Open Monday to Saturday, 8:00 AM - 5:00 PM at Desa Ilmu Commercial Centre.
        </p>
    </div>

    <a href="#promotions" id="scroll-cue" data-hero="cue" class="absolute bottom-5 left-1/2 flex -translate-x-1/2 items-center gap-3 text-xs font-bold uppercase text-white/50" aria-label="Scroll to current offer">
        Current offer
        <svg class="scroll-cue h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="m6 9 6 6 6-6" /></svg>
    </a>
</section>
