<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script>document.documentElement.classList.add('js')</script>

    <title>{{ config('site.name') }} | Car Workshop in Kota Samarahan, Sarawak</title>
    <meta name="description" content="{{ config('site.seo_description') }}">
    <link rel="canonical" href="{{ url('/') }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('site.name') }}">
    <meta property="og:title" content="{{ config('site.name') }} - {{ config('site.tagline') }}">
    <meta property="og:description" content="{{ config('site.seo_description') }}">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset(config('promotions.promotions.0.image', config('site.logo'))) }}">

    @php
        $schemaAddress = config('site.address');
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'AutoRepair',
            'name' => config('site.name'),
            'url' => url('/'),
            'image' => asset(config('site.logo')),
            'email' => config('site.email'),
            'telephone' => config('site.contacts.0.phone'),
            'priceRange' => 'RM45-RM1800+',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $schemaAddress['line1'].', '.$schemaAddress['line2'],
                'addressLocality' => $schemaAddress['city'],
                'postalCode' => $schemaAddress['postcode'],
                'addressRegion' => $schemaAddress['state'],
                'addressCountry' => 'MY',
            ],
            'openingHoursSpecification' => [[
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                'opens' => '08:00',
                'closes' => '17:00',
            ]],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="bg-brand-black font-sans text-white antialiased"
    @if ($errors->any()) data-scroll-target="contact" @endif
>
    <x-landing.navbar />

    <main class="w-full max-w-full overflow-x-hidden">
        <x-landing.hero />
        <x-landing.promo-banner />
        <x-landing.services />
        <x-landing.about />
        <x-landing.marquee />
        <x-landing.contact />
    </main>

    <x-landing.footer />
    <x-landing.whatsapp-fab />
</body>
</html>
