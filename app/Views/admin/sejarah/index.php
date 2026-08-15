<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="card-panel gambar-tunggal-card mb-3">
  <img class="preview" src="<?= esc(base_url($pengaturan['sejarah_gambar'] ?? ''), 'attr') ?>" onerror="this.style.opacity=0">
  <div class="flex-grow-1">
    <label class="form-label small fw-bold mb-1">Foto Section Sejarah</label>
    <p class="small text-muted mb-2">1 foto aja, dipakai di samping daftar sejarah di halaman depan.</p>
    <form action="<?= base_url('admin/sejarah/gambar') ?>" method="post" enctype="multipart/form-data" data-ajax="1" class="d-flex gap-2">
      <input type="file" name="sejarah_gambar" accept="image/*" class="form-control form-control-sm" required style="max-width:280px;">
      <button type="submit" class="btn btn-sm btn-indigo">Ganti Foto</button>
    </form>
  </div>
</div>

<div class="d-flex justify-content-end mb-3">
  <button class="btn btn-indigo" data-bs-toggle="modal" data-bs-target="#mTambah"><i class="bi bi-plus-lg"></i> Tambah Tahun</button>
</div>
<div class="card-panel">
  <div class="table-responsive">
    <table class="table">
      <thead><tr><th style="width:100px;">Tahun</th><th>Cerita</th><th style="width:110px;">Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($items as $it): ?>
        <tr>
          <td><strong><?= esc($it['tahun']) ?></strong></td>
          <td class="small"><?= esc($it['teks']) ?></td>
          <td>
            <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#mEdit<?= $it['id'] ?>"><i class="bi bi-pencil"></i></button>
            <button class="btn btn-sm btn-outline-danger" data-delete-url="<?= base_url('admin/sejarah/delete/' . $it['id']) ?>" data-nama="Tahun <?= esc($it['tahun']) ?>">Hapus</button>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($items)): ?><tr><td colspan="3" class="text-center text-muted py-4">Belum ada data.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="mTambah" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <form action="<?= base_url('admin/sejarah/store') ?>" method="post" data-ajax="1">
    <div class="modal-header"><h5 class="modal-title">Tambah Sejarah</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <label class="form-label">Tahun</label>
      <input type="text" name="tahun" class="form-control mb-3" required placeholder="2000">
      <label class="form-label">Cerita</label>
      <textarea name="teks" class="form-control mb-3" rows="4" required></textarea>
      <label class="form-label">Urutan</label>
      <input type="number" name="urutan" class="form-control" value="0">
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-indigo">Simpan</button></div>
  </form>
</div></div></div>

<?php foreach ($items as $it): ?>
<div class="modal fade" id="mEdit<?= $it['id'] ?>" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <form action="<?= base_url('admin/sejarah/update/' . $it['id']) ?>" method="post" data-ajax="1">
    <div class="modal-header"><h5 class="modal-title">Edit Sejarah</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <label class="form-label">Tahun</label>
      <input type="text" name="tahun" class="form-control mb-3" value="<?= esc($it['tahun'], 'attr') ?>" required>
      <label class="form-label">Cerita</label>
      <textarea name="teks" class="form-control mb-3" rows="4" required><?= esc($it['teks']) ?></textarea>
      <label class="form-label">Urutan</label>
      <input type="number" name="urutan" class="form-control" value="<?= esc($it['urutan'], 'attr') ?>">
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-indigo">Update</button></div>
  </form>
</div></div></div>
<?php endforeach; ?>
<?= $this->endSection() ?>
