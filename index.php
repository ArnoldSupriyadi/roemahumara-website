<?php $page_title="Home"; $active="index.php"; include __DIR__.'/includes/header.php'; ?>

<!-- ================= HERO ================= -->
<header class="hero">
  <div class="hero__media">
    <img src="assets/img/hero/hero-satay-1400.webp"
         srcset="assets/img/hero/hero-satay-800.webp 800w, assets/img/hero/hero-satay-1400.webp 1400w, assets/img/hero/hero-satay-2000.webp 2000w"
         sizes="(max-width: 991.98px) 100vw, 75vw"
         alt="Satay served with sambal, lime and lontong at Roemah Umara" width="2000" height="1332" fetchpriority="high">
  </div>
  <div class="wrap">
    <div class="hero__content">
      <span class="eyebrow">Restaurant · Ballroom · VIP Rooms</span>
      <h1>Roemah<br>Umara</h1>
      <p class="lead maxch">Nusantara cuisine, a grand ballroom and private VIP rooms — all under one roof in Bintaro, South Jakarta.</p>
      <div class="hero__cta">
        <a class="btn btn-gold btn-lg" href="<?= htmlspecialchars(wa_link($site, 'Hello Roemah Umara, I would like to make a reservation.')) ?>" target="_blank" rel="noopener">Reserve via WhatsApp</a>
        <a class="btn btn-outline btn-lg" href="#services">Explore Our Services</a>
      </div>
      <p class="hero__info">
        <span><?= htmlspecialchars($site['hours']) ?></span>
        <a href="<?= htmlspecialchars($site['maps_link']) ?>" target="_blank" rel="noopener"><?= htmlspecialchars($site['address_line']) ?></a>
      </p>
    </div>
  </div>
</header>

<!-- ================= 3 SIGNATURE SERVICES ================= -->
<section class="section" id="services">
  <div class="wrap">
    <div class="center mb-5">
      <span class="eyebrow">What We Offer</span>
      <h2 class="section-title mx-auto maxch">Three spaces, one home of Nusantara hospitality</h2>
      <div class="divider mt-4">
        <span class="line"></span>
        <svg viewBox="0 0 60 24" fill="none"><path d="M6 18c6 0 6-10 14-10s8 10 14 10 6-12 14-12" stroke-width="1.6" stroke-linecap="round"/></svg>
        <span class="line rev"></span>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-md-4">
        <a class="service-card" href="#restaurant">
          <div class="img-ph"><img src="assets/img/dine-in/dine_in2.JPG" alt="Restaurant at Roemah Umara"></div>
          <div class="service-card__body">
            <span class="eyebrow">Restaurant</span>
            <h3>Dine In</h3>
            <p class="muted">Signature Nusantara dishes for everyday family meals and special occasions.</p>
            <span class="service-card__link">Discover the Restaurant →</span>
          </div>
        </a>
      </div>
      <div class="col-md-4">
        <a class="service-card" href="#ballroom">
          <div class="img-ph"><img src="assets/img/ballroom/PUL00083.JPG" alt="Ballroom at Roemah Umara"></div>
          <div class="service-card__body">
            <span class="eyebrow">Ballroom</span>
            <h3>Grand Ballroom</h3>
            <p class="muted">Four ballrooms that combine into one grand hall for weddings, gatherings and seminars.</p>
            <span class="service-card__link">Discover the Ballroom →</span>
          </div>
        </a>
      </div>
      <div class="col-md-4">
        <a class="service-card" href="#vip">
          <div class="img-ph"><img src="assets/img/vip-rooms/20261017_020327480_iOS.jpg" alt="VIP Rooms at Roemah Umara"></div>
          <div class="service-card__body">
            <span class="eyebrow">VIP Rooms</span>
            <h3>Private Rooms</h3>
            <p class="muted">Two private rooms — small and large — for intimate dining and meetings.</p>
            <span class="service-card__link">Discover the VIP Rooms →</span>
          </div>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ================= 01 · RESTAURANT ================= -->
<section class="section section--paper" id="restaurant">
  <div class="wrap">
    <div class="row align-items-center gx-4 gx-xxl-5 gy-5">
      <div class="col-lg-6">
        <img class="media-img" src="assets/img/restaurant/restaurant-01.jpg" alt="A spread of signature Nusantara dishes at Roemah Umara — satay, curry, soup and nasi tumpeng" width="1800" height="1199" loading="lazy">
      </div>
      <div class="col-lg-6">
        <span class="eyebrow">Restaurant</span>
        <h2 class="section-title">Flavours rooted<br>in tradition</h2>
        <p class="mb-4"><?= htmlspecialchars($restaurant['intro']) ?></p>

        <ul class="tick mb-4">
          <?php foreach($restaurant['highlights'] as $h): ?><li><?= htmlspecialchars($h) ?></li><?php endforeach; ?>
        </ul>

        <p class="mb-4">Opening hours: <strong><?= htmlspecialchars($site['hours']) ?></strong></p>

        <div class="d-flex flex-wrap gap-2">
          <a class="btn btn-gold" href="<?= htmlspecialchars(wa_link($site, 'Hello Roemah Umara, I would like to reserve a table.')) ?>" target="_blank" rel="noopener">Reserve a Table</a>
          <a class="btn btn-outline" href="<?= htmlspecialchars(wa_link($site, 'Hello Roemah Umara, I would like to see the menu.')) ?>" target="_blank" rel="noopener">Ask for the Menu</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= 02 · BALLROOM ================= -->
<section class="section" id="ballroom">
  <div class="wrap">
    <div class="row align-items-center gx-4 gx-xxl-5 gy-5 flex-lg-row-reverse">
      <div class="col-lg-6">
        <div class="img-ph img-ph--tall">
          <img class="media-img" src="assets/img/ballroom/Elegant-Ballroom-Banquet-Setup.png" alt="The Grand Ballroom at Roemah Umara set for a banquet — round tables with cream linens and black chairs facing a carved gold Javanese stage backdrop" width="1672" height="941" loading="lazy" style="object-position:30% center">
        </div>
      </div>
      <div class="col-lg-6">
        <span class="eyebrow">Ballroom</span>
        <h2 class="section-title">From small meetings<br>to grand celebrations</h2>
        <p class="muted"><?= htmlspecialchars($ballroom['intro']) ?></p>

        <div class="row g-3 my-3">
          <?php foreach($ballroom['configs'] as $c): ?>
            <div class="col-12">
              <div class="card-lux">
                <h3><?= htmlspecialchars($c['name']) ?></h3>
                <p class="muted mb-0"><?= htmlspecialchars($c['desc']) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="mb-4">
          <?php foreach($ballroom['events'] as $e): ?><span class="pill"><?= htmlspecialchars($e) ?></span><?php endforeach; ?>
        </div>

        <div class="d-flex flex-wrap gap-2">
          <a class="btn btn-gold" href="acara.php#ballroom">See Ballroom Details</a>
          <a class="btn btn-outline" href="<?= htmlspecialchars(wa_link($site, 'Hello Roemah Umara, I would like to ask about the ballroom.')) ?>" target="_blank" rel="noopener">Request a Quote</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= 03 · VIP ROOMS ================= -->
<section class="section section--ink1" id="vip">
  <div class="wrap">
    <div class="row align-items-center gx-4 gx-xxl-5 gy-5">
      <div class="col-lg-6">
        <div class="ph-stack">
          <div class="img-ph img-ph--wide">
            <img src="assets/img/vip-rooms/vip2.jpg" alt="VIP Room at Roemah Umara" width="1800" height="1199" loading="lazy">
          </div>
          <div class="img-ph img-ph--sq">
            <img src="assets/img/vip-rooms/vip2_1.jpg" alt="VIP Room at Roemah Umara" width="1800" height="1199" loading="lazy">
          </div>
          <div class="img-ph img-ph--sq">
            <img src="assets/img/vip-rooms/vip1.jpg" alt="VIP Room at Roemah Umara" width="1800" height="1199" loading="lazy">
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <span class="eyebrow">VIP Rooms</span>
        <h2 class="section-title">Private rooms for<br>intimate occasions</h2>
        <p class="muted">Two private rooms — small and large — for family dining, business lunches and private meetings, served by our restaurant kitchen.</p>

        <div class="row g-3 my-3">
          <?php foreach($vip_rooms as $v): ?>
            <div class="col-sm-6">
              <div class="card-lux">
                <h3><?= htmlspecialchars($v['name']) ?></h3>
                <p class="cap mb-1"><?= htmlspecialchars($v['capacity']) ?></p>
                <p class="muted mb-0"><?= htmlspecialchars($v['desc']) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="d-flex flex-wrap gap-2 mt-2">
          <a class="btn btn-gold" href="<?= htmlspecialchars(wa_link($site, 'Hello Roemah Umara, I would like to book a VIP room.')) ?>" target="_blank" rel="noopener">Book a VIP Room</a>
          <a class="btn btn-outline" href="acara.php#vip">See VIP Room Details</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= GALLERY TEASER ================= -->
<section class="section">
  <div class="wrap">
    <div class="center mb-4">
      <span class="eyebrow">Gallery</span>
      <h2 class="section-title mx-auto maxch">A glimpse of Roemah Umara</h2>
    </div>
    <div class="gallery-grid">
      <div class="img-ph">
        <img src="assets/img/gallery/PUL00721.JPG" alt="VIP Room at Roemah Umara" width="1800" height="1199" loading="lazy">
      </div>
      <div class="img-ph">
        <img src="assets/img/gallery/PUL00063.JPG" alt="VIP Room at Roemah Umara" width="1800" height="1199" loading="lazy">
      </div>
      <div class="img-ph">
        <img src="assets/img/gallery/PUL00695.JPG" alt="VIP Room at Roemah Umara" width="1800" height="1199" loading="lazy">
      </div>
      <div class="img-ph">
        <img src="assets/img/gallery/PUL00741.JPG" alt="VIP Room at Roemah Umara" width="1800" height="1199" loading="lazy">
      </div>
      <div class="img-ph">
        <img src="assets/img/gallery/PUL00763.JPG" alt="VIP Room at Roemah Umara" width="1800" height="1199" loading="lazy">
      </div>
      <div class="img-ph">
        <img src="assets/img/gallery/IMG_3426.JPG" alt="VIP Room at Roemah Umara" width="1800" height="1199" loading="lazy">
      </div>
    </div>
    <div class="center mt-4">
      <a class="btn btn-outline" href="galeri.php">View Full Gallery</a>
    </div>
  </div>
</section>

<!-- ================= LOCATION ================= -->
<section class="section section--ink1">
  <div class="wrap">
    <div class="row align-items-center g-4">
      <div class="col-lg-6">
        <span class="eyebrow">Location</span>
        <h2 class="section-title">Visit Us</h2>
        <p class="lead"><?= htmlspecialchars($site['address_full']) ?></p>
        <p class="muted mb-1">Opening hours: <?= htmlspecialchars($site['hours']) ?></p>
        <p class="muted">Phone / WhatsApp: <?= htmlspecialchars($site['phone']) ?></p>
        <div class="d-flex flex-wrap gap-2 mt-2">
          <a class="btn btn-gold" href="<?= htmlspecialchars(wa_link($site, 'Hello Roemah Umara, I would like to make a reservation.')) ?>" target="_blank" rel="noopener">Reserve via WhatsApp</a>
          <a class="btn btn-outline" href="<?= htmlspecialchars($site['maps_link']) ?>" target="_blank" rel="noopener">Get Directions</a>
        </div>
      </div>
      <div class="col-lg-6">
        <?php if($site['maps_embed']): ?>
          <iframe src="<?= htmlspecialchars($site['maps_embed']) ?>" width="100%" height="320" style="border:1px solid var(--line);border-radius:4px" loading="lazy"></iframe>
        <?php else: ?>
          <div class="ph"><b>Map placeholder:</b> paste the Google Maps embed URL in <code>includes/data.php → maps_embed</code>.</div>
          <div style="height:320px;display:flex;align-items:center;justify-content:center;background:var(--ink-2);border:1px solid var(--line);border-radius:4px;color:#5c5648;">Map will appear here</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__.'/includes/footer.php'; ?>
