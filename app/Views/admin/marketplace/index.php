<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<?= view('admin/partials/_judul_section', ['slug' => 'toko']) ?>
<div class="card-panel mb-3">
  <h6 class="fw-bold mb-3">Info Outlet Fisik (Kusuma Mart)</h6>
  <form action="<?= base_url('admin/marketplace/update-store') ?>" method="post" enctype="multipart/form-data" data-ajax="1">
    <div class="row g-3">
      <div class="col-md-7">
        <div class="row g-2">
          <div class="col-md-6">
            <label class="form-label small mb-1">Nama Outlet</label>
            <input type="text" name="store_nama" class="form-control form-control-sm" value="<?= esc($pengaturan['store_nama'] ?? '', 'attr') ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label small mb-1">Telepon</label>
            <input type="text" name="store_telepon" class="form-control form-control-sm" value="<?= esc($pengaturan['store_telepon'] ?? '', 'attr') ?>">
          </div>
          <div class="col-12">
            <label class="form-label small mb-1">Alamat (teks ini otomatis jadi link ke Google Maps di halaman depan)</label>
            <textarea name="store_alamat" class="form-control form-control-sm" rows="2"><?= esc($pengaturan['store_alamat'] ?? '') ?></textarea>
          </div>

          <div class="col-12">
            <label class="form-label small mb-1">Jam Buka</label>
            <input type="text" name="store_jam" class="form-control form-control-sm" value="<?= esc($pengaturan['store_jam'] ?? '', 'attr') ?>">
          </div>
        </div>
      </div>
      <div class="col-md-5">
        <label class="form-label small mb-1">Foto Tempat (tampil di samping info outlet di halaman depan)</label>
        <div class="gambar-tunggal-card">
          <img class="preview" src="<?= esc(base_url($pengaturan['store_foto'] ?? ''), 'attr') ?>" onerror="this.style.opacity=0">
          <div class="d-flex gap-2 mt-2">
            <input type="file" name="store_foto" accept="image/*" class="form-control form-control-sm" style="max-width:280px;">
            <?php if (!empty($pengaturan['store_foto'])): ?>
              <button type="button" class="btn btn-sm btn-outline-danger" data-delete-url="<?= base_url('admin/marketplace/hapus-foto') ?>" data-nama="foto outlet ini">Hapus Foto</button>
            <?php endif; ?>
          </div>
        </div>
      </div>

    </div>

    <button type="submit" class="btn btn-sm btn-indigo mt-3">Simpan Info Outlet</button>
  </form>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h6 class="fw-bold mb-0">Link Marketplace</h6>
  <button class="btn btn-indigo" data-bs-toggle="modal" data-bs-target="#mTambah"><i class="bi bi-plus-lg"></i> Tambah Marketplace</button>
</div>
<div class="card-panel">
  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th>Nama</th>
          <th>Icon</th>
          <th>Link</th>
          <th style="width:110px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $it): ?>
          <tr>
            <td><strong><?= esc($it['nama']) ?></strong></td>
            <td><code><?= esc($it['icon']) ?></code></td>
            <td class="small text-truncate" style="max-width:260px;"><a href="<?= esc($it['url'], 'attr') ?>" target="_blank"><?= esc($it['url']) ?></a></td>
            <td>
              <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#mEdit<?= $it['id'] ?>"><i class="bi bi-pencil"></i></button>
              <button class="btn btn-sm btn-outline-danger" data-delete-url="<?= base_url('admin/marketplace/delete/' . $it['id']) ?>" data-nama="<?= esc($it['nama'], 'attr') ?>">Hapus</button>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($items)): ?><tr>
            <td colspan="4" class="text-center text-muted py-4">Belum ada data.</td>
          </tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php $icons = ['shopee', 'tokopedia', 'tiktok', 'instagram', 'cart']; ?>
<?php $formFields = function ($it = null) use ($icons) { ?>
  <label class="form-label">Nama</label>
  <input type="text" name="nama" class="form-control mb-3" required value="<?= esc($it['nama'] ?? '', 'attr') ?>">
  <label class="form-label">Icon</label>
  <select name="icon" class="form-select mb-3"><?php foreach ($icons as $i): ?><option value="<?= $i ?>" <?= (($it['icon'] ?? '') === $i) ? 'selected' : '' ?>><?= $i ?></option><?php endforeach; ?></select>
  <label class="form-label">Link Toko</label>
  <input type="url" name="url" class="form-control mb-3" required value="<?= esc($it['url'] ?? '', 'attr') ?>">
  <label class="form-label">Urutan</label>
  <input type="number" name="urutan" class="form-control" value="<?= esc($it['urutan'] ?? 0, 'attr') ?>">
<?php }; ?>

<div class="modal fade" id="mTambah" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="<?= base_url('admin/marketplace/store') ?>" method="post" data-ajax="1">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Marketplace</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body"><?= $formFields(null) ?></div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-indigo">Simpan</button></div>
      </form>
    </div>
  </div>
</div>

<?php foreach ($items as $it): ?>
  <div class="modal fade" id="mEdit<?= $it['id'] ?>" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <form action="<?= base_url('admin/marketplace/update/' . $it['id']) ?>" method="post" data-ajax="1">
          <div class="modal-header">
            <h5 class="modal-title">Edit Marketplace</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body"><?= $formFields($it) ?></div>
          <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-indigo">Update</button></div>
        </form>
      </div>
    </div>
  </div>
<?php endforeach; ?>
<?= $this->endSection() ?>