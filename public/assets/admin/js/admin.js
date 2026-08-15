/**
 * Helper generik buat semua halaman admin: submit form via AJAX
 * (FormData, support upload file), konfirmasi hapus pakai
 * SweetAlert2, dan alert sukses/gagal. Dipakai di semua modul
 * (produk, cabang, galeri, dst) biar kodenya konsisten & simple.
 */

/**
 * Submit form (FormData) ke `url` pakai fetch, tampilkan SweetAlert2,
 * lalu reload halaman kalau sukses.
 */
function adminSubmitForm(formEl, url) {
  var formData = new FormData(formEl);
  var submitBtn = formEl.querySelector('button[type="submit"]');
  if (submitBtn) { submitBtn.disabled = true; submitBtn.dataset.oldText = submitBtn.innerHTML; submitBtn.innerHTML = 'Menyimpan...'; }

  fetch(url, { method: 'POST', body: formData })
    .then(function (res) { return res.json(); })
    .then(function (data) {
      if (data.success) {
        Swal.fire({ icon: 'success', title: 'Berhasil', text: data.message || 'Data tersimpan', timer: 1400, showConfirmButton: false })
          .then(function () { window.location.reload(); });
      } else {
        Swal.fire({ icon: 'error', title: 'Gagal', text: data.message || 'Terjadi kesalahan' });
        if (submitBtn) { submitBtn.disabled = false; submitBtn.innerHTML = submitBtn.dataset.oldText; }
      }
    })
    .catch(function () {
      Swal.fire({ icon: 'error', title: 'Gagal', text: 'Tidak bisa terhubung ke server' });
      if (submitBtn) { submitBtn.disabled = false; submitBtn.innerHTML = submitBtn.dataset.oldText; }
    });
}

/**
 * Konfirmasi hapus (SweetAlert2), kalau di-OK-in baru fetch DELETE (POST).
 */
function adminConfirmDelete(url, namaItem) {
  Swal.fire({
    icon: 'warning',
    title: 'Hapus data ini?',
    text: namaItem ? ('"' + namaItem + '" akan dihapus permanen.') : 'Data akan dihapus permanen.',
    showCancelButton: true,
    confirmButtonText: 'Ya, hapus',
    cancelButtonText: 'Batal',
    confirmButtonColor: '#dc3545',
  }).then(function (result) {
    if (!result.isConfirmed) return;
    fetch(url, { method: 'POST' })
      .then(function (res) { return res.json(); })
      .then(function (data) {
        if (data.success) {
          Swal.fire({ icon: 'success', title: 'Terhapus', timer: 1200, showConfirmButton: false })
            .then(function () { window.location.reload(); });
        } else {
          Swal.fire({ icon: 'error', title: 'Gagal menghapus', text: data.message || '' });
        }
      });
  });
}

document.addEventListener('DOMContentLoaded', function () {
  // Semua <form data-ajax="1"> otomatis pakai adminSubmitForm
  document.querySelectorAll('form[data-ajax="1"]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      adminSubmitForm(form, form.action);
    });
  });

  // Semua tombol hapus <button data-delete-url="..." data-nama="...">
  document.querySelectorAll('[data-delete-url]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      adminConfirmDelete(btn.dataset.deleteUrl, btn.dataset.nama || '');
    });
  });

  // Sidebar toggle (mobile)
  var toggle = document.getElementById('sidebarToggle');
  if (toggle) toggle.addEventListener('click', function () {
    document.querySelector('.admin-sidebar').classList.toggle('is-open');
  });
});

/**
 * Dipakai di form Produk: tambah/hapus baris varian secara dinamis.
 */
function varianTambahBaris(containerId, tpl) {
  var wrap = document.getElementById(containerId);
  var div = document.createElement('div');
  div.className = 'varian-row';
  div.innerHTML = tpl;
  wrap.appendChild(div);
}
function varianHapusBaris(btn) {
  btn.closest('.varian-row').remove();
}
