<?php namespace App\Controllers;

use CodeIgniter\Controller;
// Tambahkan penggunaan Model
use App\Models\CvModel; 

class Cv extends Controller
{
    /**
     * @var CvModel
     */
    protected $cvModel;

    // Constructor untuk menginisialisasi Model
    public function __construct()
    {
        // Inisialisasi Model. Pastikan Anda membuat file Model ini!
        $this->cvModel = new CvModel(); 
    }

    // Method untuk menampilkan Halaman 1 (Intro)
    public function index()
    {
        // Mengambil data nama dari Model
        $biodata = $this->cvModel->getBiodata(); 

        $data = [
            'nama_user' => $biodata['nama'] ?? 'Pengguna',
        ];
        
        // REVISI PATH VIEW: Menyesuaikan dengan folder 'cv_scuii'
        return view('cv_scuii/intro', $data); 
    }

    // Method untuk menampilkan Halaman 2 (CV Lengkap)
    public function lengkap()
    {
        // **********************************************
        // PENGAMBILAN DATA DARI MODEL
        // **********************************************
        $data = [
            // Memanggil SEMUA fungsi dari Model untuk mendapatkan data
            'biodata'    => $this->cvModel->getBiodata(),
            'pendidikan' => $this->cvModel->getPendidikan(),
            'pengalaman' => $this->cvModel->getPengalaman(),
            'keahlian'   => $this->cvModel->getKeahlian(),
            'title'      => "Curriculum Vitae Try Suci Wulandari"
        ];
        
        // REVISI PATH VIEW: Menyesuaikan dengan folder 'cv_scuii'
        return view('cv_scuii/cv_lengkap', $data); 
    }
}