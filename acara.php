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

    <div class="ballroom-intro">
      <div>
        <span class="eyebrow">Ballroom</span>
        <h2 class="section-title mb-0">4 Ballrooms,<br>1 Grand Space</h2>
      </div>
      <div>
        <p class="lead"><?= htmlspecialchars($ballroom['intro']) ?></p>
        <div>
          <?php foreach($ballroom['events'] as $e): ?><span class="pill"><?= htmlspecialchars($e) ?></span><?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="ballroom-grid">
      <?php foreach($ballroom['photos'] as $p):
        $src   = 'assets/img/ballroom/web/'.$p['file'];
        $large = strpos($p['layout'], 'feature') === 0;
      ?>
        <a class="img-ph<?= $p['layout'] ? ' ballroom-grid__'.htmlspecialchars($p['layout']) : '' ?>" href="<?= htmlspecialchars($src) ?>-full.webp" data-lightbox aria-label="View photo: <?= htmlspecialchars($p['alt']) ?>">
          <img src="<?= htmlspecialchars($src) ?>-1280.webp"
               srcset="<?= htmlspecialchars($src) ?>-640.webp 640w, <?= htmlspecialchars($src) ?>-1280.webp 1280w"
               sizes="<?= $large ? '(max-width: 991.98px) 100vw, 600px' : '(max-width: 991.98px) 50vw, 300px' ?>"
               alt="<?= htmlspecialchars($p['alt']) ?>" width="<?= (int)$p['w'] ?>" height="<?= (int)$p['h'] ?>" loading="lazy">
        </a>
      <?php endforeach; ?>
    </div>

    <div class="ballroom-panel">
      <div class="ballroom-panel__col">
        <?php foreach($ballroom['configs'] as $c): ?>
          <span class="eyebrow"><?= htmlspecialchars($c['units']) ?></span>
          <h3><?= htmlspecialchars($c['name']) ?></h3>
          <p class="muted mb-0"><?= htmlspecialchars($c['desc']) ?></p>
        <?php endforeach; ?>
      </div>
      <div class="ballroom-panel__col">
        <span class="eyebrow">Supporting Facilities</span>
        <ul class="tick ballroom-panel__list">
          <?php foreach($ballroom['facilities'] as $f): ?>
            <li><?= htmlspecialchars($f) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <p class="ballroom-panel__note muted"><?= htmlspecialchars($ballroom['price_note']) ?></p>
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

<script src="assets/js/lightbox.js" defer></script>
<?php include __DIR__.'/includes/footer.php'; ?>
