<?php 

namespace App\Controllers;

use App\Models\BeritaModel;
use App\Models\JadwalModel;
use App\Models\KlasemenModel;
use App\Models\SejarahModel;
use App\Models\MitraModel;
use App\Models\GaleriModel;

class Persib extends BaseController {

    // Halaman Beranda (Menampilkan semua ringkasan data)
    public function index() {
        $data = [
            'title'    => 'Official Persib Website',
            'berita'   => (new BeritaModel())->orderBy('id', 'DESC')->findAll(3),
            'jadwal'   => (new JadwalModel())->orderBy('tanggal', 'ASC')->findAll(),
            'klasemen' => (new KlasemenModel())->orderBy('poin', 'DESC')->findAll(),
            'sejarah'  => (new SejarahModel())->findAll(), 
            'mitra'    => (new MitraModel())->findAll(),
            'galeri'   => (new GaleriModel())->orderBy('id', 'DESC')->findAll(4),
        ];
        return view('persib/index', $data);
    }
    
 // Fungsi untuk menampilkan daftar semua berita
public function berita() {
    $model = new \App\Models\BeritaModel();
    $data = [
        'title'  => 'Berita Terbaru - PERSIB',
        'berita' => $model->where('status', 'Tayang')->orderBy('id', 'DESC')->findAll(), // Pastikan status Tayang agar muncul
    ];
    return view('persib/berita', $data); // Pastikan file ada di app/Views/persib/berita.php
}

// Fungsi untuk menampilkan detail berita saat diklik "Selengkapnya"
public function view_news($id) {
    $model = new \App\Models\BeritaModel();
    $data['berita'] = $model->find($id); // Cari berdasarkan ID

    if (!$data['berita']) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(); // Lempar 404 jika ID tidak ada
    }

    return view('persib/view_news', $data); // Pastikan file ada di app/Views/persib/view_news.php
}

    // Halaman Jadwal Lengkap
    public function jadwal() {
        $data = [
            'title'  => 'Jadwal Pertandingan - PERSIB',
            'jadwal' => (new JadwalModel())->orderBy('tanggal', 'ASC')->findAll(),
        ];
        return view('persib/jadwal', $data);
    }

    // Halaman Sejarah Klub
    public function sejarah() {
        $data = [
            'title'   => 'Sejarah Klub - PERSIB',
            'sejarah' => (new SejarahModel())->findAll(),
        ];
        return view('persib/sejarah', $data);
    }

    // Halaman Mitra / Sponsor
    public function mitra() {
        $data = [
            'title' => 'Mitra Resmi - PERSIB',
            'mitra' => (new MitraModel())->findAll(),
        ];
        return view('persib/mitra', $data);
    }

    // Halaman Klasemen Lengkap
    public function klasemen() {
        $data = [
            'title'    => 'Klasemen Liga - PERSIB',
            'klasemen' => (new KlasemenModel())->orderBy('poin', 'DESC')->findAll(),
        ];
        return view('persib/klasemen', $data);
    }

    // Halaman Kontak
    public function kontak() {
        $data = [
            'title' => 'Kontak Kami - PERSIB',
        ];
        return view('persib/kontak', $data);
    }

    // 2. FUNGSI BARU: Halaman Galeri 
    public function galeri()
{
    $model = new \App\Models\GaleriModel();
    $kategori = $this->request->getVar('kategori'); // Menangkap ?kategori=

    if ($kategori) {
        $galeri = $model->where('kategori', $kategori)->orderBy('id', 'DESC')->findAll();
    } else {
        $galeri = $model->orderBy('id', 'DESC')->findAll();
    }

    $data = [
        'title'  => 'Galeri Foto - PERSIB',
        'galeri' => $galeri,
        'uri'    => 'galeri' // Digunakan untuk deteksi active di navbar
    ];

    return view('persib/galeri', $data);
}
}