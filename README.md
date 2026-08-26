# Roemah Umara — Website (skeleton)

Stack: **PHP (includes)** + **Bootstrap 5** (CDN) + custom CSS. Fonts: Cinzel + Jost.
Language: English. Reservations go straight to **WhatsApp (wa.me)** — no form, no backend.

## Run locally
`.php` files won't run by double-clicking — you need a PHP server:

```bash
cd roemahumara
php -S localhost:8000
# open http://localhost:8000
```
Or drop the folder into XAMPP `htdocs` / Laragon `www`. No database needed.

## Pages (4)
```
index.php    Home
menu.php     Menu (preview + PDF slot)
acara.php    Ballroom & VIP Rooms   ← main event page (#ballroom, #vip anchors)
galeri.php   Gallery
```
(About and Contact pages removed. "Reserve" button + floating WhatsApp button
open a wa.me chat on every page.)

```
includes/
  data.php     ★ CENTRAL DATA — change all placeholders HERE
  header.php   navbar + <head>
  footer.php   footer + floating WhatsApp + scripts
assets/css/style.css
assets/img/    logos (transparent background) + color guide
```

## Must fill in (all in includes/data.php)
- [ ] `whatsapp` — number in `62...` format, no `+` (used by every wa.me link)
- [ ] `address_line` — street number on Jl. RC Veteran Raya (only the area is verified)
- [ ] `maps_embed` — Google Maps embed URL (Share → Embed a map)
- [ ] `phone`, `email`, `hours`
- [ ] `instagram` / `facebook` / `tiktok` (leave '' to hide)
- [ ] `$ballroom['configs']` capacities + `$ballroom['facilities']` (projector, sound system, …)
- [ ] `$vip_rooms` capacities + **prices** (small / large)
- [ ] `$menu_preview` or `$menu_pdf` — real menu
- [ ] `galeri.php` → `$gallery` array — real photos (4:3)

Placeholders are marked `[TBC]` in comments and show as dashed gold boxes on the page.

## Notes
- Logos now have transparent backgrounds (white removed) — use the gold one on dark.
- Bootstrap & fonts load from CDN (needs internet); can be localised later.
- File names acara.php / galeri.php are internal; rename to events.php / gallery.php
  later if you want English URLs (update `$nav` keys + the include paths).
