<?php $page_title="Ballroom & VIP Rooms"; $active="acara.php"; include __DIR__.'/includes/header.php'; ?>

<div class="pagehead">
  <div class="wrap">
    <span class="eyebrow">Event Spaces</span>
    <h1>Ballroom &amp; VIP Rooms</h1>
  </div>
</div>

<!-- ============ BALLROOM ============ -->
<section class="section" id="ballroom">
  <div class="wrap">
    <div class="row g-5 align-items-start">
      <div class="col-lg-5">
        <span class="eyebrow">Ballroom</span>
        <h2 class="section-title">4 Ballrooms,<br>1 Grand Space</h2>
        <p class="lead"><?= htmlspecialchars($ballroom['intro']) ?></p>
        <div class="mt-3">
          <?php foreach($ballroom['events'] as $e): ?><span class="pill"><?= htmlspecialchars($e) ?></span><?php endforeach; ?>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="row g-4">
          <?php foreach($ballroom['configs'] as $c): ?>
            <div class="col-sm-6">
              <div class="card-lux">
                <span class="pill"><?= htmlspecialchars($c['units']) ?></span>
                <h3 class="mt-2"><?= htmlspecialchars($c['name']) ?></h3>
                <p class="muted"><?= htmlspecialchars($c['desc']) ?></p>
                <p class="cap">Capacity: <?= htmlspecialchars($c['capacity']) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="card-lux mt-4">
          <span class="eyebrow">Supporting Facilities</span>
          <div class="ph"><b>Not final:</b> facilities & capacity are placeholders. Update in <code>includes/data.php → $ballroom</code>.</div>
          <ul class="tick mt-2 row">
            <?php foreach($ballroom['facilities'] as $f): ?>
              <li class="col-sm-6"><?= htmlspecialchars($f) ?></li>
            <?php endforeach; ?>
          </ul>
          <p class="muted mt-2 mb-0"><?= htmlspecialchars($ballroom['price_note']) ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ VIP ROOMS ============ -->
<section class="section section--paper" id="vip">
  <div class="wrap">
    <div class="center mb-5">
      <span class="eyebrow">Private Spaces</span>
      <h2 class="section-title mx-auto maxch">VIP Rooms</h2>
      <p class="mx-auto maxch">Two private rooms for more exclusive dining or meetings.</p>
    </div>

    <div class="row g-4 justify-content-center">
      <?php foreach($vip_rooms as $v): ?>
        <div class="col-md-5">
          <div class="card-lux" style="background:#fff;border-color:rgba(168,111,31,.25)">
            <h3 style="color:#2a2010"><?= htmlspecialchars($v['name']) ?></h3>
            <p style="color:#4a3f2c"><?= htmlspecialchars($v['desc']) ?></p>
            <p class="cap" style="color:var(--gold-deep)">Capacity: <?= htmlspecialchars($v['capacity']) ?></p>
            <ul class="tick" style="color:#4a3f2c">
              <?php foreach($v['facilities'] as $f): ?><li><?= htmlspecialchars($f) ?></li><?php endforeach; ?>
            </ul>
            <hr style="border-color:rgba(168,111,31,.2)">
            <p class="mb-1" style="color:#4a3f2c"><strong>Price:</strong> <?= htmlspecialchars($v['price']) ?></p>
            <div class="ph"><b>Price placeholder</b> — change in <code>data.php → $vip_rooms</code>.</div>
            <a class="btn btn-outline mt-2" href="<?= htmlspecialchars(wa_link($site, 'Hello, I would like to ask about the '.$v['name'])) ?>" target="_blank" rel="noopener">Check Availability</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ CTA ============ -->
<section class="section center">
  <div class="wrap">
    <h2 class="section-title mx-auto maxch">Let's plan your event</h2>
    <p class="lead mx-auto maxch">Our team will help tailor the space, capacity and package to your needs.</p>
    <a class="btn btn-gold btn-lg" href="<?= htmlspecialchars(wa_link($site, 'Hello Roemah Umara, I would like a quote for an event.')) ?>" target="_blank" rel="noopener">Request a Quote via WhatsApp</a>
  </div>
</section>

<?php include __DIR__.'/includes/footer.php'; ?>
