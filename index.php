<?php $page_title="Home"; $active="index.php"; include __DIR__.'/includes/header.php'; ?>

<!-- ================= HERO ================= -->
<header class="hero">
  <img class="hero__mark" src="assets/img/logo-gold.png" alt="">
  <div class="wrap">
    <div class="hero__content">
      <span class="eyebrow">Bintaro · South Jakarta</span>
      <h1>Roemah<br>Umara</h1>
      <p class="lead maxch">A home for Nusantara flavours — a gathering place for family, and a setting for your most important occasions.</p>
      <div class="hero__cta">
        <a class="btn btn-gold btn-lg" href="<?= htmlspecialchars(wa_link($site, 'Hello Roemah Umara, I would like to make a reservation.')) ?>" target="_blank" rel="noopener">Reserve via WhatsApp</a>
        <a class="btn btn-outline btn-lg" href="acara.php">Ballroom & VIP Rooms</a>
      </div>
    </div>
  </div>
</header>

<!-- ================= INTRO ================= -->
<section class="section">
  <div class="wrap center">
    <span class="eyebrow">Welcome</span>
    <h2 class="section-title mx-auto maxch">Traditional cuisine, in a setting to remember</h2>
    <p class="lead mx-auto maxch">Roemah Umara serves authentic Indonesian dishes across a three-storey building in Bintaro — complete with a ballroom and VIP rooms for every important moment.</p>
    <div class="divider mt-4">
      <span class="line"></span>
      <svg viewBox="0 0 60 24" fill="none"><path d="M6 18c6 0 6-10 14-10s8 10 14 10 6-12 14-12" stroke-width="1.6" stroke-linecap="round"/></svg>
      <span class="line rev"></span>
    </div>
  </div>
</section>

<!-- ================= THREE PILLARS ================= -->
<section class="section section--ink1">
  <div class="wrap">
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card-lux">
          <span class="eyebrow">01</span>
          <h3>Dine In</h3>
          <p class="muted">Signature Nusantara dishes for everyday family meals or special occasions.</p>
          <a href="menu.php">View Menu →</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card-lux">
          <span class="eyebrow">02</span>
          <h3>Ballroom</h3>
          <p class="muted">Four ballrooms that combine into one grand ballroom for weddings, gatherings and seminars.</p>
          <a href="acara.php#ballroom">Learn More →</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card-lux">
          <span class="eyebrow">03</span>
          <h3>VIP Rooms</h3>
          <p class="muted">Two private rooms — small and large — for more intimate occasions.</p>
          <a href="acara.php#vip">Learn More →</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= DINING HIGHLIGHT ================= -->
<section class="section section--paper">
  <div class="wrap">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <span class="eyebrow">Our Kitchen</span>
        <h2 class="section-title">Flavours rooted<br>in tradition</h2>
        <p>Every dish is prepared with quality ingredients and authentic Indonesian recipes — perfect for lunch, family dinners, or large events.</p>
        <a class="btn btn-outline" href="menu.php">Explore the Menu</a>
      </div>
      <div class="col-lg-6">
        <div class="ph"><b>Photo placeholder:</b> replace with interior / signature dish photos (4:3 ratio).</div>
        <div class="gallery-grid" style="grid-template-columns:repeat(2,1fr);">
          <div class="cell">Photo 1</div>
          <div class="cell">Photo 2</div>
          <div class="cell">Photo 3</div>
          <div class="cell">Photo 4</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= EVENTS CTA ================= -->
<section class="section">
  <div class="wrap center">
    <span class="eyebrow">Plan Your Event</span>
    <h2 class="section-title mx-auto maxch">From small meetings to grand celebrations</h2>
    <div class="mb-4">
      <?php foreach($ballroom['events'] as $e): ?><span class="pill"><?= htmlspecialchars($e) ?></span><?php endforeach; ?>
    </div>
    <a class="btn btn-gold btn-lg" href="acara.php">See Ballroom & VIP Rooms</a>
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
