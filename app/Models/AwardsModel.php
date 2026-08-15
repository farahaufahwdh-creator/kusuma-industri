<?php
namespace App\Models;
use CodeIgniter\Model;

class AwardsModel extends Model
{
    protected $table = 'awards';
    protected $primaryKey = 'id';
    protected $allowedFields = ['judul', 'gambar', 'teks'];
    protected $useTimestamps = true;
    protected $returnType = 'array';
}
