<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\SejarahModel;
use App\Models\PengaturanModel;

class AdminSejarah extends BaseController
{
    protected SejarahModel $model;
    public function __construct() { $this->model = new SejarahModel(); }

    public function index()
    {
        return view('admin/sejarah/index', [
            'title'      => 'Sejarah',
            'items'      => $this->model->orderBy('urutan', 'ASC')->findAll(),
            'pengaturan' => (new PengaturanModel())->getSingle(),
        ]);
    }

    public function store()
    {
        $this->model->insert([
            'tahun'  => $this->request->getPost('tahun'),
            'teks'   => $this->request->getPost('teks'),
            'urutan' => (int) ($this->request->getPost('urutan') ?: 0),
        ]);
        return $this->response->setJSON(['success' => true, 'message' => 'Sejarah berhasil ditambahkan']);
    }

    public function update($id)
    {
        $this->model->update($id, [
            'tahun'  => $this->request->getPost('tahun'),
            'teks'   => $this->request->getPost('teks'),
            'urutan' => (int) ($this->request->getPost('urutan') ?: 0),
        ]);
        return $this->response->setJSON(['success' => true, 'message' => 'Sejarah berhasil diupdate']);
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return $this->response->setJSON(['success' => true, 'message' => 'Sejarah berhasil dihapus']);
    }

    /**
     * Upload/ganti 1 foto yang dipakai di samping list sejarah
     * di halaman depan. Disimpan di tabel pengaturan kolom sejarah_gambar.
     */
    public function gambar()
    {
        $file = $this->request->getFile('sejarah_gambar');
        if (! $file || ! $file->isValid()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Pilih foto dulu']);
        }

        $newName = $file->getRandomName();
        $file->move(FCPATH . 'Upload/sejarah/', $newName);

        $pengaturanModel = new PengaturanModel();
        $row = $pengaturanModel->getSingle();
        $pengaturanModel->update($row['id'], ['sejarah_gambar' => 'Upload/sejarah/' . $newName]);

        return $this->response->setJSON(['success' => true, 'message' => 'Foto berhasil diganti']);
    }
}
