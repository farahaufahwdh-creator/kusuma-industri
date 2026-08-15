<?php
namespace App\Models;
use CodeIgniter\Model;

/**
 * Judul (eyebrow/judul/subjudul) tiap section yang ada di navbar,
 * biar bisa diedit lewat admin tanpa ubah kode.
 */
class SectionHeadingModel extends Model
{
    protected $table         = 'section_heading';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['slug', 'eyebrow', 'judul', 'subjudul'];
    protected $returnType    = 'array';

    /** Ambil semua, dikembalikan dalam bentuk [slug => [...]] biar gampang dipanggil di view: $heading['tentang']['judul'] */
    public function getAllKeyed(): array
    {
        $rows = $this->findAll();
        $out = [];
        foreach ($rows as $r) {
            $out[$r['slug']] = $r;
        }
        return $out;
    }
}
