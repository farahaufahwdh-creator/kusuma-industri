<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<?= view('admin/partials/_judul_section', ['slug' => 'cabang']) ?>

<div class="d-flex justify-content-end mb-3">
  <button class="btn btn-indigo" data-bs-toggle="modal" data-bs-target="#mTambah"><i class="bi bi-plus-lg"></i> Tambah Cabang</button>
</div>
<div class="card-panel">
  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th>Nama</th>
          <th>Alamat</th>
          <th>Telepon</th>
          <th>PIC</th>
          <th style="width:110px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $it): ?>
          <tr>
            <td><strong><?= esc($it['nama']) ?></strong></td>
            <td class="small"><?= esc($it['alamat']) ?></td>
            <td><?= esc($it['telepon']) ?></td>
            <td><?= esc($it['pic']) ?></td>
            <td>
              <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#mEdit<?= $it['id'] ?>"><i class="bi bi-pencil"></i></button>
              <button class="btn btn-sm btn-outline-danger" data-delete-url="<?= base_url('admin/cabang/delete/' . $it['id']) ?>" data-nama="<?= esc($it['nama'], 'attr') ?>">Hapus</button>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($items)): ?><tr>
            <td colspan="5" class="text-center text-muted py-4">Belum ada cabang.</td>
          </tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php $formFields = function ($it = null) { ?>
  <label class="form-label">Nama Cabang</label>
  <input type="text" name="nama" class="form-control mb-3" required value="<?= esc($it['nama'] ?? '', 'attr') ?>">
  <label class="form-label">Alamat</label>
  <textarea name="alamat" class="form-control mb-3" rows="2" required><?= esc($it['alamat'] ?? '') ?></textarea>
  <label class="form-label">Telepon</label>
  <input type="text" name="telepon" class="form-control mb-3" required value="<?= esc($it['telepon'] ?? '', 'attr') ?>">
  <label class="form-label">PIC</label>
  <input type="text" name="pic" class="form-control" value="<?= esc($it['pic'] ?? '', 'attr') ?>">
<?php }; ?>

<div class="modal fade" id="mTambah" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="<?= base_url('admin/cabang/store') ?>" method="post" data-ajax="1">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Cabang</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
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
        <form action="<?= base_url('admin/cabang/update/' . $it['id']) ?>" method="post" data-ajax="1">
          <div class="modal-header">
            <h5 class="modal-title">Edit Cabang</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body"><?= $formFields($it) ?></div>
          <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-indigo">Update</button></div>
        </form>
      </div>
    </div>
  </div>
<?php endforeach; ?>
<?= $this->endSection() ?>