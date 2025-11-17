<?php namespace App\Models;

use CodeIgniter\Model;

class BiodataModel extends Model
{
    protected $table      = 'biodata';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'alamat', 'email', 'telepon', 'deskripsi', 'foto', 'tanggal_lahir'];

    public function getMyData()
    {
        return $this->find(1); // Ambil data dengan ID 1
    }
}