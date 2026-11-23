<?php
require_once __DIR__ . '/data.php';
// Setiap halaman set: $page_title dan $active (nama file) sebelum include ini.
$page_title = $page_title ?? $site['name'];
$active     = $active ?? 'index.php';
$current    = basename($_SERVER['PHP_SELF'] ?? 'index.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($page_title) ?> — <?= htmlspecialchars($site['name']) ?></title>
  <meta name="description" content="Roemah Umara — Nusantara cuisine, ballroom & VIP rooms in Bintaro, South Jakarta.">

  <!-- Favicon -->
  <link rel="icon" href="favicon.ico" sizes="any">
  <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon/favicon-32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="assets/img/favicon/favicon-16.png">
  <link rel="icon" type="image/png" sizes="192x192" href="assets/img/favicon/favicon-192.png">
  <link rel="apple-touch-icon" sizes="180x180" href="assets/img/favicon/apple-touch-icon.png">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Google Fonts: Cinzel (display, matches the wordmark) + Jost (body) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
  <!-- CSS proyek -->
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top" id="mainNav">
  <div class="wrap w-100 d-flex flex-wrap align-items-center justify-content-between">
    <a class="navbar-brand" href="index.php">
      <img src="assets/img/logo-gold.png" alt="Roemah Umara">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Open menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navMenu">
      <ul class="navbar-nav align-items-lg-center">
        <?php foreach ($nav as $file => $label): ?>
          <li class="nav-item">
            <a class="nav-link <?= $current === $file ? 'active' : '' ?>" href="<?= $file ?>"><?= $label ?></a>
          </li>
        <?php endforeach; ?>
        <li class="nav-item nav-cta ms-lg-3">
          <a class="btn btn-gold" href="<?= htmlspecialchars(wa_link($site, 'Hello Roemah Umara, I would like to make a reservation.')) ?>" target="_blank" rel="noopener">Reserve</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
