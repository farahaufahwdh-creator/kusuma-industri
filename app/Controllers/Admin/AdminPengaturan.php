<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\PengaturanModel;

class AdminPengaturan extends BaseController
{
    protected PengaturanModel $model;
    public function __construct() { $this->model = new PengaturanModel(); }

    public function index()
    {
        return view('admin/pengaturan/index', ['title' => 'Pengaturan Situs', 'data' => $this->model->getSingle()]);
    }

    public function update()
    {
        $fields = ['nama_pt','brand','tagline','deskripsi','alamat','telepon_free','whatsapp',
                   'ig1_handle','ig1_url','ig2_handle','ig2_url','maps_query'];
        $data = ['updated_at' => date('Y-m-d H:i:s')];
        foreach ($fields as $f) $data[$f] = $this->request->getPost($f);

        $this->model->getSingle(); // pastikan baris id=1 ada
        $this->model->update(1, $data);

        return $this->response->setJSON(['success' => true, 'message' => 'Pengaturan berhasil disimpan']);
    }
}
