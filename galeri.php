<?php
$page_title="Gallery"; $active="galeri.php"; include __DIR__.'/includes/header.php';

/* Gallery photos — add/remove entries here (files in assets/img/gallery/). */
$gallery = [
  ['src'=>'assets/img/gallery/PUL00721.JPG', 'alt'=>'Roemah Umara'],
  ['src'=>'assets/img/gallery/PUL00063.JPG', 'alt'=>'Roemah Umara'],
  ['src'=>'assets/img/gallery/PUL00695.JPG', 'alt'=>'Roemah Umara'],
  ['src'=>'assets/img/gallery/PUL00741.JPG', 'alt'=>'Roemah Umara'],
  ['src'=>'assets/img/gallery/PUL00763.JPG', 'alt'=>'Roemah Umara'],
  ['src'=>'assets/img/gallery/IMG_3426.JPG', 'alt'=>'Roemah Umara'],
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
    <div class="gallery-grid">
      <?php foreach($gallery as $i => $g): ?>
        <div class="img-ph">
          <img src="<?= htmlspecialchars($g['src']) ?>" alt="<?= htmlspecialchars($g['alt'].' — photo '.($i+1)) ?>" width="1800" height="1199" loading="lazy">
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__.'/includes/footer.php'; ?>
