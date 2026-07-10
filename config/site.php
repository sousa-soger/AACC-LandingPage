<?php

/*
|--------------------------------------------------------------------------
| Site / Business Information
|--------------------------------------------------------------------------
|
| One central place for every business detail shown on the landing page.
| The Blade views read everything from here, so you can update contact
| info, services, opening hours, etc. WITHOUT touching any HTML.
|
| Access values anywhere with config('site.xxx'), e.g. config('site.email').
| If you ever run `php artisan config:cache`, run `php artisan config:clear`
| after editing this file so changes show up.
|
*/

return [

    'name'    => 'Advance Auto Care Centre',
    'tagline' => 'Trusted Car Care, Performance-Driven.',

    // 1 = the first supplied SVG, 2 = the current supplied SVG. Missing,
    // blank, or unsupported LOGO_TYPE values safely fall back to type 1.
    'logo_type' => match ((int) env('LOGO_TYPE', 1)) {
        2 => 2,
        default => 1,
    },

    // Used for the SEO <meta name="description"> and social share tags.
    'seo_description' => 'Advance Auto Care Centre in Kota Samarahan, Sarawak — general car maintenance, engine overhauls, and parts replacement, with body kits, tuning and performance mods coming soon. Book your service today.',

    // Logo shown in the navbar & footer (path relative to the /public folder).
    // It's a wide lockup on a white background, so the views place it on a
    // white "plate" chip. To swap it: replace public/images/logo.png.
    'logo' => 'images/logo.png',

    'address' => [
        'line1'    => 'Ground Floor No 41, Jalan Datuk Mohammad Musa',
        'line2'    => 'Jln Desa Ilmu, Commercial Centre',
        'postcode' => '94300',
        'city'     => 'Kota Samarahan',
        'state'    => 'Sarawak',
    ],

    'email' => 'admin@aaccswk.com',

    /*
    | People listed with Call / WhatsApp buttons in the Contact section.
    | The first entry is also used for the navbar WhatsApp button and the
    | hero "Call Us" button. Keep phones in international format (+60...):
    | the views build both tel: and wa.me links from this one value.
    */
    'contacts' => [
        ['name' => 'SJ Yap',         'phone' => '+60109777289'],
        ['name' => 'Brian Bong Wei', 'phone' => '+60109777288'],
    ],

    // Pre-filled message when a visitor opens WhatsApp from the site.
    'whatsapp_prefill' => "Hi! I'd like to enquire about a service at Advance Auto Care Centre.",

    'hours' => [
        ['days' => 'Monday – Saturday', 'time' => '8:00 AM – 5:00 PM'],
        ['days' => 'Sunday',            'time' => 'Closed'],
    ],

    // Social media links — replace '#' with the real page URLs once the
    // accounts are created. The icons are already in place on the page.
    'socials' => [
        'facebook'  => '#',
        'instagram' => '#',
    ],

    /*
    | Google Maps embed URL (used as the iframe src in the Contact section).
    | This default searches the address by name. For a pin-perfect map later:
    | Google Maps → find the shop → Share → "Embed a map" → copy the URL
    | inside src="..." and paste it here as a plain string.
    */
    'map_embed_url' => 'https://www.google.com/maps?q=' . rawurlencode(
        'Advance Auto Care Centre, No 41, Jalan Datuk Mohammad Musa, Desa Ilmu, 94300 Kota Samarahan, Sarawak, Malaysia'
    ) . '&z=16&output=embed',

    /*
    |----------------------------------------------------------------------
    | Services
    |----------------------------------------------------------------------
    |
    | 'active'      → shown under "Our Services".
    | 'coming_soon' → shown muted with a gold "Coming Soon" badge.
    |
    | 'icon' must match one of the cases in the service-card component
    | (resources/views/components/landing/service-card.blade.php):
    |   wrench | engine | swap | tyre | alignment | car | gauge | bolt
    |
    | These names also feed the "Service Interested In" dropdown in the
    | contact form AND its server-side validation, so adding/renaming a
    | service here keeps everything in sync automatically.
    |
    */
    'services' => [

        'active' => [
            [
                'name'        => 'General Car Maintenance',
                'description' => 'Routine servicing, oil and filter changes, brakes, batteries and scheduled inspections to keep your car safe and reliable.',
                'icon'        => 'wrench',
            ],
            [
                'name'        => 'Engine Overhauls',
                'description' => 'Complete engine diagnostics, rebuilds and overhauls carried out by experienced mechanics using quality parts.',
                'icon'        => 'engine',
            ],
            [
                'name'        => 'Component Replacement & Parts Swaps',
                'description' => 'Performance and cosmetic part replacements — from worn components to upgrade swaps, fitted right the first time.',
                'icon'        => 'swap',
            ],
            [
                'name'        => 'Tyre Changes & Rim Services',
                'description' => 'Tyre fitting, replacement and rim servicing to keep your wheels safe, smooth and road-ready.',
                'icon'        => 'tyre',
            ],
            [
                'name'        => 'Wheel Balancing & Alignment',
                'description' => 'Precision wheel balancing and alignment for steadier handling, even tyre wear and a more comfortable drive.',
                'icon'        => 'alignment',
            ],
        ],

        'coming_soon' => [
            [
                'name'        => 'Body Kit Installation',
                'description' => 'Professional fitting of body kits and exterior styling upgrades.',
                'icon'        => 'car',
            ],
            [
                'name'        => 'Car Tuning',
                'description' => 'ECU remapping and fine-tuning for smoother, stronger performance.',
                'icon'        => 'gauge',
            ],
            [
                'name'        => 'Performance Modifications',
                'description' => 'Intakes, exhausts, suspension and more for the driving enthusiast.',
                'icon'        => 'bolt',
            ],
        ],
    ],

    // Extra option always shown at the bottom of the inquiry dropdown.
    'other_service_option' => 'Other / General Inquiry',
];
