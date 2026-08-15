<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\GaleriModel;

class AdminGaleri extends BaseController
{
    protected GaleriModel $model;
    public function __construct() { $this->model = new GaleriModel(); }

    public function index()
    {
        return view('admin/galeri/index', ['title' => 'Galeri', 'items' => $this->model->orderBy('urutan', 'ASC')->findAll()]);
    }

    private function uploadIfAny(?string $existing = null): string
    {
        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid()) {
            $name = $file->getRandomName();
            $file->move(FCPATH . 'Upload/galeri/', $name);
            return 'Upload/galeri/' . $name;
        }
        return $existing ?? '';
    }

    public function store()
    {
        $this->model->insert([
            'judul'    => $this->request->getPost('judul'),
            'kategori' => $this->request->getPost('kategori'),
            'gambar'   => $this->uploadIfAny(),
            'urutan'   => (int) ($this->request->getPost('urutan') ?: 0),
        ]);
        return $this->response->setJSON(['success' => true, 'message' => 'Foto berhasil ditambahkan']);
    }

    public function update($id)
    {
        $old = $this->model->find($id);
        $this->model->update($id, [
            'judul'    => $this->request->getPost('judul'),
            'kategori' => $this->request->getPost('kategori'),
            'gambar'   => $this->uploadIfAny($old['gambar'] ?? ''),
            'urutan'   => (int) ($this->request->getPost('urutan') ?: 0),
        ]);
        return $this->response->setJSON(['success' => true, 'message' => 'Foto berhasil diupdate']);
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return $this->response->setJSON(['success' => true, 'message' => 'Foto berhasil dihapus']);
    }
}
