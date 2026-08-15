<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="card-panel">
  <form action="<?= base_url('admin/pengaturan/update') ?>" method="post" data-ajax="1">
    <h6 class="fw-bold mb-3">Profil Perusahaan</h6>
    <div class="row g-3 mb-4">
      <div class="col-md-6"><label class="form-label">Nama PT</label><input type="text" name="nama_pt" class="form-control" value="<?= esc($data['nama_pt'] ?? '', 'attr') ?>"></div>
      <div class="col-md-6"><label class="form-label">Nama Brand</label><input type="text" name="brand" class="form-control" value="<?= esc($data['brand'] ?? '', 'attr') ?>"></div>
      <div class="col-12"><label class="form-label">Tagline (di Hero)</label><input type="text" name="tagline" class="form-control" value="<?= esc($data['tagline'] ?? '', 'attr') ?>"></div>
      <div class="col-12"><label class="form-label">Deskripsi Perusahaan</label><textarea name="deskripsi" class="form-control" rows="3"><?= esc($data['deskripsi'] ?? '') ?></textarea></div>
    </div>

    <h6 class="fw-bold mb-3">Kontak</h6>
    <div class="row g-3 mb-4">
      <div class="col-12"><label class="form-label">Alamat Kantor Pusat</label><textarea name="alamat" class="form-control" rows="2"><?= esc($data['alamat'] ?? '') ?></textarea></div>
      <div class="col-md-6"><label class="form-label">Telepon Bebas Pulsa</label><input type="text" name="telepon_free" class="form-control" value="<?= esc($data['telepon_free'] ?? '', 'attr') ?>"></div>
      <div class="col-md-6"><label class="form-label">Nomor WhatsApp <small class="text-muted">(format 62xxx, tanpa +)</small></label><input type="text" name="whatsapp" class="form-control" value="<?= esc($data['whatsapp'] ?? '', 'attr') ?>"></div>
      <div class="col-md-3"><label class="form-label">IG Handle #1</label><input type="text" name="ig1_handle" class="form-control" value="<?= esc($data['ig1_handle'] ?? '', 'attr') ?>"></div>
      <div class="col-md-3"><label class="form-label">IG Link #1</label><input type="url" name="ig1_url" class="form-control" value="<?= esc($data['ig1_url'] ?? '', 'attr') ?>"></div>
      <div class="col-md-3"><label class="form-label">IG Handle #2</label><input type="text" name="ig2_handle" class="form-control" value="<?= esc($data['ig2_handle'] ?? '', 'attr') ?>"></div>
      <div class="col-md-3"><label class="form-label">IG Link #2</label><input type="url" name="ig2_url" class="form-control" value="<?= esc($data['ig2_url'] ?? '', 'attr') ?>"></div>
      <div class="col-12"><label class="form-label">Query Google Maps</label><input type="text" name="maps_query" class="form-control" value="<?= esc($data['maps_query'] ?? '', 'attr') ?>"></div>
    </div>
    <p class="small text-muted">Info outlet fisik (nama, alamat, jam buka, telepon, foto tempat) sekarang diatur di halaman <a href="<?= base_url('admin/marketplace') ?>">Marketplace</a>, bukan di sini lagi.</p>

    <button type="submit" class="btn btn-indigo px-4">Simpan Pengaturan</button>
  </form>
</div>
<?= $this->endSection() ?>
