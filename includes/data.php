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
    // Full street number [TBC] — change here.
    'address_line'  => 'Jl. RC Veteran Raya No. ____', // <-- fill the number
    'address_area'  => 'Bintaro, South Jakarta',
    'address_full'  => 'Jl. RC Veteran Raya No. ____, Bintaro, South Jakarta',

    // Map link you provided
    'maps_link'     => 'https://maps.app.goo.gl/x8dLbPMy5oRHZYjVA',
    // For the embedded map: Google Maps > Share > Embed a map,
    // then paste the iframe "src" URL below. [TBC]
    'maps_embed'    => '', // e.g. https://www.google.com/maps/embed?pb=...

    // Contact [TBC]
    'phone'         => '+62 ___ ____ ____',
    'whatsapp'      => '62__________',      // international format, no "+", used for wa.me
    'email'         => 'hello@roemahumara.com',

    // Opening hours [TBC]
    'hours'         => 'Daily, __.__ – __.__',

    // Social media [TBC] — leave '' to hide automatically
    'instagram'     => '',
    'facebook'      => '',
    'tiktok'        => '',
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
        'capacity'  => '___ pax',                  // [TBC]
        'price'     => 'Rp _______ / Contact us',  // [TBC]
        'facilities'=> ['Private room', 'Air conditioning'],
    ],
    [
        'name'      => 'VIP Room — Large',
        'desc'      => 'A more spacious private room for larger gatherings or meetings.',
        'capacity'  => '___ pax',                  // [TBC]
        'price'     => 'Rp _______ / Contact us',  // [TBC]
        'facilities'=> ['Private room', 'Air conditioning', 'TV'],
    ],
];

/* ---------- MENU (placeholder) ---------- */
$menu_note = 'Full menu coming soon. For now, contact us for menu and pricing.';
$menu_pdf  = ''; // set a path/URL if you have a PDF menu, e.g. 'assets/menu-roemah-umara.pdf'

$menu_preview = [
    'Appetizers'   => ['Dish name — Rp ___', 'Dish name — Rp ___'],
    'Main Course'  => ['Dish name — Rp ___', 'Dish name — Rp ___', 'Dish name — Rp ___'],
    'Desserts'     => ['Dish name — Rp ___', 'Dish name — Rp ___'],
    'Beverages'    => ['Dish name — Rp ___', 'Dish name — Rp ___'],
];

/* ---------- NAVIGATION ---------- */
$nav = [
    'index.php'    => 'Home',
    'menu.php'     => 'Menu',
    'acara.php'    => 'Ballroom & VIP',
    'galeri.php'   => 'Gallery',
];

/* WhatsApp (wa.me) link helper */
function wa_link($site, $text = 'Hello Roemah Umara, I would like to make a reservation.') {
    return 'https://wa.me/' . $site['whatsapp'] . '?text=' . rawurlencode($text);
}
