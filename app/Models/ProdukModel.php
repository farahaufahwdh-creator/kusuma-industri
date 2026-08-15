<?php
namespace App\Models;
use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'kategori', 'kemasan', 'harga', 'harga_coret', 'varian', 'urutan'];
    protected $useTimestamps = true;
    protected $returnType = 'array';

    /** Ambil semua produk + varian-nya udah di-decode dari JSON jadi array PHP */
    public function findAllDecoded(): array
    {
        $rows = $this->orderBy('urutan', 'ASC')->findAll();
        foreach ($rows as &$r) {
            $r['varian'] = json_decode($r['varian'] ?? '[]', true) ?: [];
        }
        return $rows;
    }
}
