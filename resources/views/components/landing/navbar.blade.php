@php
    $primary = config('site.contacts.0');
    $whatsappUrl = 'https://wa.me/' . preg_replace('/\D+/', '', $primary['phone'])
        . '?text=' . rawurlencode(config('site.whatsapp_prefill'));

    $links = [
        'Services' => '#services',
        'Offer' => '#promotions',
        'Work' => '#workshop',
        'Contact' => '#contact',
    ];

@endphp

<header id="site-nav" class="fixed inset-x-0 top-0 z-50 text-white">
    <nav class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8" aria-label="Main navigation">
        <a href="#home" class="group flex items-center gap-3 transition hover:opacity-90">
            <x-brand.logo-on-dark class="block h-auto w-44 drop-shadow-[0_10px_28px_rgba(0,0,0,0.45)] sm:w-52" />
        </a>

        <div class="hidden items-center gap-7 rounded-full border border-white/10 bg-white/[0.07] px-5 py-3 backdrop-blur-xl md:flex">
            @foreach ($links as $label => $anchor)
                <a href="{{ $anchor }}" class="nav-link text-sm font-semibold text-white/72 hover:text-white" data-spy-link="{{ ltrim($anchor, '#') }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <div class="hidden items-center gap-3 md:flex">
            <a
                href="{{ $whatsappUrl }}"
                target="_blank"
                rel="noopener"
                class="btn-primary inline-flex items-center gap-2 rounded-full bg-[#25d366] px-5 py-3 text-sm font-bold text-brand-black hover:bg-[#1fb457]"
            >
                <x-icon.whatsapp class="h-4 w-4" />
                WhatsApp
            </a>
        </div>

        <div class="flex items-center gap-2 md:hidden">
            <a
                href="{{ $whatsappUrl }}"
                target="_blank"
                rel="noopener"
                class="flex h-11 w-11 items-center justify-center rounded-full bg-[#25d366] text-brand-black"
                aria-label="Chat with us on WhatsApp"
            >
                <x-icon.whatsapp class="h-5 w-5" />
            </a>

            <button
                type="button"
                id="mobile-menu-button"
                class="flex h-11 w-11 items-center justify-center rounded-full border border-white/15 bg-white/10 text-white backdrop-blur"
                aria-controls="mobile-menu"
                aria-expanded="false"
                aria-label="Toggle menu"
            >
                <svg data-icon="open" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" />
                </svg>
                <svg data-icon="close" class="hidden h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M6 6l12 12M6 18 18 6" />
                </svg>
            </button>
        </div>

        <div id="scroll-progress" aria-hidden="true"></div>
    </nav>

    <div id="mobile-menu" class="md:hidden">
        <div>
            <div class="mx-4 mb-4 rounded-3xl border border-white/10 bg-brand-black/95 p-3 shadow-2xl shadow-black/40 backdrop-blur-xl">
                @foreach ($links as $label => $anchor)
                    <a href="{{ $anchor }}" class="block rounded-2xl px-4 py-3 text-base font-semibold text-white/74 hover:bg-white/8 hover:text-white">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</header>
