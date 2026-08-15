<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\SectionHeadingModel;

/**
 * Bukan halaman tersendiri lagi — cuma nampung endpoint update yang
 * dipanggil dari partial admin/partials/_judul_section.php yang
 * ditempel di masing-masing halaman modul (Produk, Cabang, dst).
 */
class AdminHeading extends BaseController
{
    protected SectionHeadingModel $model;
    public function __construct() { $this->model = new SectionHeadingModel(); }

    public function updateBySlug($slug)
    {
        $row = $this->model->where('slug', $slug)->first();
        if (! $row) {
            return $this->response->setJSON(['success' => false, 'message' => 'Section tidak ditemukan']);
        }

        $this->model->update($row['id'], [
            'eyebrow'  => $this->request->getPost('eyebrow'),
            'judul'    => $this->request->getPost('judul'),
            'subjudul' => $this->request->getPost('subjudul'),
        ]);

        return $this->response->setJSON(['success' => true, 'message' => 'Judul section berhasil diupdate']);
    }
}
