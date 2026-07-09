<!DOCTYPE html>
{{--
    Advance Auto Care Centre — single-page landing site.

    This file is just the page shell (meta tags + section order).
    Each section lives in its own component under
    resources/views/components/landing/ — edit those to change a section.

    All business content (name, services, contacts, promos…) comes from
    config/site.php and config/promotions.php.

    Animations: GSAP entrance/scroll effects live in resources/js/app.js;
    hover/looping effects live in resources/css/app.css. Both switch off
    automatically for visitors with "reduce motion" enabled.
--}}
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Flags that JS is running. app.css pre-hides the animated elements
         only when this class is present (so nothing is ever hidden for
         no-JS visitors or search engines). Must stay before @vite. --}}
    <script>document.documentElement.classList.add('js')</script>

    {{-- ── Basic SEO ─────────────────────────────────────────────── --}}
    <title>{{ config('site.name') }} | Car Workshop in Kota Samarahan, Sarawak</title>
    <meta name="description" content="{{ config('site.seo_description') }}">
    <link rel="canonical" href="{{ url('/') }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">

    {{-- ── Social sharing (Open Graph) ───────────────────────────── --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('site.name') }}">
    <meta property="og:title" content="{{ config('site.name') }} — {{ config('site.tagline') }}">
    <meta property="og:description" content="{{ config('site.seo_description') }}">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset(config('site.logo')) }}">

    {{-- ── Structured data: helps Google show address & hours in search ── --}}
    @php
        $schemaAddress = config('site.address');
        $schema = [
            '@context'  => 'https://schema.org',
            '@type'     => 'AutoRepair',
            'name'      => config('site.name'),
            'url'       => url('/'),
            'image'     => asset(config('site.logo')),
            'email'     => config('site.email'),
            'telephone' => config('site.contacts.0.phone'),
            'address'   => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => $schemaAddress['line1'].', '.$schemaAddress['line2'],
                'addressLocality' => $schemaAddress['city'],
                'postalCode'      => $schemaAddress['postcode'],
                'addressRegion'   => $schemaAddress['state'],
                'addressCountry'  => 'MY',
            ],
            'openingHoursSpecification' => [[
                '@type'     => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                'opens'     => '08:00',
                'closes'    => '17:00',
            ]],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

{{-- data-scroll-target: set only after a failed form submit, so app.js can
     jump the visitor straight back down to the contact form errors. --}}
<body
    class="bg-white font-sans text-neutral-900 antialiased"
    @if ($errors->any()) data-scroll-target="contact" @endif
>
    <x-landing.navbar />

    <main>
        <x-landing.hero />
        <x-landing.promo-banner />
        <x-landing.services />
        <x-landing.about />
        <x-landing.marquee />
        <x-landing.contact />
    </main>

    <x-landing.footer />

    {{-- Floating WhatsApp button (appears after scrolling past the hero) --}}
    <x-landing.whatsapp-fab />
</body>
</html>
