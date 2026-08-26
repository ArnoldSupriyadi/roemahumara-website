<?php
$page_title="Gallery"; $active="galeri.php"; include __DIR__.'/includes/header.php';

/* Replace with real photo paths, e.g. 'assets/img/gallery/1.jpg'.
   If 'src' is empty (''), the cell shows a placeholder. */
$gallery = [
  ['label'=>'Interior','src'=>''],
  ['label'=>'Signature Dish','src'=>''],
  ['label'=>'Ballroom','src'=>''],
  ['label'=>'VIP Room','src'=>''],
  ['label'=>'Event Atmosphere','src'=>''],
  ['label'=>'Details','src'=>''],
];
?>

<div class="pagehead">
  <div class="wrap">
    <span class="eyebrow">Gallery</span>
    <h1>Moments at Roemah Umara</h1>
  </div>
</div>

<section class="section">
  <div class="wrap">
    <div class="ph mx-auto mb-4" style="max-width:640px"><b>Gallery placeholder:</b> replace the <code>$gallery</code> array at the top of <code>galeri.php</code> with real photo paths. 4:3 ratio, uniform size recommended.</div>
    <div class="gallery-grid">
      <?php foreach($gallery as $g): ?>
        <?php if(!empty($g['src'])): ?>
          <img class="cell" style="object-fit:cover" src="<?= htmlspecialchars($g['src']) ?>" alt="<?= htmlspecialchars($g['label']) ?>">
        <?php else: ?>
          <div class="cell"><?= htmlspecialchars($g['label']) ?></div>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__.'/includes/footer.php'; ?>
