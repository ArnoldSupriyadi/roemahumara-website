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
            <a class="btn btn-wa w-100 justify-content-center mt-2" href="<?= htmlspecialchars(wa_link($site, 'Hello Roemah Umara, I would like to ask about the '.$v['name'].'.')) ?>" target="_blank" rel="noopener" aria-label="Contact us about the <?= htmlspecialchars($v['name']) ?> via WhatsApp">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15l-1.3 4.7 4.8-1.3A10 10 0 1 0 12 2Zm5.8 14.2c-.2.7-1.4 1.3-2 1.4-.5.1-1.2.1-1.9-.1-.4-.1-1-.3-1.8-.6-3-1.3-5-4.4-5.1-4.6-.2-.2-1.3-1.7-1.3-3.2s.8-2.3 1-2.6c.3-.3.6-.4.8-.4h.6c.2 0 .4 0 .7.5.2.6.8 2 .9 2.1.1.1.1.3 0 .5-.1.2-.2.4-.3.5l-.4.5c-.1.1-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.4 2.4 1.5.3.1.5.1.6-.1.2-.2.7-.8.9-1.1.2-.3.4-.2.6-.1.2.1 1.5.7 1.7.9.3.1.4.2.5.3.1.2.1.7-.1 1.3Z"/></svg>
              Contact Us via WhatsApp
            </a>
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
