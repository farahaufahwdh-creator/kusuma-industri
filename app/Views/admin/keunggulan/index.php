<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-end mb-3">
  <button class="btn btn-indigo" data-bs-toggle="modal" data-bs-target="#mTambah"><i class="bi bi-plus-lg"></i> Tambah Poin</button>
</div>

<?php foreach (['tentang' => 'Tentang Kusuma Industri', 'kenapa' => 'Kenapa Pilih Kusuma'] as $grupKey => $grupLabel): ?>
  <div class="card-panel mb-3">
    <h6 class="fw-bold mb-3"><?= $grupLabel ?></h6>

    <?= view('admin/partials/_judul_section', ['slug' => $grupKey]) ?>
    <?php if ($grupKey === 'kenapa'): ?>
      <div class="gambar-tunggal-card mb-4 pb-3 border-bottom">
        <img class="preview" src="<?= esc(base_url($pengaturan['kenapa_gambar'] ?? ''), 'attr') ?>" onerror="this.style.opacity=0">
        <div class="flex-grow-1">
          <label class="form-label small fw-bold mb-1">Foto Tengah Section Ini</label>
          <p class="small text-muted mb-2">1 foto aja, dipakai di tengah-tengah section "Kenapa Pilih Kusuma" di halaman depan (bukan per-poin).</p>
          <form action="<?= base_url('admin/keunggulan/gambar') ?>" method="post" enctype="multipart/form-data" data-ajax="1" class="d-flex gap-2">
            <input type="file" name="kenapa_gambar" accept="image/*" class="form-control form-control-sm" required style="max-width:280px;">
            <button type="submit" class="btn btn-sm btn-indigo">Ganti Foto</button>
          </form>
        </div>
      </div>
    <?php endif; ?>

    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>Judul</th>
            <th>Icon</th>
            <th>Teks</th>
            <th style="width:110px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($$grupKey as $it): ?>
            <tr>
              <td><strong><?= esc($it['judul']) ?></strong></td>
              <td><code><?= esc($it['icon']) ?></code></td>
              <td class="small text-muted"><?= esc($it['teks']) ?></td>
              <td>
                <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#mEdit<?= $it['id'] ?>"><i class="bi bi-pencil"></i></button>
                <button class="btn btn-sm btn-outline-danger" data-delete-url="<?= base_url('admin/keunggulan/delete/' . $it['id']) ?>" data-nama="<?= esc($it['judul'], 'attr') ?>">Hapus</button>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($$grupKey)): ?><tr>
              <td colspan="4" class="text-center text-muted py-3">Belum ada data.</td>
            </tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endforeach; ?>

<?php $icons = ['leaf', 'recycle', 'droplet', 'cpu', 'truck', 'headset', 'shield']; ?>
<div class="modal fade" id="mTambah" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="<?= base_url('admin/keunggulan/store') ?>" method="post" data-ajax="1">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Poin</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <label class="form-label">Grup</label>
          <select name="grup" class="form-select mb-3" required>
            <option value="tentang">Tentang</option>
            <option value="kenapa">Kenapa Pilih Kusuma</option>
          </select>
          <label class="form-label">Judul</label>
          <input type="text" name="judul" class="form-control mb-3" required>
          <label class="form-label">Icon</label>
          <select name="icon" class="form-select mb-3"><?php foreach ($icons as $i): ?><option value="<?= $i ?>"><?= $i ?></option><?php endforeach; ?></select>
          <label class="form-label">Teks</label>
          <textarea name="teks" class="form-control mb-3" rows="3" required></textarea>
          <label class="form-label">Urutan</label>
          <input type="number" name="urutan" class="form-control" value="0">
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-indigo">Simpan</button></div>
      </form>
    </div>
  </div>
</div>

<?php foreach (array_merge($tentang, $kenapa) as $it): ?>
  <div class="modal fade" id="mEdit<?= $it['id'] ?>" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <form action="<?= base_url('admin/keunggulan/update/' . $it['id']) ?>" method="post" data-ajax="1">
          <div class="modal-header">
            <h5 class="modal-title">Edit Poin</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <label class="form-label">Grup</label>
            <select name="grup" class="form-select mb-3" required>
              <option value="tentang" <?= $it['grup'] === 'tentang' ? 'selected' : '' ?>>Tentang</option>
              <option value="kenapa" <?= $it['grup'] === 'kenapa' ? 'selected' : '' ?>>Kenapa Pilih Kusuma</option>
            </select>
            <label class="form-label">Judul</label>
            <input type="text" name="judul" class="form-control mb-3" value="<?= esc($it['judul'], 'attr') ?>" required>
            <label class="form-label">Icon</label>
            <select name="icon" class="form-select mb-3"><?php foreach ($icons as $i): ?><option value="<?= $i ?>" <?= $it['icon'] === $i ? 'selected' : '' ?>><?= $i ?></option><?php endforeach; ?></select>
            <label class="form-label">Teks</label>
            <textarea name="teks" class="form-control mb-3" rows="3" required><?= esc($it['teks']) ?></textarea>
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