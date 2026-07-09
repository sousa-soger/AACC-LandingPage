{{--
    Footer — logo, short address, socials and the copyright line.
    All values come from config/site.php. Topped with the tricolor
    brand stripe from the logo.
--}}
@php
    $address = config('site.address');
@endphp

<footer class="bg-brand-black text-neutral-400">
    {{-- Tricolor brand stripe --}}
    <x-brand.stripe />

    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">

        <div class="flex flex-col items-center gap-6 text-center md:flex-row md:items-center md:justify-between md:text-left">

            {{-- Logo on its white plate --}}
            <a href="#home" class="rounded-lg bg-white px-3 py-2 shadow-md transition hover:shadow-lg">
                <img
                    src="{{ asset(config('site.logo')) }}"
                    alt="{{ config('site.name') }}"
                    class="h-10 w-auto"
                    width="720" height="203"
                    loading="lazy"
                >
            </a>

            {{-- Short address --}}
            <p class="max-w-xs text-sm leading-relaxed">
                {{ $address['line1'] }},<br>
                {{ $address['postcode'] }} {{ $address['city'] }}, {{ $address['state'] }}
            </p>

            {{-- Socials (placeholders until the accounts exist) --}}
            <div class="flex gap-3">
                <a href="{{ config('site.socials.instagram') }}" aria-label="Instagram"
                   class="flex h-10 w-10 items-center justify-center rounded-full border border-white/15 text-neutral-300 transition hover:-translate-y-0.5 hover:border-brand-gold hover:text-brand-gold">
                    <x-icon.instagram class="h-5 w-5" />
                </a>
                <a href="{{ config('site.socials.facebook') }}" aria-label="Facebook"
                   class="flex h-10 w-10 items-center justify-center rounded-full border border-white/15 text-neutral-300 transition hover:-translate-y-0.5 hover:border-brand-gold hover:text-brand-gold">
                    <x-icon.facebook class="h-5 w-5" />
                </a>
            </div>
        </div>

        {{-- Bottom bar --}}
        <div class="mt-10 flex flex-col items-center justify-between gap-2 border-t border-white/10 pt-6 text-xs sm:flex-row">
            <p>© {{ date('Y') }} {{ config('site.name') }}. All rights reserved.</p>
            <p>
                @foreach (config('site.hours') as $slot)
                    {{ $slot['days'] }}: {{ $slot['time'] }}@if (! $loop->last) · @endif
                @endforeach
            </p>
        </div>
    </div>
</footer>
