<?php
/* =============================================================
   ROEMAH UMARA — CENTRAL DATA / CONFIG
   -------------------------------------------------------------
   Everything still to be filled in lives HERE. Change values in
   THIS file only and they update across every page.
   [TBC] = to be confirmed / provided by you.
   ============================================================= */

/* ---------- IDENTITY & CONTACT ---------- */
$site = [
    'name'        => 'Roemah Umara',
    'tagline'     => 'Nusantara Cuisine & Event Spaces',
    'group'       => 'Umara Group',

    // Address: AREA verified from press (RC Veteran Raya, Bintaro).
    'address_line'  => 'Jl. RC Veteran Raya No. 51',
    'address_area'  => 'Bintaro, South Jakarta',
    'address_full'  => 'Jl. RC Veteran Raya No. 51, Bintaro, South Jakarta',

    // Map link you provided
    'maps_link'     => 'https://maps.app.goo.gl/x8dLbPMy5oRHZYjVA',
    // Embedded map (iframe "src"), built from the place in maps_link
    'maps_embed'    => 'https://maps.google.com/maps?q=Roemah+Umara+Veteran,+Jl.+RC+Veteran+Raya,+Bintaro&z=16&output=embed',

    // Contact [TBC]
    'phone'         => '628138828851',
    'whatsapp'      => '628138828851',      // international format, no "+", used for WhatsApp links
    'email'         => 'hello@roemahumara.com',

    // Opening hours
    'hours'         => 'Daily, 10:00 - 22:00',

    // Social media [TBC] — leave '' to hide automatically
    'instagram'     => '',
    'facebook'      => '',
    'tiktok'        => '',
];

/* ---------- RESTAURANT ----------
   Dine-in restaurant. Signature dishes & capacity [TBC]. */
$restaurant = [
    'intro' => 'Authentic Nusantara dishes prepared from heritage recipes and quality ingredients — served in a warm setting for everyday family meals and special occasions.',

    'capacity' => '___ seats',   // [TBC]

    'highlights' => [
        'Authentic Indonesian recipes',
        'Family-friendly dining',
        'Lunch & dinner, daily',
        'Group & catering orders',   // [TBC]
    ],
];

/* ---------- BALLROOM ----------
   Four ballrooms that combine into one grand ballroom.
   Capacity & facilities [TBC]. */
$ballroom = [
    'intro' => 'Four ballrooms that can be used separately or combined into a single grand ballroom, scaling to fit your event.',

    'configs' => [
        [
            'name'      => 'Ballroom (per unit)',
            'desc'      => 'One of four ballroom units, ideal for mid-sized events.',
            'capacity'  => '___ pax',   // [TBC]
            'units'     => '1 of 4 units',
        ],
        [
            'name'      => 'Grand Ballroom (combined)',
            'desc'      => 'All four units combined into one large ballroom for major events.',
            'capacity'  => '___ pax',   // [TBC]
            'units'     => '4 units combined',
        ],
    ],

    // Supporting facilities [TBC] — add/remove items freely
    'facilities' => [
        'Projector & screen',   // [TBC]
        'Sound system',         // [TBC]
        'Stage',                // [TBC]
        'Air conditioning',     // [TBC]
        'Parking area',         // [TBC]
        'Prayer room',          // [TBC]
    ],

    'events' => ['Wedding', 'Corporate Gathering', 'Meeting & Seminar', 'Birthday', 'Reunion'],

    'price_note' => 'Pricing varies by package and date. Contact us for a quote.',
];

/* ---------- VIP ROOMS ----------
   Two VIP rooms: small & large. Pricing [TBC]. */
$vip_rooms = [
    [
        'name'      => 'VIP Room — Small',
        'desc'      => 'A private room for intimate family dining or small meetings.',
        'capacity'  => 'Up to 8 pax',
        'price'     => 'Rp _______ / Contact us',  // [TBC]
        'facilities'=> ['Private room', 'Air conditioning', 'TV'],
    ],
    [
        'name'      => 'VIP Room — Large',
        'desc'      => 'A more spacious private room for larger gatherings or meetings.',
        'capacity'  => 'Up to 20 pax',
        'price'     => 'Rp _______ / Contact us',  // [TBC]
        'facilities'=> ['Private room', 'Air conditioning', 'TV'],
    ],
];

/* ---------- NAVIGATION ---------- */
$nav = [
    'index.php'    => 'Home',
    'index.php#restaurant' => 'Restaurant',
    'acara.php'    => 'Ballroom & VIP',
    'galeri.php'   => 'Gallery',
];

/* WhatsApp (api.whatsapp.com) link helper */
function wa_link($site, $text = 'Hello Roemah Umara, I would like to make a reservation.') {
    return 'https://api.whatsapp.com/send/?phone=' . $site['whatsapp']
        . '&text=' . rawurlencode($text)
        . '&type=phone_number&app_absent=0';
}
