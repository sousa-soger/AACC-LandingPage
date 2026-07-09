<?php

/*
|--------------------------------------------------------------------------
| Promotions
|--------------------------------------------------------------------------
|
| The promo banner on the landing page is built from this list — no HTML
| edits needed to change promotions.
|
|   - To CHANGE the promo:  edit 'badge' / 'title' / 'description' below.
|   - To HIDE a promo:      set 'active' => false (banner disappears if
|                           nothing is active).
|   - To ADD a promo:       copy one of the array blocks — every active
|                           promo gets its own row in the banner.
|
| Rendered by: resources/views/components/landing/promo-banner.blade.php
|
*/

return [

    'promotions' => [

        [
            'active'      => true,
            'badge'       => 'Student Promo',
            'title'       => 'Show your student ID for 5% off',
            'description' => 'Flash a valid student ID at the counter and enjoy 5% off applicable services.',
        ],

        // Example — kept here as a template for the next promotion:
        // [
        //     'active'      => false,
        //     'badge'       => 'Opening Special',
        //     'title'       => 'Free 20-point inspection',
        //     'description' => 'With every major service booked this month.',
        // ],

    ],
];
