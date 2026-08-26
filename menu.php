<?php $page_title="Menu"; $active="menu.php"; include __DIR__.'/includes/header.php'; ?>

<div class="pagehead">
  <div class="wrap">
    <span class="eyebrow">Our Dishes</span>
    <h1>Menu</h1>
  </div>
</div>

<section class="section">
  <div class="wrap">
    <div class="center mb-5">
      <p class="lead mx-auto maxch"><?= htmlspecialchars($menu_note) ?></p>
      <?php if($menu_pdf): ?>
        <a class="btn btn-gold" href="<?= htmlspecialchars($menu_pdf) ?>" target="_blank" rel="noopener">Download Menu (PDF)</a>
      <?php else: ?>
        <div class="ph mx-auto" style="max-width:520px"><b>Menu placeholder:</b> fill real items in <code>includes/data.php → $menu_preview</code>, or add a PDF and set <code>$menu_pdf</code>.</div>
      <?php endif; ?>
    </div>

    <div class="row g-4">
      <?php foreach($menu_preview as $cat => $items): ?>
        <div class="col-md-6">
          <div class="card-lux">
            <span class="eyebrow"><?= htmlspecialchars($cat) ?></span>
            <ul class="tick mt-2">
              <?php foreach($items as $it): ?><li><?= htmlspecialchars($it) ?></li><?php endforeach; ?>
            </ul>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--paper center">
  <div class="wrap">
    <h2 class="section-title mx-auto maxch">Catering for an event?</h2>
    <p class="mx-auto maxch">We cater for the ballroom and VIP rooms.</p>
    <a class="btn btn-outline" href="acara.php">See Event Spaces</a>
  </div>
</section>

<?php include __DIR__.'/includes/footer.php'; ?>
