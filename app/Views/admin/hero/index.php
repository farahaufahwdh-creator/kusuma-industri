<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <button class="btn btn-indigo" data-bs-toggle="modal" data-bs-target="#mTambah"><i class="bi bi-plus-lg"></i> Tambah Slide</button>
</div>
<div class="card-panel">
  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:90px;">Foto</th>
          <th>Urutan</th>
          <th style="width:120px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $it): ?>
          <tr>
            <td><img class="thumb" src="<?= esc(base_url($it['gambar']), 'attr') ?>"></td>
            <td><?= esc($it['urutan']) ?></td>
            <td>
              <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#mEdit<?= $it['id'] ?>"><i class="bi bi-pencil"></i></button>
              <button class="btn btn-sm btn-outline-danger" data-delete-url="<?= base_url('admin/hero/delete/' . $it['id']) ?>">Hapus</button>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($items)): ?><tr>
            <td colspan="3" class="text-center text-muted py-4">Belum ada slide.</td>
          </tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="mTambah" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="<?= base_url('admin/hero/store') ?>" method="post" enctype="multipart/form-data" data-ajax="1">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Slide</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <label class="form-label">Foto</label>
          <input type="file" name="gambar" class="form-control mb-3" accept="image/*" required>
          <label class="form-label">Urutan</label>
          <input type="number" name="urutan" class="form-control" value="0">
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-indigo">Simpan</button></div>
      </form>
    </div>
  </div>
</div>

<?php foreach ($items as $it): ?>
  <div class="modal fade" id="mEdit<?= $it['id'] ?>" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <form action="<?= base_url('admin/hero/update/' . $it['id']) ?>" method="post" enctype="multipart/form-data" data-ajax="1">
          <div class="modal-header">
            <h5 class="modal-title">Edit Slide</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <img class="thumb mb-2" src="<?= esc(base_url($it['gambar']), 'attr') ?>"><br>
            <label class="form-label">Ganti Foto <small class="text-muted">(kosongkan kalau tidak ganti)</small></label>
            <input type="file" name="gambar" class="form-control mb-3" accept="image/*">
            <label class="form-label">Urutan</label>
            <input type="number" name="urutan" class="form-control" value="<?= esc($it['urutan'], 'attr') ?>">
          </div>
          <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-indigo">Update</button></div>
        </form>
      </div>
    </div>
  </div>
<?php endforeach; ?>
<?= $this->endSection() ?>