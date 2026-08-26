<?php $page_title="Kontak & Reservasi"; $active="kontak.php"; include __DIR__.'/includes/header.php'; ?>

<div class="pagehead">
  <div class="wrap">
    <span class="eyebrow">Kontak</span>
    <h1>Reservasi &amp; Informasi</h1>
  </div>
</div>

<section class="section">
  <div class="wrap">
    <div class="row g-5">
      <!-- Info -->
      <div class="col-lg-5">
        <span class="eyebrow">Kunjungi</span>
        <h2 class="section-title">Roemah Umara</h2>
        <p class="lead mb-1"><?= htmlspecialchars($site['address_full']) ?></p>
        <p class="muted"><?= htmlspecialchars($site['address_area']) ?></p>
        <ul class="tick mt-3">
          <li><strong>Jam:</strong> <?= htmlspecialchars($site['hours']) ?></li>
          <li><strong>Telp:</strong> <?= htmlspecialchars($site['phone']) ?></li>
          <li><strong>Email:</strong> <?= htmlspecialchars($site['email']) ?></li>
        </ul>
        <div class="ph"><b>Belum diverifikasi:</b> alamat lengkap, jam, telepon, email, & link embed peta. Update di <code>includes/data.php</code>.</div>
        <div class="d-flex flex-wrap gap-2 mt-3">
          <a class="btn btn-gold" href="<?= htmlspecialchars(wa_link($site,'Halo Roemah Umara, saya ingin reservasi.')) ?>" target="_blank" rel="noopener">Chat WhatsApp</a>
          <a class="btn btn-outline" href="<?= htmlspecialchars($site['maps_link']) ?>" target="_blank" rel="noopener">Petunjuk Arah</a>
        </div>
      </div>

      <!-- Form -->
      <div class="col-lg-7">
        <div class="card-lux">
          <span class="eyebrow">Formulir</span>
          <h3>Kirim permintaan reservasi</h3>
          <p class="muted">Isi formulir — pesan akan tersusun otomatis dan dikirim via WhatsApp.</p>
          <form id="resvForm" class="row g-3 mt-1">
            <div class="col-md-6">
              <label class="form-label">Nama</label>
              <input class="form-control" name="nama" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">No. HP</label>
              <input class="form-control" name="hp" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Keperluan</label>
              <select class="form-select" name="keperluan">
                <option>Reservasi Meja</option>
                <option>Sewa Ballroom</option>
                <option>Sewa VIP Room</option>
                <option>Catering / Lainnya</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Tanggal</label>
              <input type="date" class="form-control" name="tanggal">
            </div>
            <div class="col-md-3">
              <label class="form-label">Jumlah Tamu</label>
              <input type="number" min="1" class="form-control" name="tamu" placeholder="pax">
            </div>
            <div class="col-12">
              <label class="form-label">Catatan</label>
              <textarea class="form-control" name="catatan" rows="3"></textarea>
            </div>
            <div class="col-12">
              <button type="submit" class="btn btn-gold btn-lg">Kirim via WhatsApp</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Peta -->
    <div class="mt-5">
      <?php if($site['maps_embed']): ?>
        <iframe src="<?= htmlspecialchars($site['maps_embed']) ?>" width="100%" height="380" style="border:1px solid var(--line);border-radius:4px" loading="lazy"></iframe>
      <?php else: ?>
        <div class="ph"><b>Placeholder peta:</b> Google Maps → Share → Embed a map → salin URL <code>src</code> → tempel ke <code>data.php → maps_embed</code>.</div>
        <div style="height:380px;display:flex;align-items:center;justify-content:center;background:var(--ink-2);border:1px solid var(--line);border-radius:4px;color:#5c5648">Peta akan tampil di sini</div>
      <?php endif; ?>
    </div>
  </div>
</section>

<script>
  // Susun pesan lalu buka WhatsApp (tanpa backend)
  const waBase = "https://wa.me/<?= htmlspecialchars($site['whatsapp']) ?>?text=";
  document.getElementById('resvForm').addEventListener('submit', function(e){
    e.preventDefault();
    const f = e.target;
    const msg =
      `Halo Roemah Umara, saya ingin reservasi.%0A`+
      `Nama: ${encodeURIComponent(f.nama.value)}%0A`+
      `No. HP: ${encodeURIComponent(f.hp.value)}%0A`+
      `Keperluan: ${encodeURIComponent(f.keperluan.value)}%0A`+
      `Tanggal: ${encodeURIComponent(f.tanggal.value)}%0A`+
      `Jumlah Tamu: ${encodeURIComponent(f.tamu.value)}%0A`+
      `Catatan: ${encodeURIComponent(f.catatan.value)}`;
    window.open(waBase + msg, '_blank');
  });
</script>

<?php include __DIR__.'/includes/footer.php'; ?>
