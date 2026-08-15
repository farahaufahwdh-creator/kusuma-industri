<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<?= view('admin/partials/_judul_section', ['slug' => 'produk']) ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <p class="text-muted mb-0">Kelola produk beserta varian rasa/ukurannya (ditampilkan sebagai carousel di halaman depan).</p>
  <button class="btn btn-indigo" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="bi bi-plus-lg"></i> Tambah Produk</button>
</div>

<div class="card-panel">
  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:60px;">Foto</th>
          <th>Nama Produk</th>
          <th>Kategori</th>
          <th>Harga</th>
          <th>Jumlah Varian</th>
          <th style="width:120px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($produk as $p): ?>
          <tr>
            <td><img class="thumb" src="<?= esc(base_url($p['varian'][0]['gambar'] ?? ''), 'attr') ?>" onerror="this.style.opacity=0"></td>
            <td><strong><?= esc($p['nama']) ?></strong><br><small class="text-muted"><?= esc($p['kemasan']) ?></small></td>
            <td><span class="badge-soft"><?= esc($p['kategori']) ?></span></td>
            <td><?= esc($p['harga']) ?><?php if (!empty($p['harga_coret'])): ?><br><small class="text-muted text-decoration-line-through"><?= esc($p['harga_coret']) ?></small><?php endif; ?></td>
            <td><?= count($p['varian']) ?> varian</td>
            <td>
              <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $p['id'] ?>"><i class="bi bi-pencil"></i></button>
              <button class="btn btn-sm btn-outline-danger" data-delete-url="<?= base_url('admin/produk/delete/' . $p['id']) ?>" data-nama="<?= esc($p['nama'], 'attr') ?>"><i class="bi bi-trash"></i></button>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($produk)): ?>
          <tr>
            <td colspan="6" class="text-center text-muted py-4">Belum ada produk.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- ============= MODAL TAMBAH ============= -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <form action="<?= base_url('admin/produk/store') ?>" method="post" enctype="multipart/form-data" data-ajax="1">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Produk</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <?= view('admin/produk/_form', ['produk' => null, 'uid' => 'new']) ?>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-indigo">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ============= MODAL EDIT (1 per baris) ============= -->
<?php foreach ($produk as $p): ?>
  <div class="modal fade" id="modalEdit<?= $p['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <form action="<?= base_url('admin/produk/update/' . $p['id']) ?>" method="post" enctype="multipart/form-data" data-ajax="1">
          <div class="modal-header">
            <h5 class="modal-title">Edit Produk</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <?= view('admin/produk/_form', ['produk' => $p, 'uid' => $p['id']]) ?>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-indigo">Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>
<?php endforeach; ?>

<?= $this->endSection() ?>