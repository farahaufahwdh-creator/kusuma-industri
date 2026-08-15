<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\AwardsModel;

class AdminAwards extends BaseController
{
    protected AwardsModel $model;
    public function __construct() { $this->model = new AwardsModel(); }

    public function index()
    {
        return view('admin/awards/index', ['title' => 'Awards', 'items' => $this->model->findAll()]);
    }

    private function uploadIfAny(?string $existing = null): string
    {
        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid()) {
            $name = $file->getRandomName();
            $file->move(FCPATH . 'Upload/awards/', $name);
            return 'Upload/awards/' . $name;
        }
        return $existing ?? '';
    }

    public function store()
    {
        $this->model->insert([
            'judul'  => $this->request->getPost('judul'),
            'teks'   => $this->request->getPost('teks'),
            'gambar' => $this->uploadIfAny(),
        ]);
        return $this->response->setJSON(['success' => true, 'message' => 'Award berhasil ditambahkan']);
    }

    public function update($id)
    {
        $old = $this->model->find($id);
        $this->model->update($id, [
            'judul'  => $this->request->getPost('judul'),
            'teks'   => $this->request->getPost('teks'),
            'gambar' => $this->uploadIfAny($old['gambar'] ?? ''),
        ]);
        return $this->response->setJSON(['success' => true, 'message' => 'Award berhasil diupdate']);
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return $this->response->setJSON(['success' => true, 'message' => 'Award berhasil dihapus']);
    }
}
