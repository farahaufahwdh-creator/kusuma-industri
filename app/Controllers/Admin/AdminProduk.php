<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProdukModel;
use CodeIgniter\HTTP\ResponseInterface;

class AdminProduk extends BaseController
{
    protected ProdukModel $model;

    public function __construct()
    {
        $this->model = new ProdukModel();
    }

    public function index()
    {
        return view('admin/produk/index', [
            'title'  => 'Kelola Produk',
            'produk' => $this->model->findAllDecoded(),
        ]);
    }

    /**
     * Simpan varian: dari form dikirim array paralel
     *   varian_nama[], varian_ukuran[], varian_gambar_lama[] (path lama, hidden input)
     * dan file varian_gambar[] (kalau user upload foto baru untuk varian itu).
     * Kalau gak upload foto baru, dipertahankan pakai varian_gambar_lama.
     */
    private function prosesVarian(): array
    {
        $namaArr   = $this->request->getPost('varian_nama') ?? [];
        $ukuranArr = $this->request->getPost('varian_ukuran') ?? [];
        $lamaArr   = $this->request->getPost('varian_gambar_lama') ?? [];
        $files     = $this->request->getFileMultiple('varian_gambar') ?? [];

        $varian = [];
        foreach ($namaArr as $i => $nama) {
            if (trim($nama) === '') continue;

            $gambar = $lamaArr[$i] ?? '';
            if (isset($files[$i]) && $files[$i]->isValid() && ! $files[$i]->hasMoved()) {
                $newName = $files[$i]->getRandomName();
                $files[$i]->move(FCPATH . 'Upload/produk/', $newName);
                $gambar = 'Upload/produk/' . $newName;
            }

            $varian[] = [
                'nama'   => $nama,
                'ukuran' => $ukuranArr[$i] ?? '',
                'gambar' => $gambar,
            ];
        }
        return $varian;
    }

    public function store()
    {
        $varian = $this->prosesVarian();

        $this->model->insert([
            'nama'        => $this->request->getPost('nama'),
            'kategori'    => $this->request->getPost('kategori'),
            'kemasan'     => $this->request->getPost('kemasan'),
            'harga'       => $this->request->getPost('harga'),
            'harga_coret' => $this->request->getPost('harga_coret') ?: null,
            'varian'      => json_encode($varian),
            'urutan'      => (int) ($this->request->getPost('urutan') ?: 0),
        ]);

        return $this->response->setJSON(['success' => true, 'message' => 'Produk berhasil ditambahkan']);
    }

    public function update($id)
    {
        $varian = $this->prosesVarian();

        $this->model->update($id, [
            'nama'        => $this->request->getPost('nama'),
            'kategori'    => $this->request->getPost('kategori'),
            'kemasan'     => $this->request->getPost('kemasan'),
            'harga'       => $this->request->getPost('harga'),
            'harga_coret' => $this->request->getPost('harga_coret') ?: null,
            'varian'      => json_encode($varian),
            'urutan'      => (int) ($this->request->getPost('urutan') ?: 0),
        ]);

        return $this->response->setJSON(['success' => true, 'message' => 'Produk berhasil diupdate']);
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return $this->response->setJSON(['success' => true, 'message' => 'Produk berhasil dihapus']);
    }
}
