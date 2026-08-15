<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= esc($title) ?></title>
<meta name="description" content="<?= esc($company['deskripsi']) ?>">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

<!-- ============================= NAVBAR ============================= -->
<header class="navbar">
  <div class="container">
    <a href="#home" class="brand">
      <img src="<?= base_url('assets/img/logo-kusuma-agro.png') ?>" alt="Logo Kusuma Agro">
      Kusuma Agro Industri
    </a>
    <nav class="nav-links">
      <a href="#home">Home</a>
      <a href="#tentang">Tentang</a>
      <a href="#sejarah">Sejarah</a>
      <a href="#produk">Produk</a>
      <a href="#cabang">Cabang</a>
      <a href="#toko">Toko Online</a>
      <a href="#galeri">Galeri</a>
      <a href="#kontak">Kontak</a>
    </nav>
    <div class="nav-right">
      <a href="#kontak" class="btn btn--dark" style="padding:10px 20px;font-size:13.5px;">Hubungi Kami</a>
      <button class="nav-toggle" aria-label="Buka menu"><span></span><span></span><span></span></button>
    </div>
  </div>
</header>

<!-- ============================= HERO ============================= -->
<section id="home" class="hero-wrap">
  <div class="hero">
    <?php foreach ($hero as $i => $slide): ?>
      <div class="hero-slide <?= $i === 0 ? 'is-active' : '' ?>" style="background-image:url('<?= esc($slide['gambar'], 'attr') ?>')"></div>
    <?php endforeach; ?>

    <div class="hero-content">
      <h1><?= esc($company['brand']) ?></h1>
      <p><?= esc($company['tagline']) ?></p>
      <a href="#produk" class="btn btn--white">Lihat Produk Kami</a>
    </div>

    <div class="hero-controls">
      <button class="round-btn" data-hero="prev" aria-label="Sebelumnya"><?= icon('chevron-left') ?></button>
      <button class="round-btn" data-hero="next" aria-label="Selanjutnya"><?= icon('chevron-right') ?></button>
    </div>
    <div class="hero-scroll">Scroll</div>
  </div>
</section>

<!-- ============================= STAT STRIP (gabung ke Home) ============================= -->
<div class="hero-stats">
  <div class="container">
    <?php foreach ($company['statistik'] as $s): ?>
      <div class="stat">
        <div class="num"><?= esc($s['angka']) ?></div>
        <div class="label"><?= esc($s['label']) ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- ============================= TENTANG / COMPANY PROFILE ============================= -->
<section class="section" id="tentang">
  <div class="container">
    <div class="sejarah-grid">
      <div>
        <h2>Tentang <?= esc($company['brand']) ?></h2>
        <p><?= esc($company['deskripsi']) ?></p>
        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:6px;">
          <span style="font-size:12px;font-weight:600;color:var(--green-700);background:var(--green-50);border:1px solid var(--line);padding:6px 14px;border-radius:999px;">HALAL</span>
          <span style="font-size:12px;font-weight:600;color:var(--green-700);background:var(--green-50);border:1px solid var(--line);padding:6px 14px;border-radius:999px;">HEALTHY</span>
          <span style="font-size:12px;font-weight:600;color:var(--green-700);background:var(--green-50);border:1px solid var(--line);padding:6px 14px;border-radius:999px;">HIGIENIS</span>
        </div>
      </div>
      <img src="<?= base_url('Upload/tentang/pabrik.jpg') ?>" alt="Pabrik Kusuma Agro Industri">
    </div>
  </div>
</section>

<!-- ============================= SEJARAH — side by side ============================= -->
<section class="section section--cream" id="sejarah">
  <div class="container">
    <div class="sejarah-grid">
      <div class="sejarah-list">
        <h2 style="margin-bottom:24px;">Sejarah Singkat Perusahaan</h2>
        <?php foreach ($sejarah as $s): ?>
          <div class="row">
            <span class="tahun"><?= esc($s['tahun']) ?></span>
            <div class="teks"><p><?= esc($s['teks']) ?></p></div>
          </div>
        <?php endforeach; ?>
      </div>
      <img src="<?= base_url('Upload/galeri/produksi.jpg') ?>" alt="Sejarah Kusuma Agro Industri">
    </div>
  </div>
</section>

<!-- ============================= KENAPA MEMILIH KUSUMA (values row) ============================= -->
<section class="section">
  <div class="container">
    <div class="section-head center">
      <h2>Kenapa Memilih Kusuma</h2>
    </div>
    <div class="values-row">
      <?php foreach ($keunggulan as $k): ?>
        <div class="value-item">
          <div class="circle"><?= icon($k['icon']) ?></div>
          <h4><?= esc($k['judul']) ?></h4>
          <p><?= esc($k['teks']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================= PRODUK — slider gerak sendiri + caption & harga ikut geser ============================= -->
<section class="section section--cream" id="produk">
  <div class="container">
    <div class="section-head">
      <h2>Aneka Olahan Buah Siiplah</h2>
      <p>Foto varian bergerak otomatis — nama, ukuran, dan harga ikut berganti mengikuti fotonya.</p>
    </div>

    <div class="produk-grid">
      <?php foreach ($produk as $p): ?>
        <div class="produk-card">
          <div class="produk-slider">
            <div class="produk-slider-viewport">
              <span class="produk-kategori"><?= esc($p['kategori']) ?></span>
              <div class="produk-slider-track">
                <?php foreach ($p['varian'] as $v): ?>
                  <div class="produk-slide">
                    <img src="<?= esc($v['gambar'], 'attr') ?>" alt="<?= esc($p['nama'] . ' varian ' . $v['nama']) ?>">
                  </div>
                <?php endforeach; ?>
              </div>
              <?php if (count($p['varian']) > 1): ?>
              <div class="produk-dots-overlay">
                <?php foreach ($p['varian'] as $i => $v): ?>
                  <button type="button" class="<?= $i === 0 ? 'is-active' : '' ?>" aria-label="Varian <?= esc($v['nama']) ?>"></button>
                <?php endforeach; ?>
              </div>
              <?php endif; ?>
            </div>

            <div class="produk-caption-track">
              <?php foreach ($p['varian'] as $v): ?>
                <div class="produk-caption">
                  <div class="info">
                    <h3><?= esc($p['nama']) ?> — <?= esc($v['nama']) ?></h3>
                    <span class="ukuran"><?= esc($v['ukuran']) ?> &middot; <?= esc($p['kemasan']) ?></span>
                  </div>
                  <div class="harga-cta">
                    <span class="harga"><?= esc($p['harga']) ?></span>
                    <a class="round-btn-sm" href="https://wa.me/<?= esc($kontak['whatsapp'], 'attr') ?>?text=<?= rawurlencode('Halo, saya mau tanya-tanya soal ' . $p['nama'] . ' varian ' . $v['nama']) ?>" target="_blank" rel="noopener" aria-label="Tanya produk ini">
                      <?= icon('arrow-right') ?>
                    </a>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================= CABANG + TELEPON ============================= -->
<section class="section" id="cabang">
  <div class="container">
    <div class="section-head">
      <h2>Cabang &amp; Distributor</h2>
      <p>Hubungi cabang terdekat untuk informasi produk dan pemesanan.</p>
    </div>
    <div class="cabang-grid">
      <?php foreach ($cabang as $c): ?>
        <div class="cabang-card">
          <h4><?= esc($c['nama']) ?></h4>
          <p class="alamat"><?= esc($c['alamat']) ?></p>
          <a class="telp" href="tel:<?= esc($c['telepon'], 'attr') ?>"><?= icon('phone') ?> <?= esc($c['telepon']) ?></a>
          <span class="pic">PIC: <?= esc($c['pic']) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================= TOKO ONLINE — marketplace + alamat store asli ============================= -->
<section class="section section--cream" id="toko">
  <div class="container">
    <div class="section-head">
      <h2>Toko Resmi &amp; Store Kami</h2>
      <p>Beli produk Kusuma lewat marketplace favoritmu, atau langsung datang ke store kami.</p>
    </div>

    <div class="toko-grid">
      <div class="marketplace-grid">
        <?php foreach ($toko['marketplace'] as $m): ?>
          <a class="marketplace-card" href="<?= esc($m['url'], 'attr') ?>" target="_blank" rel="noopener">
            <div class="ico"><?= icon($m['icon']) ?></div>
            <div>
              <div class="nama"><?= esc($m['nama']) ?></div>
              <div class="sub">Kunjungi toko resmi</div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>

      <div class="store-address-card">
        <h3><?= esc($toko['store']['nama']) ?></h3>
        <ul>
          <li>
            <div class="ico"><?= icon('map-pin') ?></div>
            <p><?= esc($toko['store']['alamat']) ?></p>
          </li>
          <li>
            <div class="ico"><?= icon('clock') ?></div>
            <p><?= esc($toko['store']['jam']) ?></p>
          </li>
          <li>
            <div class="ico"><?= icon('phone') ?></div>
            <p><?= esc($toko['store']['telepon']) ?></p>
          </li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- ============================= GALERI — "My Visual Diary" style ============================= -->
<section class="section" id="galeri">
  <div class="container">
    <div class="galeri-frame">
      <div class="section-head center">
        <h2>Galeri Kusuma</h2>
        <p>Cerita di balik kebun, dapur produksi, hingga produk sampai ke tangan Anda.</p>
      </div>

      <div class="galeri-stack-wrap">
        <div class="galeri-stack">
          <?php foreach ($galeri as $g): ?>
            <div class="galeri-stack-item" data-kategori="<?= esc($g['kategori'], 'attr') ?>">
              <img src="<?= esc($g['gambar'], 'attr') ?>" alt="<?= esc($g['judul']) ?>">
              <span><?= esc($g['judul']) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="galeri-controls">
        <button type="button" data-galeri="prev" aria-label="Sebelumnya"><?= icon('chevron-left') ?></button>
        <button type="button" data-galeri="next" aria-label="Selanjutnya"><?= icon('chevron-right') ?></button>
      </div>
    </div>
  </div>
</section>

<!-- ============================= KONTAK ============================= -->
<section class="section" id="kontak">
  <div class="container">
    <div class="section-head">
      <h2>Hubungi Kami</h2>
    </div>
    <div class="kontak-grid">
      <ul class="kontak-info">
        <li>
          <div class="ico"><?= icon('map-pin') ?></div>
          <div>
            <h4>Alamat Kantor Pusat</h4>
            <p><?= esc($kontak['alamat']) ?></p>
          </div>
        </li>
        <li>
          <div class="ico"><?= icon('phone') ?></div>
          <div>
            <h4>Call Center (Bebas Pulsa)</h4>
            <p><?= esc($kontak['telepon_free']) ?></p>
          </div>
        </li>
        <li>
          <div class="ico"><?= icon('instagram') ?></div>
          <div>
            <h4>Instagram</h4>
            <?php foreach ($kontak['instagram'] as $ig): ?>
              <p><a href="<?= esc($ig['url'], 'attr') ?>" target="_blank" rel="noopener" style="color:var(--green-700);font-weight:600;"><?= esc($ig['handle']) ?></a></p>
            <?php endforeach; ?>
          </div>
        </li>
      </ul>

      <div class="kontak-map">
        <iframe
          src="https://www.google.com/maps?q=<?= rawurlencode($kontak['maps_query']) ?>&output=embed"
          loading="lazy"
          allowfullscreen></iframe>
      </div>
    </div>
  </div>
</section>

<!-- ============================= AWARDS — menu/section terakhir sebelum footer ============================= -->
<section class="section section--awards" id="awards">
  <div class="container">
    <div class="section-head">
      <h2>Awards</h2>
    </div>
    <?php foreach ($awards as $a): ?>
      <div class="award-card">
        <img src="<?= esc($a['gambar'], 'attr') ?>" alt="<?= esc($a['judul']) ?>">
        <div>
          <h3><?= esc($a['judul']) ?></h3>
          <p><?= esc($a['teks']) ?></p>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ============================= FOOTER ============================= -->
<footer class="footer">
  <div class="container">
    <div class="brand">
      <img src="<?= base_url('assets/img/logo-kusuma-agro.png') ?>" alt="Logo Kusuma Agro" style="height:30px;">
      Kusuma Agro Industri
    </div>
    <div class="footer-social">
      <?php foreach ($kontak['instagram'] as $ig): ?>
        <a href="<?= esc($ig['url'], 'attr') ?>" target="_blank" rel="noopener" aria-label="Instagram"><?= icon('instagram') ?></a>
      <?php endforeach; ?>
      <?php foreach ($toko['marketplace'] as $m): ?>
        <a href="<?= esc($m['url'], 'attr') ?>" target="_blank" rel="noopener" aria-label="<?= esc($m['nama'], 'attr') ?>"><?= icon($m['icon']) ?></a>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="container" style="margin-top:18px;">
    <small>&copy; <?= date('Y') ?> PT. Mannasatria Kusumajaya Perkasa — Kusuma Agro Industri. All rights reserved.</small>
  </div>
</footer>

<!-- ============================= WHATSAPP FLOATING BUTTON ============================= -->
<a class="wa-float"
   href="https://wa.me/<?= esc($kontak['whatsapp'], 'attr') ?>?text=Halo%20Kusuma%20Agro%20Industri%2C%20saya%20ingin%20bertanya%20tentang%20produk"
   target="_blank" rel="noopener" aria-label="Chat WhatsApp">
  <?= icon('whatsapp') ?>
</a>

<script src="<?= base_url('assets/js/main.js') ?>"></script>
</body>
</html>
