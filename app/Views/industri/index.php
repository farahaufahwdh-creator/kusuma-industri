<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title) ?></title>
  <meta name="description" content="<?= esc($company['deskripsi']) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;1,9..144,500;1,9..144,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body>
  <header class="navbar">
    <div class="container">

      <a href="#home" class="brand">
        <img src="<?= base_url('assets/logo1.png') ?>" class="logo"> </a>

      <nav class="nav-links">
        <a href="#home">Home</a>
        <a href="#tentang">About</a>
        <a href="#produk">Produk</a>
        <a href="#toko">Outlet</a>
        <a href="#cabang">Branch</a>

        <a href="#kontak">Contact</a>
      </nav>

      <div class="nav-right">
        <button class="nav-toggle" aria-label="Buka menu">
          <span></span>
          <span></span>
          <span></span>
        </button>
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
        <div class="cta-row">
          <a href="#produk" class="btn btn--white">Lihat Produk</a>
          <a href="#sejarah" class="btn--play">
            <span class="circle"><?= icon('play') ?></span>
            Kenali Kusuma<br>Lebih Dekat
          </a>
        </div>
      </div>

      <div class="hero-controls">
        <button class="round-btn" data-hero="prev" aria-label="Sebelumnya"><?= icon('chevron-left') ?></button>
        <button class="round-btn" data-hero="next" aria-label="Selanjutnya"><?= icon('chevron-right') ?></button>
      </div>
    </div>

    <div class="hero-stats">
      <div class="row">
        <?php foreach ($company['statistik'] as $s): ?>
          <div class="stat">
            <div class="num"><?= esc($s['angka']) ?></div>
            <div class="label"><?= esc($s['label']) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section" id="tentang">
    <div class="container">
      <div class="section-head center">
        <h2><?= esc($heading['tentang']['judul'] ?? 'Selamat Datang di Website Resmi Kusuma Agro Industri') ?></h2>
        <p><?= esc($heading['tentang']['subjudul'] ?? 'Perusahaan kami memproduksi produk yang memiliki banyak kelebihan dibanding produk lain.') ?></p>
      </div>
      <div class="values-row" style="display:grid;grid-template-columns:repeat(4,1fr);gap:28px;">
        <?php foreach ($keunggulanUtama as $poin): ?>
          <div class="why-item" style="text-align:center;">
            <div class="ico" style="margin:0 auto 14px;"><?= icon($poin['icon']) ?></div>
            <h4><?= esc($poin['judul']) ?></h4>
            <p><?= esc($poin['teks']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="section-head center">
        <h2><?= esc($heading['kenapa']['judul'] ?? 'Kenapa Pilih Kusuma?') ?></h2>
        <?php if (!empty($heading['kenapa']['subjudul'])): ?><p><?= esc($heading['kenapa']['subjudul']) ?></p><?php endif; ?>
      </div>
      <div class="why-grid">
        <div class="why-col">
          <?php foreach (array_slice($kenapa, 0, 2) as $k): ?>
            <div class="why-item">
              <div class="ico"><?= icon($k['icon']) ?></div>
              <h4><?= esc($k['judul']) ?></h4>
              <p><?= esc($k['teks']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="why-image">
          <img src="<?= esc(base_url($pengaturan['kenapa_gambar'] ?? 'Upload/tentang/produk-tengah.jpg'), 'attr') ?>" alt="Produk Kusuma Agro Industri">
        </div>
        <div class="why-col">
          <?php foreach (array_slice($kenapa, 2, 2) as $k): ?>
            <div class="why-item">
              <div class="ico"><?= icon($k['icon']) ?></div>
              <h4><?= esc($k['judul']) ?></h4>
              <p><?= esc($k['teks']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>


  <section class="section" id="sejarah">
    <div class="container">
      <div class="sejarah-grid">
        <div class="sejarah-list">
          <h2 style="margin-bottom:24px;">Sejarah Singkat Perusahaan</h2>
          <?php foreach ($sejarah as $s): ?>
            <div class="row">
              <span class="tahun"><?= esc($s['tahun']) ?></span>
              <div class="teks">
                <p><?= esc($s['teks']) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <img src="<?= esc(base_url($sejarahGambar ?: 'Upload/galeri/produksi.jpg'), 'attr') ?>" alt="Sejarah Kusuma Agro Industri">
      </div>
    </div>
  </section>

  <section class="section section--pastel" id="produk">
    <div class="container">
      <div class="section-head center">
        <h2><?= esc($heading['produk']['judul'] ?? 'Aneka Olahan Buah Siiplah') ?></h2>
        <p><?= esc($heading['produk']['subjudul'] ?? 'Foto varian bergerak otomatis — nama, ukuran, dan harga ikut berganti mengikuti fotonya.') ?></p>
      </div>

      <div class="produk-grid">
        <?php foreach ($produk as $p): ?>
          <div class="produk-card" data-kategori="<?= esc($p['kategori'], 'attr') ?>">
            <div class="produk-slider">
              <div class="produk-slider-viewport">
                <span class="produk-kategori"><?= esc($p['kategori']) ?></span>
                <div class="produk-slider-track">
                  <?php foreach ($p['varian'] as $v): ?>
                    <div class="produk-slide">
                      <img src="<?= esc($v['gambar'], 'attr') ?>" alt="<?= esc($p['nama'] . ' varian ' . $v['nama']) ?>"
                        onerror="this.onerror=null;this.src='data:image/svg+xml;utf8,<?= rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="500" height="430"><rect width="100%" height="100%" fill="#e9f2e7"/><text x="50%" y="50%" font-family="sans-serif" font-size="16" fill="#67766d" text-anchor="middle" dominant-baseline="middle">Foto belum diupload</text></svg>') ?>'">
                      <div class="produk-overlay">
                        <h3><?= esc($p['nama']) ?> — <?= esc($v['nama']) ?></h3>
                        <span class="ukuran"><?= esc($v['ukuran']) ?> &middot; <?= esc($p['kemasan']) ?></span>
                        <div class="harga-row">
                          <span class="harga"><?= esc($p['harga']) ?></span>
                          <?php if (!empty($p['harga_coret'])): ?>
                            <span class="harga-coret"><?= esc($p['harga_coret']) ?></span>
                          <?php endif; ?>
                        </div>
                      </div>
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
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>


  <!-- ============================= OUTLET (dulu "Toko Online") ============================= -->
  <section class="section section--pastel" id="toko">
    <div class="container">
      <div class="section-head">
        <h2><?= esc($heading['toko']['judul'] ?? 'Outlet & Toko Resmi Kami') ?></h2>
        <p><?= esc($heading['toko']['subjudul'] ?? 'Beli produk Kusuma lewat marketplace favoritmu, atau langsung datang ke outlet kami.') ?></p>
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

        <div class="outlet-info-card">
          <?php if (!empty($toko['store']['foto'])): ?>
            <div class="outlet-photo">
              <img src="<?= esc(base_url($toko['store']['foto']), 'attr') ?>" alt="Foto <?= esc($toko['store']['nama']) ?>">
            </div>
          <?php endif; ?>

          <div class="outlet-content">
            <h3><?= esc($toko['store']['nama']) ?></h3>
            <ul>
              <li>
                <div class="ico"><?= icon('map-pin') ?></div>
                <p><a href="<?= esc($toko['store']['maps_url'], 'attr') ?>" target="_blank" rel="noopener" style="color:inherit;text-decoration:underline;text-underline-offset:3px;"><?= esc($toko['store']['alamat']) ?></a></p>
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
    </div>
  </section>

  <!-- ============================= CABANG (BRANCH) ============================= -->
  <section class="section" id="cabang">
    <div class="container">
      <div class="section-head">
        <h2><?= esc($heading['cabang']['judul'] ?? 'Cabang & Distributor') ?></h2>
        <p><?= esc($heading['cabang']['subjudul'] ?? 'Hubungi cabang terdekat untuk informasi produk dan pemesanan.') ?></p>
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

  <<!--=============================GALERI — kartu warna miring ala scrapbook=============================-->
    <section class="section" id="galeri">
      <div class="container">
        <div class="galeri-head-row">
          <div>

          <h2>Galeri Kusuma</h2>
          </div>
          <p>Cerita di balik kebun, dapur produksi, hingga produk sampai ke tangan Anda.</p>
        </div>

        <div class="galeri-cards">
          <?php foreach ($galeri as $i => $g): ?>
            <div class="galeri-card-item tone-<?= ($i % 3) + 1 ?> <?= $i % 2 === 0 ? 'tilt-l' : 'tilt-r' ?>">
              <div class="galeri-card-photo">
                <img src="<?= esc($g['gambar'], 'attr') ?>" alt="<?= esc($g['judul']) ?>"
                  onerror="this.onerror=null;this.src='data:image/svg+xml;utf8,<?= rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="500" height="400"><rect width="100%" height="100%" fill="#e9f2e7"/><text x="50%" y="50%" font-family="sans-serif" font-size="16" fill="#67766d" text-anchor="middle" dominant-baseline="middle">Foto belum diupload</text></svg>') ?>'">
              </div>
              <h4><?= esc($g['judul']) ?></h4>
              <p>Kusuma Agro Industri</p>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="galeri-see-all">
        </div>
      </div>
    </section>
    <!-- ============================= AWARDS — sekarang di atas Kontak ============================= -->
    <section class="section section--awards" id="awards">
      <div class="container">
        <div class="section-head">

        <h2><?= esc($heading['awards']['judul'] ?? 'Awards') ?></h2>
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

    <!-- ============================= KONTAK (CONTACT) ============================= -->
    <section class="section" id="kontak">
      <div class="container">
        <div class="section-head">

        <h2><?= esc($heading['kontak']['judul'] ?? 'Hubungi Kami') ?></h2>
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
                  <p><a href="<?= esc($ig['url'], 'attr') ?>" target="_blank" rel="noopener" style="color:var(--forest-3);font-weight:600;"><?= esc($ig['handle']) ?></a></p>
                <?php endforeach; ?>
              </div>
            </li>
          </ul>
          <div class="kontak-map">
            <iframe src="https://www.google.com/maps?q=<?= rawurlencode($kontak['maps_query']) ?>&output=embed" loading="lazy" allowfullscreen></iframe>
          </div>
        </div>
      </div>
    </section>

    <!-- ============================= FOOTER ============================= -->
    <footer class="footer">
      <div class="container">
        <div class="footer-top">
          <div class="footer-brand">
            <div class="brand">
              Kusuma Agro Industri
            </div>
            <p>Olahan buah asli dari kebun sendiri — sehat, segar, alami, dan sudah dipercaya di seluruh Indonesia sejak tahun 2000.</p>
            <div class="footer-social">
              <?php foreach ($kontak['instagram'] as $ig): ?>
                <a href="<?= esc($ig['url'], 'attr') ?>" target="_blank" rel="noopener" aria-label="Instagram"><?= icon('instagram') ?></a>
              <?php endforeach; ?>
              <?php foreach ($toko['marketplace'] as $m): ?>
                <a href="<?= esc($m['url'], 'attr') ?>" target="_blank" rel="noopener" aria-label="<?= esc($m['nama'], 'attr') ?>"><?= icon($m['icon']) ?></a>
              <?php endforeach; ?>
            </div>
          </div>
          <div class="footer-col">
            <h5>Sitemap</h5>
            <ul>
              <li><a href="#home">Home</a></li>
              <li><a href="#tentang">About</a></li>
              <li><a href="#produk">Produk</a></li>
              <li><a href="#cabang">Branch</a></li>
              <li><a href="#toko">Outlet</a></li>
            </ul>
          </div>
          <div class="footer-col">
            <h5>Kontak</h5>
            <ul>
              <li><?= esc($kontak['telepon_free']) ?></li>
              <li><?= esc($kontak['alamat']) ?></li>
            </ul>
          </div>
        </div>
      </div>
      <div class="container">
        <div class="footer-bottom">
          <span>&copy; <?= date('Y') ?> PT. Mannasatria Kusumajaya Perkasa. All Rights Reserved.</span>
        </div>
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