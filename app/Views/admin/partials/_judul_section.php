<?php
/**
 * Partial editor "Judul Section" — dipakai di dalam halaman admin
 * modul terkait (bukan halaman terpisah), biar pas kamu buka
 * /admin/produk misalnya, langsung ada di situ juga editor judul
 * section "Produk"-nya. Dipanggil gini di view lain:
 *   <?= $this->include('admin/partials/_judul_section', ['slug' => 'produk']) ?>
 */
$__row = (new \App\Models\SectionHeadingModel())->where('slug', $slug)->first();
$__row = $__row ?: ['eyebrow' => '', 'judul' => '', 'subjudul' => ''];
?>
<div class="card-panel mb-3">
  <h6 class="fw-bold mb-3">Judul Section di Halaman Depan</h6>
  <form action="<?= base_url('admin/heading/update-slug/' . $slug) ?>" method="post" data-ajax="1">
    <div class="row g-2">
      <div class="col-md-4">
        <label class="form-label small mb-1">Eyebrow (teks kecil di atas)</label>
        <input type="text" name="eyebrow" class="form-control form-control-sm" value="<?= esc($__row['eyebrow'] ?? '', 'attr') ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label small mb-1">Judul</label>
        <input type="text" name="judul" class="form-control form-control-sm" value="<?= esc($__row['judul'] ?? '', 'attr') ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label small mb-1">Sub-judul</label>
        <input type="text" name="subjudul" class="form-control form-control-sm" value="<?= esc($__row['subjudul'] ?? '', 'attr') ?>">
      </div>
    </div>
    <button type="submit" class="btn btn-sm btn-indigo mt-2">Simpan Judul</button>
  </form>
</div>
