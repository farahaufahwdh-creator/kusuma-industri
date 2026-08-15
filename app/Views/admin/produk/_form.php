<?php
// $produk = null (tambah) atau array (edit), $uid = id unik buat container varian
$varianList = $produk['varian'] ?? [['nama' => '', 'ukuran' => '', 'gambar' => '']];
$containerId = 'varianWrap' . $uid;
?>
<div class="row g-3 mb-2">
  <div class="col-md-6">
    <label class="form-label">Nama Produk</label>
    <input type="text" name="nama" class="form-control" required value="<?= esc($produk['nama'] ?? '', 'attr') ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label">Kategori</label>
    <input type="text" name="kategori" class="form-control" required placeholder="Sari Buah / Selai / dll" value="<?= esc($produk['kategori'] ?? '', 'attr') ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label">Kemasan</label>
    <input type="text" name="kemasan" class="form-control" placeholder="Karton isi 32 pcs" value="<?= esc($produk['kemasan'] ?? '', 'attr') ?>">
  </div>
  <div class="col-md-3">
    <label class="form-label">Harga</label>
    <input type="text" name="harga" class="form-control" placeholder="Rp32.500 / karton" value="<?= esc($produk['harga'] ?? '', 'attr') ?>">
  </div>
  <div class="col-md-3">
    <label class="form-label">Harga Coret <small class="text-muted">(opsional)</small></label>
    <input type="text" name="harga_coret" class="form-control" placeholder="Rp37.000" value="<?= esc($produk['harga_coret'] ?? '', 'attr') ?>">
  </div>
</div>

<hr>
<label class="form-label fw-semibold">Varian (foto akan tampil bergantian di carousel)</label>
<div id="<?= $containerId ?>">
  <?php foreach ($varianList as $v): ?>
    <div class="varian-row">
      <input type="text" name="varian_nama[]" class="form-control form-control-sm" placeholder="Nama varian (mis. Apel)" value="<?= esc($v['nama'], 'attr') ?>" required>
      <input type="text" name="varian_ukuran[]" class="form-control form-control-sm" placeholder="Ukuran (mis. 120 ml)" value="<?= esc($v['ukuran'], 'attr') ?>">
      <div class="d-flex align-items-center gap-2">
        <?php if (!empty($v['gambar'])): ?>
          <img class="thumb-preview" src="<?= esc(base_url($v['gambar']), 'attr') ?>">
        <?php else: ?>
          <span class="thumb-preview d-flex align-items-center justify-content-center bg-light text-danger" style="font-size:10px;text-align:center;line-height:1.2;" title="Belum ada foto">Belum<br>ada foto</span>
        <?php endif; ?>
        <input type="hidden" name="varian_gambar_lama[]" value="<?= esc($v['gambar'] ?? '', 'attr') ?>">
        <input type="file" name="varian_gambar[]" class="form-control form-control-sm" accept="image/*">
      </div>
      <button type="button" class="btn btn-sm btn-outline-danger" onclick="varianHapusBaris(this)"><i class="bi bi-x"></i></button>
    </div>
  <?php endforeach; ?>
</div>
<button type="button" class="btn btn-sm btn-outline-indigo border" onclick="varianTambahBaris('<?= $containerId ?>', document.getElementById('tplVarian<?= $uid ?>').innerHTML)">
  <i class="bi bi-plus"></i> Tambah Varian
</button>

<!-- template baris varian kosong (dipakai JS varianTambahBaris) -->
<template id="tplVarian<?= $uid ?>">
  <input type="text" name="varian_nama[]" class="form-control form-control-sm" placeholder="Nama varian (mis. Apel)" required>
  <input type="text" name="varian_ukuran[]" class="form-control form-control-sm" placeholder="Ukuran (mis. 120 ml)">
  <div class="d-flex align-items-center gap-2">
    <input type="hidden" name="varian_gambar_lama[]" value="">
    <input type="file" name="varian_gambar[]" class="form-control form-control-sm" accept="image/*">
  </div>
  <button type="button" class="btn btn-sm btn-outline-danger" onclick="varianHapusBaris(this)"><i class="bi bi-x"></i></button>
</template>

<div class="mt-3">
  <label class="form-label">Urutan Tampil <small class="text-muted">(angka kecil tampil duluan)</small></label>
  <input type="number" name="urutan" class="form-control" style="max-width:140px;" value="<?= esc($produk['urutan'] ?? 0, 'attr') ?>">
</div>
