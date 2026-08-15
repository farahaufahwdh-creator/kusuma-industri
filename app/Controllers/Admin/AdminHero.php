<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\HeroModel;

class AdminHero extends BaseController
{
    protected HeroModel $model;
    public function __construct() { $this->model = new HeroModel(); }

    public function index()
    {
        return view('admin/hero/index', ['title' => 'Hero Slide (Home)', 'items' => $this->model->orderBy('urutan', 'ASC')->findAll()]);
    }

    public function store()
    {
        $file = $this->request->getFile('gambar');
        $path = '';
        if ($file && $file->isValid()) {
            $name = $file->getRandomName();
            $file->move(FCPATH . 'Upload/hero/', $name);
            $path = 'Upload/hero/' . $name;
        }
        $this->model->insert(['gambar' => $path, 'urutan' => (int) ($this->request->getPost('urutan') ?: 0)]);
        return $this->response->setJSON(['success' => true, 'message' => 'Slide berhasil ditambahkan']);
    }

    public function update($id)
    {
        $data = ['urutan' => (int) ($this->request->getPost('urutan') ?: 0)];
        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid()) {
            $name = $file->getRandomName();
            $file->move(FCPATH . 'Upload/hero/', $name);
            $data['gambar'] = 'Upload/hero/' . $name;
        }
        $this->model->update($id, $data);
        return $this->response->setJSON(['success' => true, 'message' => 'Slide berhasil diupdate']);
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return $this->response->setJSON(['success' => true, 'message' => 'Slide berhasil dihapus']);
    }
}
