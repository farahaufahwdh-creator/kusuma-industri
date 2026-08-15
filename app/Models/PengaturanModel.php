<?php
namespace App\Models;
use CodeIgniter\Model;

class PengaturanModel extends Model
{
    protected $table = 'pengaturan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama_pt',
        'brand',
        'tagline',
        'deskripsi',
        'alamat',
        'telepon_free',
        'whatsapp',
        'ig1_handle',
        'ig1_url',
        'ig2_handle',
        'ig2_url',
        'maps_query',
        'store_nama',
        'store_alamat',
        'store_jam',
        'store_telepon',
        'kenapa_gambar',
        'sejarah_gambar',
        'store_foto',
        'store_maps_url',
    ];
    protected $useTimestamps = false; // cuma updated_at, di-set manual
    protected $returnType = 'array';

    /** Selalu cuma 1 baris (id 1) — bikin kalau belum ada */
    public function getSingle(): array
    {
        $row = $this->find(1);
        if (! $row) {
            $this->insert(['id' => 1]);
            $row = $this->find(1);
        }
        return $row;
    }
    
}
