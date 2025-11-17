<?php namespace App\Models;

use CodeIgniter\Model;

class KeahlianModel extends Model
{
    protected $table      = 'keahlian';
    protected $primaryKey = 'id';
    protected $allowedFields = ['biodata_id', 'nama_skill', 'level'];
    
    public function getKeahlian($biodataId = 1)
    {
        return $this->where('biodata_id', $biodataId)->findAll();
    }
}