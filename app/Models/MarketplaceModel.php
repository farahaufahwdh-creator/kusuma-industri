<?php
namespace App\Models;
use CodeIgniter\Model;

class MarketplaceModel extends Model
{
    protected $table = 'marketplace';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'icon', 'url', 'urutan'];
    protected $useTimestamps = true;
    protected $returnType = 'array';
}
