@php
    $primary = config('site.contacts.0');
    $whatsappUrl = 'https://wa.me/' . preg_replace('/\D+/', '', $primary['phone'])
        . '?text=' . rawurlencode(config('site.whatsapp_prefill'));
    $links = [
        'Services' => '#services',
        'Prices' => '#prices',
        'Offer' => '#promotions',
        'Workshop' => '#workshop',
    ];
@endphp

<header id="site-nav" class="fixed inset-x-0 top-0 z-50 text-white">
    <nav class="mx-auto flex h-[5.25rem] max-w-[90rem] items-center justify-between gap-4 px-4 sm:px-6 lg:px-10" aria-label="Main navigation">
        <a href="#home" class="block w-52 transition-opacity hover:opacity-80 sm:w-60" aria-label="Advance Auto Care Centre home">
            <x-brand.logo-on-dark class="block h-auto w-full" />
        </a>

        <div class="hidden items-center gap-8 lg:flex">
            @foreach ($links as $label => $anchor)
                <a href="{{ $anchor }}" class="nav-link text-sm font-semibold text-white/70 hover:text-white" data-spy-link="{{ ltrim($anchor, '#') }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn-primary hidden items-center gap-2 rounded-md bg-brand-red px-5 py-3 text-sm font-bold text-white hover:bg-brand-red-dark md:inline-flex">
            <x-icon.whatsapp class="h-4 w-4" />
            WhatsApp Us!
        </a>

        <div class="flex items-center gap-2 md:hidden">
            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="flex h-11 w-11 items-center justify-center rounded-md bg-[#25d366] text-brand-black" aria-label="Chat on WhatsApp">
                <x-icon.whatsapp class="h-5 w-5" />
            </a>
            <button type="button" id="mobile-menu-button" class="flex h-11 w-11 items-center justify-center rounded-md border border-white/20 bg-black/20 text-white backdrop-blur" aria-controls="mobile-menu" aria-expanded="false" aria-label="Toggle menu">
                <svg data-icon="open" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" /></svg>
                <svg data-icon="close" class="hidden h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M6 18 18 6" /></svg>
            </button>
        </div>
        <div id="scroll-progress" aria-hidden="true"></div>
    </nav>

    <div id="mobile-menu" class="md:hidden">
        <div>
            <div class="mx-4 mb-4 border border-white/10 bg-brand-black/96 p-3 shadow-2xl backdrop-blur-xl">
                @foreach ($links as $label => $anchor)
                    <a href="{{ $anchor }}" class="block border-b border-white/8 px-3 py-4 text-base font-semibold text-white/72 last:border-0 hover:text-white">{{ $label }}</a>
                @endforeach
                <a href="#contact" class="mt-2 block rounded-md bg-brand-red px-3 py-4 text-center font-bold text-white">Book a visit</a>
            </div>
        </div>
    </div>
</header>
