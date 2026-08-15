<?php
namespace App\Models;
use CodeIgniter\Model;

class KeunggulanModel extends Model
{
    protected $table = 'keunggulan';
    protected $primaryKey = 'id';
    protected $allowedFields = ['grup', 'judul', 'icon', 'teks', 'urutan'];
    protected $useTimestamps = true;
    protected $returnType = 'array';

    public function byGrup(string $grup): array
    {
        return $this->where('grup', $grup)->orderBy('urutan', 'ASC')->findAll();
    }
}
