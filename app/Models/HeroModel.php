<?php
namespace App\Models;
use CodeIgniter\Model;

class HeroModel extends Model
{
    protected $table = 'industri_hero_slides';
    protected $primaryKey = 'id';
    protected $allowedFields = ['gambar', 'urutan'];
    protected $useTimestamps = true;
    protected $returnType = 'array';
}
