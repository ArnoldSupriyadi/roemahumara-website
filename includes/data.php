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
            'name'      => 'Ballroom',
            'desc'      => 'Book one ballroom for a birthday or seminar, or open all four into one hall for a wedding or corporate gathering.',
            'units'     => 'Four ballrooms in one',
        ],
    ],

    // Photos: assets/img/ballroom/web/{file}-640.webp & {file}-1280.webp
    // layout: 'feature' / 'feature-end' (large), 'tall' (portrait), '' (standard)
    'photos' => [
        ['file' => 'ballroom-banquet-hall', 'layout' => 'feature', 'w' => 1280, 'h' => 720, 'alt' => 'Ballroom set for a banquet, with round tables facing a carved gold stage backdrop'],
        ['file' => 'ballroom-birthday-table', 'layout' => 'tall', 'w' => 1280, 'h' => 1707, 'alt' => 'Round table dressed for a birthday celebration, with a presentation screen behind'],
        ['file' => 'ballroom-birthday-decor', 'layout' => 'tall', 'w' => 1280, 'h' => 1707, 'alt' => 'Pink floral birthday decoration in the ballroom'],
        ['file' => 'ballroom-stage-screen', 'layout' => 'feature-end', 'w' => 1280, 'h' => 853, 'alt' => 'Ballroom banquet tables facing a stage with a large screen'],
        ['file' => 'ballroom-seminar', 'layout' => '', 'w' => 1280, 'h' => 719, 'alt' => 'Guests on bean bags watching a speaker on stage in the ballroom'],
        ['file' => 'ballroom-table-setting', 'layout' => '', 'w' => 1280, 'h' => 719, 'alt' => 'Round table with folded napkins, a red runner and a floral centrepiece'],
        ['file' => 'ballroom-table-detail', 'layout' => '', 'w' => 1280, 'h' => 719, 'alt' => 'Guest table with an orange runner, glassware and fresh flowers'],
        ['file' => 'ballroom-dark-wood-station', 'layout' => '', 'w' => 1280, 'h' => 960, 'alt' => 'Dark wood display station with fresh flower arrangements'],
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
