<?php namespace App\Models;

use CodeIgniter\Model;

class CvModel extends Model
{
    // Hapus SEMUA data dummy (array statis) di file ini.
    
    public function getBiodata()
    {
        // Mengambil SATU baris dari tabel 'biodata'
        return $this->db->table('biodata')->get()->getRowArray();
    }
    
    public function getPendidikan()
    {
        // Mengambil SEMUA baris dari tabel 'pendidikan'
        return $this->db->table('pendidikan')->get()->getResultArray();
    }

    public function getPengalaman()
    {
        // Mengambil SEMUA baris dari tabel 'pengalaman'
        return $this->db->table('pengalaman')->get()->getResultArray();
    }

    public function getKeahlian()
    {
        // Mengambil SEMUA baris dari tabel 'keahlian'
        return $this->db->table('keahlian')->get()->getResultArray();
    }
}