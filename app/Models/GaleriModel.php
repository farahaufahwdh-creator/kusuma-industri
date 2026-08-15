<?php
namespace App\Models;
use CodeIgniter\Model;

class GaleriModel extends Model
{
    protected $table = 'galeri';
    protected $primaryKey = 'id';
    protected $allowedFields = ['judul', 'kategori', 'gambar', 'urutan'];
    protected $useTimestamps = true;
    protected $returnType = 'array';
}
