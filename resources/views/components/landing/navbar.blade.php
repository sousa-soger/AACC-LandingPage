{{--
Navbar — fixed to the top of the viewport.

Behaviour (wired up in resources/js/app.js):
• starts transparent over the dark hero, gains a solid background +
shadow once the page is scrolled (.is-solid, styled in app.css)
• thin red→gold reading-progress bar along its bottom edge
• desktop links get a sliding underline; the link for the section
currently on screen stays highlighted (scrollspy)
• mobile hamburger menu animates open/closed (CSS grid-rows trick)
--}}
@php
    // The first contact in config/site.php powers the navbar WhatsApp button.
    // wa.me links need digits only, so strip "+", spaces and dashes.
    $primary = config('site.contacts.0');
    $whatsappUrl = 'https://wa.me/' . preg_replace('/\D+/', '', $primary['phone'])
        . '?text=' . rawurlencode(config('site.whatsapp_prefill'));

    // Nav links: label → anchor of the section to scroll to.
    $links = [
        'Home' => '#home',
        'Services' => '#services',
        'Promotions' => '#promotions',
        'Contact' => '#contact',
    ];

    $logoType = config('site.logo_type');
@endphp

<header id="site-nav" class="fixed inset-x-0 top-0 z-50 text-brand-black">
    <nav class="relative mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8"
        aria-label="Main navigation">

        {{-- Each logo type cross-fades to its light wordmark on the dark navbar. --}}
        <a href="#home" class="shrink-0 transition hover:opacity-80">
            <span class="navbar-logo-switch relative block h-8 w-40 sm:h-9 sm:w-44">
                <x-brand.logo class="navbar-logo-default block h-full w-full" />
                @if ($logoType === 2)
                    <x-brand.logo-type-two-solid
                        class="navbar-logo-solid pointer-events-none absolute inset-0 block h-full w-full" />
                @else
                    <x-brand.logo-type-one-solid
                        class="navbar-logo-solid pointer-events-none absolute inset-0 block h-full w-full" />
                @endif
            </span>
        </a>

        {{-- Desktop links --}}
        <div class="hidden items-center gap-8 md:flex">
            @foreach ($links as $label => $anchor)
                <a href="{{ $anchor }}" class="nav-link text-sm font-medium text-neutral-600 hover:text-brand-black"
                    data-spy-link="{{ ltrim($anchor, '#') }}">
                    {{ $label }}
                </a>
            @endforeach

            {{-- WhatsApp click-to-chat (green = instantly recognisable) --}}
            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener"
                class="btn-primary flex items-center gap-2 rounded-full bg-[#25d366] px-4 py-2 text-sm font-semibold text-brand-black hover:bg-[#1fb457]">
                <x-icon.whatsapp class="h-4 w-4" />
                WhatsApp
            </a>
        </div>

        {{-- Mobile: WhatsApp icon + hamburger --}}
        <div class="flex items-center gap-2 md:hidden">
            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener"
                class="flex h-10 w-10 items-center justify-center rounded-full bg-[#25d366] text-brand-black"
                aria-label="Chat with us on WhatsApp">
                <x-icon.whatsapp class="h-5 w-5" />
            </a>

            <button type="button" id="mobile-menu-button"
                class="flex h-10 w-10 items-center justify-center rounded-lg text-neutral-700 hover:text-brand-black"
                aria-controls="mobile-menu" aria-expanded="false" aria-label="Toggle menu">
                {{-- Hamburger icon (shown when menu is closed) --}}
                <svg data-icon="open" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                {{-- X icon (shown when menu is open) --}}
                <svg data-icon="close" class="hidden h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M6 6l12 12M6 18L18 6" />
                </svg>
            </button>
        </div>

        {{-- Reading-progress bar (scaleX driven by app.js) --}}
        <div id="scroll-progress" aria-hidden="true"></div>
    </nav>

    {{-- Mobile dropdown menu — animated via .is-open (see app.css) --}}
    <div id="mobile-menu" class="md:hidden">
        <div>
            <div class="space-y-1 px-4 py-3">
                @foreach ($links as $label => $anchor)
                    <a href="{{ $anchor }}"
                        class="block rounded-lg px-3 py-2 text-base font-medium text-neutral-600 hover:bg-brand-black/5 hover:text-brand-red">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</header>
