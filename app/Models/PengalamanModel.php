<?php namespace App\Models;

use CodeIgniter\Model;

class PengalamanModel extends Model
{
    protected $table      = 'pengalaman';
    protected $primaryKey = 'id';
    protected $allowedFields = ['biodata_id', 'posisi', 'perusahaan', 'tahun_mulai', 'tahun_selesai', 'deskripsi'];

    public function getPengalaman($biodataId = 1)
    {
        // Ambil dan urutkan dari yang terbaru
        return $this->where('biodata_id', $biodataId)->orderBy('tahun_mulai', 'DESC')->findAll();
    }
}