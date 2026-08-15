<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\KeunggulanModel;
use App\Models\PengaturanModel;

class AdminKeunggulan extends BaseController
{
    protected KeunggulanModel $model;
    public function __construct() { $this->model = new KeunggulanModel(); }

    public function index()
    {
        return view('admin/keunggulan/index', [
            'title'      => 'Keunggulan',
            'tentang'    => $this->model->byGrup('tentang'),
            'kenapa'     => $this->model->byGrup('kenapa'),
            'pengaturan' => (new PengaturanModel())->getSingle(),
        ]);
    }

    /**
     * Upload/ganti 1 foto tengah yang dipakai di section "Kenapa Pilih
     * Kusuma" (bukan per-poin, cuma 1 foto buat seluruh section itu).
     * Disimpan di tabel pengaturan kolom kenapa_gambar.
     */
    public function gambar()
    {
        $file = $this->request->getFile('kenapa_gambar');
        if (! $file || ! $file->isValid()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Pilih foto dulu']);
        }

        $newName = $file->getRandomName();
        $file->move(FCPATH . 'Upload/tentang/', $newName);

        $pengaturanModel = new PengaturanModel();
        $row = $pengaturanModel->getSingle();
        $pengaturanModel->update($row['id'], ['kenapa_gambar' => 'Upload/tentang/' . $newName]);

        return $this->response->setJSON(['success' => true, 'message' => 'Foto berhasil diganti']);
    }

    public function store()
    {
        $this->model->insert([
            'grup'   => $this->request->getPost('grup'),
            'judul'  => $this->request->getPost('judul'),
            'icon'   => $this->request->getPost('icon'),
            'teks'   => $this->request->getPost('teks'),
            'urutan' => (int) ($this->request->getPost('urutan') ?: 0),
        ]);
        return $this->response->setJSON(['success' => true, 'message' => 'Poin berhasil ditambahkan']);
    }

    public function update($id)
    {
        $this->model->update($id, [
            'grup'   => $this->request->getPost('grup'),
            'judul'  => $this->request->getPost('judul'),
            'icon'   => $this->request->getPost('icon'),
            'teks'   => $this->request->getPost('teks'),
            'urutan' => (int) ($this->request->getPost('urutan') ?: 0),
        ]);
        return $this->response->setJSON(['success' => true, 'message' => 'Poin berhasil diupdate']);
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return $this->response->setJSON(['success' => true, 'message' => 'Poin berhasil dihapus']);
    }
}
