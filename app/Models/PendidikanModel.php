<?php namespace App\Models;

use CodeIgniter\Model;

class PendidikanModel extends Model
{
    protected $table      = 'pendidikan';
    protected $primaryKey = 'id';
    protected $allowedFields = ['biodata_id', 'institusi', 'gelar', 'tahun_mulai', 'tahun_selesai'];
    
    public function getPendidikan($biodataId = 1)
    {
        // Ambil data yang berelasi dengan biodata_id = 1
        return $this->where('biodata_id', $biodataId)->findAll();
    }
}