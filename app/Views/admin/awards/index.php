<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<?= view('admin/partials/_judul_section', ['slug' => 'awards']) ?>

<div class="d-flex justify-content-end mb-3">
  <button class="btn btn-indigo" data-bs-toggle="modal" data-bs-target="#mTambah"><i class="bi bi-plus-lg"></i> Tambah Award</button>
</div>
<div class="card-panel">
  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:70px;">Foto</th>
          <th>Judul</th>
          <th>Deskripsi</th>
          <th style="width:110px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $it): ?>
          <tr>
            <td><img class="thumb" src="<?= esc(base_url($it['gambar']), 'attr') ?>" onerror="this.style.opacity=0"></td>
            <td><strong><?= esc($it['judul']) ?></strong></td>
            <td class="small text-muted"><?= esc(mb_strimwidth($it['teks'], 0, 90, '...')) ?></td>
            <td>
              <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#mEdit<?= $it['id'] ?>"><i class="bi bi-pencil"></i></button>
              <button class="btn btn-sm btn-outline-danger" data-delete-url="<?= base_url('admin/awards/delete/' . $it['id']) ?>" data-nama="<?= esc($it['judul'], 'attr') ?>">Hapus</button>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($items)): ?><tr>
            <td colspan="4" class="text-center text-muted py-4">Belum ada award.</td>
          </tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php $formFields = function ($it = null) { ?>
  <?php if (!empty($it['gambar'])): ?><img class="thumb mb-2" src="<?= esc(base_url($it['gambar']), 'attr') ?>"><br><?php endif; ?>
  <label class="form-label">Foto Piagam <?= $it ? '<small class="text-muted">(kosongkan kalau tidak ganti)</small>' : '' ?></label>
  <input type="file" name="gambar" class="form-control mb-3" accept="image/*">
  <label class="form-label">Judul Penghargaan</label>
  <input type="text" name="judul" class="form-control mb-3" required value="<?= esc($it['judul'] ?? '', 'attr') ?>">
  <label class="form-label">Deskripsi</label>
  <textarea name="teks" class="form-control" rows="4" required><?= esc($it['teks'] ?? '') ?></textarea>
<?php }; ?>

<div class="modal fade" id="mTambah" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="<?= base_url('admin/awards/store') ?>" method="post" enctype="multipart/form-data" data-ajax="1">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Award</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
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
        <form action="<?= base_url('admin/awards/update/' . $it['id']) ?>" method="post" enctype="multipart/form-data" data-ajax="1">
          <div class="modal-header">
            <h5 class="modal-title">Edit Award</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body"><?= $formFields($it) ?></div>
          <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-indigo">Update</button></div>
        </form>
      </div>
    </div>
  </div>
<?php endforeach; ?>
<?= $this->endSection() ?>