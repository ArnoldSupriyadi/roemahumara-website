<footer class="footer">
  <div class="wrap">
    <div class="row g-4">
      <div class="col-lg-4">
        <img src="assets/img/logo-gold.png" alt="Roemah Umara">
        <p class="muted maxch"><?= htmlspecialchars($site['tagline']) ?>. Part of <?= htmlspecialchars($site['group']) ?>.</p>
      </div>
      <div class="col-6 col-lg-3">
        <h5>Explore</h5>
        <?php foreach ($nav as $file => $label): ?>
          <div><a href="<?= $file ?>"><?= $label ?></a></div>
        <?php endforeach; ?>
      </div>
      <div class="col-6 col-lg-5">
        <h5>Visit & Contact</h5>
        <p class="mb-1"><?= htmlspecialchars($site['address_full']) ?></p>
        <p class="mb-1"><a href="<?= htmlspecialchars($site['maps_link']) ?>" target="_blank" rel="noopener">View on Google Maps →</a></p>
        <p class="mb-1">Phone: <?= htmlspecialchars($site['phone']) ?></p>
        <p class="mb-1">Hours: <?= htmlspecialchars($site['hours']) ?></p>
        <div class="mt-2">
          <?php if($site['instagram']): ?><a class="me-3" href="<?= $site['instagram'] ?>" target="_blank" rel="noopener">Instagram</a><?php endif; ?>
          <?php if($site['facebook']): ?><a class="me-3" href="<?= $site['facebook'] ?>" target="_blank" rel="noopener">Facebook</a><?php endif; ?>
          <?php if($site['tiktok']): ?><a href="<?= $site['tiktok'] ?>" target="_blank" rel="noopener">TikTok</a><?php endif; ?>
        </div>
      </div>
    </div>
    <div class="copy d-flex flex-wrap justify-content-between gap-2">
      <span>© <?= date('Y') ?> <?= htmlspecialchars($site['name']) ?>. All rights reserved.</span>
      <span>Bintaro, South Jakarta</span>
    </div>
  </div>
</footer>

<!-- Tombol WhatsApp mengambang (semua halaman) -->
<a class="wa-float" href="<?= htmlspecialchars(wa_link($site, 'Hello Roemah Umara, I would like to ask / make a reservation.')) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
  <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15l-1.3 4.7 4.8-1.3A10 10 0 1 0 12 2Zm5.8 14.2c-.2.7-1.4 1.3-2 1.4-.5.1-1.2.1-1.9-.1-.4-.1-1-.3-1.8-.6-3-1.3-5-4.4-5.1-4.6-.2-.2-1.3-1.7-1.3-3.2s.8-2.3 1-2.6c.3-.3.6-.4.8-.4h.6c.2 0 .4 0 .7.5.2.6.8 2 .9 2.1.1.1.1.3 0 .5-.1.2-.2.4-.3.5l-.4.5c-.1.1-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.4 2.4 1.5.3.1.5.1.6-.1.2-.2.7-.8.9-1.1.2-.3.4-.2.6-.1.2.1 1.5.7 1.7.9.3.1.4.2.5.3.1.2.1.7-.1 1.3Z"/></svg>
  <span class="lbl">WhatsApp</span>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Navbar solid saat scroll
  const nav = document.getElementById('mainNav');
  const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 40);
  window.addEventListener('scroll', onScroll); onScroll();

  // Mobile menu: solid background while open, close after a link is tapped
  const menu = document.getElementById('navMenu');
  menu.addEventListener('show.bs.collapse', () => nav.classList.add('menu-open'));
  menu.addEventListener('hidden.bs.collapse', () => nav.classList.remove('menu-open'));
  menu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
    if (menu.classList.contains('show')) bootstrap.Collapse.getOrCreateInstance(menu).hide();
  }));
</script>
</body>
</html>
