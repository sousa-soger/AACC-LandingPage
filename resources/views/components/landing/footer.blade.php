@php
    $address = config('site.address');
    $primary = config('site.contacts.0');
    $whatsappUrl = 'https://wa.me/' . preg_replace('/\D+/', '', $primary['phone'])
        . '?text=' . rawurlencode(config('site.whatsapp_prefill'));
@endphp

<footer class="bg-brand-black text-white">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-[1fr_0.8fr_0.8fr]">
            <div>
                <a href="#home" class="inline-flex w-72 max-w-full items-center transition hover:opacity-90">
                    <x-brand.logo-on-dark class="h-auto w-full drop-shadow-[0_14px_34px_rgba(0,0,0,0.45)]" />
                </a>
                <p class="mt-6 max-w-lg text-sm leading-6 text-white/52">
                    {{ config('site.tagline') }} Serving drivers around Desa Ilmu, Kota Samarahan and nearby Sarawak communities.
                </p>
            </div>

            <div>
                <h3 class="font-display text-2xl font-extrabold leading-none text-white">Workshop</h3>
                <p class="mt-4 text-sm leading-6 text-white/52">
                    {{ $address['line1'] }}<br>
                    {{ $address['line2'] }}<br>
                    {{ $address['postcode'] }} {{ $address['city'] }}, {{ $address['state'] }}
                </p>
            </div>

            <div>
                <h3 class="font-display text-2xl font-extrabold leading-none text-white">Start here</h3>
                <div class="mt-4 flex flex-wrap gap-3">
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn-primary inline-flex items-center gap-2 rounded-full bg-[#25d366] px-5 py-3 text-sm font-bold text-brand-black hover:bg-[#1fb457]">
                        <x-icon.whatsapp class="h-4 w-4" />
                        WhatsApp
                    </a>
                    <a href="#contact" class="btn-primary inline-flex rounded-full border border-white/15 px-5 py-3 text-sm font-bold text-white hover:border-brand-gold hover:text-brand-gold">
                        Inquiry form
                    </a>
                </div>
                <div class="mt-5 flex gap-3">
                    <a href="{{ config('site.socials.instagram') }}" target="_blank" rel="noopener" aria-label="Instagram" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/15 text-white/60 transition hover:-translate-y-0.5 hover:border-brand-gold hover:text-brand-gold">
                        <x-icon.instagram class="h-5 w-5" />
                    </a>
                    <a href="{{ config('site.socials.facebook') }}" target="_blank" rel="noopener" aria-label="Facebook" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/15 text-white/60 transition hover:-translate-y-0.5 hover:border-brand-gold hover:text-brand-gold">
                        <x-icon.facebook class="h-5 w-5" />
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-12 flex flex-col justify-between gap-3 border-t border-white/10 pt-6 text-xs text-white/42 sm:flex-row">
            <p>Copyright {{ date('Y') }} {{ config('site.name') }}. All rights reserved.</p>
            <p>
                @foreach (config('site.hours') as $slot)
                    {{ $slot['days'] }}: {{ $slot['time'] }}@if (! $loop->last) / @endif
                @endforeach
            </p>
        </div>
    </div>
</footer>
