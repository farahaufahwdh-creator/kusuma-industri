<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<p class="text-muted mb-3">Judul (eyebrow, judul besar, sub-teks) tiap section yang ada di navbar halaman depan. Baris di bawah ini sudah tetap sesuai section-nya masing-masing — tinggal klik <strong>Edit</strong> buat ubah teksnya.</p>

<div class="card-panel">
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th style="width:130px;">Section</th><th>Eyebrow</th><th>Judul</th><th>Sub-judul</th><th style="width:70px;">Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($items as $it): ?>
        <tr>
          <td><span class="badge bg-light text-dark border"><?= esc($it['slug']) ?></span></td>
          <td class="small"><?= esc($it['eyebrow']) ?></td>
          <td class="small"><strong><?= esc($it['judul']) ?></strong></td>
          <td class="small text-muted"><?= esc(mb_strimwidth($it['subjudul'] ?? '', 0, 60, '...')) ?></td>
          <td>
            <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#mEdit<?= $it['id'] ?>"><i class="bi bi-pencil"></i></button>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php foreach ($items as $it): ?>
<div class="modal fade" id="mEdit<?= $it['id'] ?>" tabindex="-1"><div class="modal-dialog modal-dialog-scrollable"><div class="modal-content">
  <form action="<?= base_url('admin/heading/update/' . $it['id']) ?>" method="post" data-ajax="1">
    <div class="modal-header">
      <h5 class="modal-title">Edit Judul — <span class="badge bg-light text-dark border"><?= esc($it['slug']) ?></span></h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>
    <div class="modal-body">
      <label class="form-label">Eyebrow (teks kecil di atas judul)</label>
      <input type="text" name="eyebrow" class="form-control mb-3" value="<?= esc($it['eyebrow'], 'attr') ?>">
      <label class="form-label">Judul</label>
      <input type="text" name="judul" class="form-control mb-3" value="<?= esc($it['judul'], 'attr') ?>">
      <label class="form-label">Sub-judul / deskripsi singkat</label>
      <textarea name="subjudul" class="form-control" rows="3"><?= esc($it['subjudul']) ?></textarea>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
      <button class="btn btn-indigo">Update</button>
    </div>
  </form>
</div></div></div>
<?php endforeach; ?>
<?= $this->endSection() ?>
