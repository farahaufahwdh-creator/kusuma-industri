<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\CabangModel;

class AdminCabang extends BaseController
{
    protected CabangModel $model;
    public function __construct() { $this->model = new CabangModel(); }

    public function index()
    {
        return view('admin/cabang/index', ['title' => 'Cabang & Distributor', 'items' => $this->model->findAll()]);
    }

    private function payload(): array
    {
        return [
            'nama'    => $this->request->getPost('nama'),
            'alamat'  => $this->request->getPost('alamat'),
            'telepon' => $this->request->getPost('telepon'),
            'pic'     => $this->request->getPost('pic'),
        ];
    }

    public function store()
    {
        $this->model->insert($this->payload());
        return $this->response->setJSON(['success' => true, 'message' => 'Cabang berhasil ditambahkan']);
    }

    public function update($id)
    {
        $this->model->update($id, $this->payload());
        return $this->response->setJSON(['success' => true, 'message' => 'Cabang berhasil diupdate']);
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return $this->response->setJSON(['success' => true, 'message' => 'Cabang berhasil dihapus']);
    }
}
