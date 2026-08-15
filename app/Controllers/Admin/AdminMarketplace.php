<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\MarketplaceModel;
use App\Models\PengaturanModel;

class AdminMarketplace extends BaseController
{
    protected MarketplaceModel $model;
    public function __construct() { $this->model = new MarketplaceModel(); }

    public function index()
    {
        return view('admin/marketplace/index', [
            'title'      => 'Marketplace & Outlet',
            'items'      => $this->model->orderBy('urutan', 'ASC')->findAll(),
            'pengaturan' => (new PengaturanModel())->getSingle(),
        ]);
    }

    private function payload(): array
    {
        return [
            'nama'   => $this->request->getPost('nama'),
            'icon'   => $this->request->getPost('icon'),
            'url'    => $this->request->getPost('url'),
            'urutan' => (int) ($this->request->getPost('urutan') ?: 0),
        ];
    }

    public function store()
    {
        $this->model->insert($this->payload());
        return $this->response->setJSON(['success' => true, 'message' => 'Marketplace berhasil ditambahkan']);
    }

    public function update($id)
    {
        $this->model->update($id, $this->payload());
        return $this->response->setJSON(['success' => true, 'message' => 'Marketplace berhasil diupdate']);
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return $this->response->setJSON(['success' => true, 'message' => 'Marketplace berhasil dihapus']);
    }

    /**
     * Info toko fisik/outlet (nama, alamat, jam buka, telepon) + foto
     * tempatnya — semua disimpan di tabel `pengaturan` (baris tunggal),
     * tapi diedit langsung dari sini biar gak nyebar ke halaman lain.
     */
    public function updateStore()
    {
        $pengaturanModel = new PengaturanModel();
        $row = $pengaturanModel->getSingle();

        $data = [
            'store_nama'     => $this->request->getPost('store_nama'),
            'store_alamat'   => $this->request->getPost('store_alamat'),
            'store_jam'      => $this->request->getPost('store_jam'),
            'store_telepon'  => $this->request->getPost('store_telepon'),
            'store_maps_url' => $this->request->getPost('store_maps_url'),
        ];

        $file = $this->request->getFile('store_foto');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'Upload/toko/', $newName);
            $data['store_foto'] = 'Upload/toko/' . $newName;
        }

        $pengaturanModel->update($row['id'], $data);

        return $this->response->setJSON(['success' => true, 'message' => 'Info outlet berhasil diupdate']);
    }
}
