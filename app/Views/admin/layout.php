<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= esc($title ?? 'Admin') ?> — Kusuma Agro Industri</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/admin/css/admin.css') ?>">
<?php
/**
 * Mode "embed": dipakai kalau halaman ini dibuka lewat <iframe> dari
 * dashboard lain (mis. panel "Kusuma ID" yang membungkus admin CI4 ini
 * di dalam iframe-nya sendiri, lengkap dengan sidebar tema Agrowisata).
 * Kalau dipakai apa adanya, sidebar+topbar di sini bakal tampil DOBEL
 * bareng sidebar punya pembungkusnya ("numpuk"). Jadi kalau ?embed=1,
 * sidebar & topbar punya file ini disembunyikan -- cukup konten section
 * yang tampil, karena navigasi sudah disediakan si pembungkus.
 * Dibuka langsung (bukan lewat iframe) tetap tampil lengkap seperti biasa.
 */
$__embed = service('request')->getGet('embed') === '1';
?>
</head>
<body class="<?= $__embed ? 'is-embed' : '' ?>">

<div class="admin-wrap">
  <?php if (! $__embed): ?>
  <aside class="admin-sidebar">
    <div class="sidebar-brand">
      <i class="bi bi-flower2"></i> Kusuma Industri
    </div>
    <div class="sidebar-brand-subtitle">Admin Management</div>
    <nav class="sidebar-nav">
      <a href="<?= base_url('admin/hero') ?>" class="<?= uri_string() === 'admin/hero' ? 'active' : '' ?>"><i class="bi bi-images"></i> Hero Slide</a>
      <a href="<?= base_url('admin/keunggulan') ?>" class="<?= uri_string() === 'admin/keunggulan' ? 'active' : '' ?>"><i class="bi bi-stars"></i> Keunggulan</a>
      <a href="<?= base_url('admin/sejarah') ?>" class="<?= uri_string() === 'admin/sejarah' ? 'active' : '' ?>"><i class="bi bi-clock-history"></i> Sejarah</a>
      <a href="<?= base_url('admin/produk') ?>" class="<?= uri_string() === 'admin/produk' ? 'active' : '' ?>"><i class="bi bi-box-seam"></i> Produk</a>
      <a href="<?= base_url('admin/cabang') ?>" class="<?= uri_string() === 'admin/cabang' ? 'active' : '' ?>"><i class="bi bi-geo-alt"></i> Cabang</a>
      <a href="<?= base_url('admin/marketplace') ?>" class="<?= uri_string() === 'admin/marketplace' ? 'active' : '' ?>"><i class="bi bi-shop"></i> Marketplace</a>
      <a href="<?= base_url('admin/galeri') ?>" class="<?= uri_string() === 'admin/galeri' ? 'active' : '' ?>"><i class="bi bi-image"></i> Galeri</a>
      <a href="<?= base_url('admin/awards') ?>" class="<?= uri_string() === 'admin/awards' ? 'active' : '' ?>"><i class="bi bi-trophy"></i> Awards</a>
      <a href="<?= base_url('admin/pengaturan') ?>" class="<?= uri_string() === 'admin/pengaturan' ? 'active' : '' ?>"><i class="bi bi-gear"></i> Pengaturan</a>
      <div class="sidebar-divider"></div>
      <a href="<?= base_url('/') ?>" target="_blank"><i class="bi bi-box-arrow-up-right"></i> Lihat Website</a>
    </nav>
  </aside>
  <?php endif; ?>

  <main class="admin-main">
    <?php if (! $__embed): ?>
    <header class="admin-topbar">
      <h1><?= esc($title ?? '') ?></h1>
    </header>
    <?php endif; ?>
    <div class="admin-content">
      <?= $this->renderSection('content') ?>
    </div>
  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= base_url('assets/admin/js/admin.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
