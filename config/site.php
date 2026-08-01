<?php

return [

    'name' => 'Advance Auto Care Centre',
    'tagline' => 'Honest car care, diagnostics and workshop service in Kota Samarahan.',

    'logo_type' => match ((int) env('LOGO_TYPE', 1)) {
        2 => 2,
        default => 1,
    },

    'hide_future_service' => filter_var(env('HIDE_FUTURE_SERVICE', false), FILTER_VALIDATE_BOOL),

    'seo_description' => 'Advance Auto Care Centre in Kota Samarahan, Sarawak offers car servicing, batteries, brake service, alignment, balancing, tyre work, engine diagnostics and repairs. View service price ranges and book by WhatsApp or inquiry form.',

    'logo' => 'images/logo.png',

    'address' => [
        'line1' => 'Ground Floor No 41, Jalan Datuk Mohammad Musa',
        'line2' => 'Jln Desa Ilmu, Commercial Centre',
        'postcode' => '94300',
        'city' => 'Kota Samarahan',
        'state' => 'Sarawak',
    ],

    'email' => 'admin@aaccswk.com',
    'inquiry_email' => env('INQUIRY_EMAIL', 'admin@aaccswk.com'),

    'contacts' => [
        ['name' => 'Brian Bong Wei', 'phone' => '+60109777288'],
        ['name' => 'SJ Yap', 'phone' => '+60109777289'],
    ],

    'whatsapp_prefill' => "Hi Advance Auto Care Centre, I'd like to ask about a service and price range.",

    'hours' => [
        ['days' => 'Monday - Saturday', 'time' => '8:00 AM - 5:00 PM'],
        ['days' => 'Sunday', 'time' => 'Closed'],
    ],

    'socials' => [
        'facebook' => 'https://www.facebook.com/p/Advance-Auto-Care-Centre-100057675390368/',
        'instagram' => 'https://www.instagram.com/aacc_swk/?hl=en',
    ],

    'map_embed_url' => 'https://www.google.com/maps?q=' . rawurlencode(
        'Advance Auto Care Centre, No 41, Jalan Datuk Mohammad Musa, Desa Ilmu, 94300 Kota Samarahan, Sarawak, Malaysia'
    ) . '&z=16&output=embed',

    'proof_points' => [
        [
            'value' => '20 years',
            'label' => 'serving Kota Samarahan drivers',
        ],
        [
            'value' => '8 services',
            'label' => 'from routine care to engine work',
        ],
        [
            'value' => 'Mon-Sat',
            'label' => 'open 8:00 AM to 5:00 PM',
        ],
    ],

    'price_note' => 'Ranges are estimates for common jobs. Final quotes depend on vehicle model, parts brand, condition and inspection results.',

    'services' => [

        'active' => [
            [
                'name' => 'General Car Maintenance',
                'description' => 'Oil, filters, fluids and scheduled checks for daily drivers that need dependable, no-drama servicing.',
                'icon' => 'wrench',
                'image' => 'images/services/maintenance.jpg',
                'image_alt' => 'Close-up of a vehicle engine and service components',
                'price' => 'RM120 - RM380',
            ],
            [
                'name' => 'Batteries',
                'description' => 'Battery testing, replacement and charging-system checks before your car leaves you stranded.',
                'icon' => 'bolt',
                'image' => 'images/services/battery.jpg',
                'image_alt' => 'Car battery and engine components ready for inspection',
                'price' => 'RM220 - RM580',
            ],
            [
                'name' => 'Brake Service',
                'description' => 'Pad replacement, brake inspection and stopping-power checks for safer daily driving.',
                'icon' => 'brake',
                'image' => 'images/services/brake.jpg',
                'image_alt' => 'Close-up of a vehicle brake disc, caliper and wheel',
                'price' => 'RM80 - RM450',
            ],
            [
                'name' => 'Wheel Balancing & Alignment',
                'description' => 'Alignment and balancing for steadier steering, cleaner tyre wear and smoother highway runs.',
                'icon' => 'alignment',
                'image' => 'images/services/alignment.jpg',
                'image_alt' => 'Vehicle wheel beside a hydraulic workshop jack',
                'price' => 'RM45 - RM160',
            ],
            [
                'name' => 'Tyre Changes & Rim Services',
                'description' => 'Tyre fitting, replacement and rim services to keep your wheels safe and road-ready.',
                'icon' => 'tyre',
                'image' => 'images/services/tyre.jpg',
                'image_alt' => 'Close-up of a polished vehicle rim',
                'price' => 'Quote by size',
            ],
            [
                'name' => 'Engine Overhauls',
                'description' => 'Diagnostics, rebuild planning and overhaul work for engines that need deeper attention.',
                'icon' => 'engine',
                'price' => 'From RM1,800',
            ],
            [
                'name' => 'Component Replacement & Parts Swaps',
                'description' => 'Worn part replacements, upgrade swaps and fitment work handled with proper checks.',
                'icon' => 'swap',
                'price' => 'Quote after inspection',
            ],
            [
                'name' => 'Servicing & Maintenance',
                'description' => 'A practical catch-all for routine service, maintenance checks and repair recommendations.',
                'icon' => 'car',
                'price' => 'Ask for quote',
            ],
        ],

        'coming_soon' => [
            [
                'name' => 'Body Kit Installation',
                'description' => 'Exterior styling and body-kit fitting for cleaner, more intentional builds.',
                'icon' => 'car',
                'price' => 'Register interest',
            ],
            [
                'name' => 'Car Tuning',
                'description' => 'Future tuning support for drivers who want smoother and stronger performance.',
                'icon' => 'gauge',
                'price' => 'Register interest',
            ],
            [
                'name' => 'Performance Modifications',
                'description' => 'Intake, exhaust, suspension and enthusiast upgrades planned for upcoming workshop work.',
                'icon' => 'bolt',
                'price' => 'Register interest',
            ],
        ],
    ],

    'workshop_showcase' => [
        [
            'title' => 'Inspect before replacing',
            'text' => 'The team checks the condition first, explains what needs attention and confirms the next step before deeper work begins.',
            'number' => '01',
        ],
        [
            'title' => 'Price range before arrival',
            'text' => 'Use the guide on this page to set expectations, then share your model and symptoms for a more accurate quotation.',
            'number' => '02',
        ],
        [
            'title' => 'Follow the latest workshop work',
            'text' => 'Recent jobs, workshop updates and new service announcements are published on AACC\'s Instagram and Facebook.',
            'number' => '03',
        ],
    ],

    'other_service_option' => 'Other / General Inquiry',
];
