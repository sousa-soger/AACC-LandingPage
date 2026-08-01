@php
    $address = config('site.address');
    $primary = config('site.contacts.0');
    $whatsappUrl = 'https://wa.me/' . preg_replace('/\D+/', '', $primary['phone']) . '?text=' . rawurlencode(config('site.whatsapp_prefill'));
@endphp

<footer class="overflow-hidden bg-brand-black text-white">
    <div class="mx-auto max-w-[90rem] px-4 pb-8 pt-20 sm:px-6 sm:pt-28 lg:px-10">
        <x-brand.logo-on-dark class="block h-auto w-full" />

        <div class="mt-16 grid gap-10 border-y border-white/12 py-10 md:grid-cols-[1.4fr_0.8fr_0.8fr]">
            <div>
                <p class="max-w-lg text-base leading-7 text-white/52">{{ config('site.tagline') }} Serving drivers around Desa Ilmu and Kota Samarahan.</p>
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn-primary mt-7 inline-flex items-center gap-2 rounded-md bg-[#25d366] px-5 py-3 text-sm font-bold text-brand-black hover:bg-[#1fb457]"><x-icon.whatsapp class="h-4 w-4" /> Start on WhatsApp</a>
            </div>
            <div>
                <h3 class="font-display text-lg font-extrabold">Workshop</h3>
                <p class="mt-4 text-sm leading-6 text-white/50">{{ $address['line1'] }}<br>{{ $address['line2'] }}<br>{{ $address['postcode'] }} {{ $address['city'] }}, {{ $address['state'] }}</p>
            </div>
            <div>
                <h3 class="font-display text-lg font-extrabold">Explore</h3>
                <nav class="mt-4 grid gap-2 text-sm text-white/50" aria-label="Footer navigation">
                    <a href="#services" class="hover:text-white">Services</a>
                    <a href="#prices" class="hover:text-white">Price ranges</a>
                    <a href="#promotions" class="hover:text-white">Current offer</a>
                    <a href="#contact" class="hover:text-white">Contact</a>
                </nav>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-3 pt-7 text-xs text-white/38 sm:flex-row">
            <p>Copyright {{ date('Y') }} {{ config('site.name') }}.</p>
            <p>{{ config('site.hours.0.days') }} / {{ config('site.hours.0.time') }}</p>
        </div>
    </div>
</footer>
