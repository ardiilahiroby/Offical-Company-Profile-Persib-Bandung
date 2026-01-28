<?php

namespace App\Controllers;

// Import semua model yang dibutuhkan
use App\Models\BeritaModel;
use App\Models\JadwalModel;
use App\Models\KlasemenModel;
use App\Models\SejarahModel;
use App\Models\MitraModel;
use App\Models\GaleriModel;

class Admin extends BaseController
{
    /**
     * Dashboard Utama Admin
     * Menangani navigasi menu secara dinamis
     */
   public function dashboard($page = 'berita')
{
    $data = [
        'title' => 'Dashboard Admin - ' . ucfirst($page),
        'page'  => $page,
        'nama_admin' => session()->get('nama')
    ];

    // Memanggil data berdasarkan halaman yang dipilih
    switch ($page) {
        case 'berita':
            // Ubah 'list' menjadi 'berita' agar sesuai dengan foreach di berita.php
            $data['berita'] = (new BeritaModel())->orderBy('id', 'DESC')->findAll();
            break;
            
        case 'jadwal':
            $data['jadwal'] = (new JadwalModel())->orderBy('tanggal', 'ASC')->findAll();
            break;
            
        case 'sejarah':
            // Jika di sejarah.php anda pakai foreach($list as $l), biarkan 'list'
            $data['list'] = (new SejarahModel())->findAll();
            break;
            
        case 'mitra':
            // Jika di mitra.php anda pakai foreach($list as $l), biarkan 'list'
            $data['list'] = (new MitraModel())->findAll();
            break;
            
        case 'klasemen':
            // Jika di klasemen.php anda pakai foreach($list as $l), biarkan 'list'
            $data['list'] = (new KlasemenModel())->orderBy('poin', 'DESC')->findAll();
            break;
            
        case 'galeri':
                // Mengambil data galeri untuk ditampilkan di Back-End
                $data['list'] = (new GaleriModel())->orderBy('id', 'DESC')->findAll();
                break;

        default:
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    return view('admin/dashboard', $data);
}

    // --- 1. FITUR CRUD BERITA ---
    // --- LOGIKA BERITA ---
public function saveBerita()
{
    $model = new \App\Models\BeritaModel();
    $id = $this->request->getVar('id');
    $file = $this->request->getFile('gambar');

    // Menghilangkan input status dari request dan memaksa nilainya menjadi 'Tayang'
    $data = [
        'judul'      => $this->request->getVar('judul'),
        'isi_berita' => $this->request->getVar('isi_berita'),
        'status'     => 'Tayang', // Otomatis Tayang
    ];

    // Logika Upload Gambar
    if ($file && $file->isValid() && !$file->hasMoved()) {
        $namaFile = $file->getRandomName();
        $file->move('uploads/berita', $namaFile);
        $data['gambar'] = $namaFile;

        // Jika mode edit, hapus gambar lama dari folder
        if ($id) {
            $old = $model->find($id);
            if (!empty($old['gambar']) && file_exists('uploads/berita/' . $old['gambar'])) {
                @unlink('uploads/berita/' . $old['gambar']);
            }
        }
    }

    // Eksekusi Simpan atau Update
    if ($id) {
        $model->update($id, $data);
        $msg = 'Berita berhasil diperbarui!';
    } else {
        $model->save($data);
        $msg = 'Berita berhasil ditambahkan!';
    }

    return redirect()->to(base_url('admin/berita'))->with('msg', $msg);
}

public function deleteBerita($id = null)
{
    if (!$id) return redirect()->to(base_url('admin/berita'));

    $model = new \App\Models\BeritaModel();
    $data = $model->find($id);

    if ($data) {
        // Hapus file fisik gambar jika ada
        if (!empty($data['gambar']) && file_exists('uploads/berita/' . $data['gambar'])) {
            @unlink('uploads/berita/' . $data['gambar']);
        }
        
        $model->delete($id);
        // Menggunakan site_url untuk konsistensi pop-up hapus
        return redirect()->to(site_url('admin/berita'))->with('msg', 'Berita berhasil dihapus!');
    }

    return redirect()->to(site_url('admin/berita'))->with('err', 'Data tidak ditemukan!');
}
    // --- 2. FITUR CRUD JADWAL ---
    public function saveJadwal()
    {
        $model = new JadwalModel();
        $id = $this->request->getVar('id');
        $file = $this->request->getFile('logo_lawan');

        $data = [
            'lawan'           => $this->request->getVar('lawan'),
            'tanggal'         => $this->request->getVar('tanggal'),
            'stadion'         => $this->request->getVar('stadion'),
            'skor'    => $this->request->getPost('skor'),
            'kandang_tandang' => $this->request->getVar('kandang_tandang'),
        ];

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $namaFile = $file->getRandomName();
            $file->move('uploads/tim', $namaFile);
            $data['logo_lawan'] = $namaFile;

            if ($id) {
                $old = $model->find($id);
                if (!empty($old['logo_lawan'])) @unlink('uploads/tim/' . $old['logo_lawan']);
            }
        }

        $id ? $model->update($id, $data) : $model->save($data);
        return redirect()->to(base_url('admin/jadwal'))->with('msg', 'Jadwal berhasil disimpan!');
    }

    public function deleteJadwal($id)
    {
        $model = new JadwalModel();
        $data = $model->find($id);
        if ($data) {
            if (!empty($data['logo_lawan'])) @unlink('uploads/tim/' . $data['logo_lawan']);
            $model->delete($id);
        }
        return redirect()->to(base_url('admin/jadwal'))->with('msg', 'Jadwal dihapus!');
    }

    // --- 3. FITUR CRUD KLASEMEN (OTOMATIS HITUNG POIN) ---
    // --- FITUR SIMPAN KLASEMEN ---
public function saveKlasemen()
{
    $model = new \App\Models\KlasemenModel();
    $id = $this->request->getVar('id');
    $file = $this->request->getFile('logo_klub'); // Sesuaikan name input jika diubah

    $w = (int)$this->request->getVar('menang');
    $d = (int)$this->request->getVar('seri');
    $l = (int)$this->request->getVar('kalah');
    
    $main = $w + $d + $l;
    $poin = ($w * 3) + ($d * 1);

    $data = [
        'nama_klub' => $this->request->getVar('nama_klub'), // Sesuaikan kolom DB
        'menang'    => $w,
        'seri'      => $d,
        'kalah'     => $l,
        'main'      => $main,
        'poin'      => $poin
    ];

    if ($file && $file->isValid() && !$file->hasMoved()) {
        $namaLogo = $file->getRandomName();
        $file->move('uploads/tim', $namaLogo);
        $data['logo_klub'] = $namaLogo; // Sesuaikan kolom DB
        
        if ($id) {
            $old = $model->find($id);
            if (!empty($old['logo_klub']) && file_exists('uploads/tim/' . $old['logo_klub'])) {
                @unlink('uploads/tim/' . $old['logo_klub']);
            }
        }
    }

    if ($id) {
        $model->update($id, $data);
        $msg = "Data klub berhasil diperbarui!";
    } else {
        $model->save($data);
        $msg = "Klub berhasil ditambahkan!";
    }

    return redirect()->to(site_url('admin/klasemen'))->with('msg', $msg);
}

    public function deleteKlasemen($id)
    {
        $model = new KlasemenModel();
        $data = $model->find($id);
        if ($data) {
            if (!empty($data['logo_tim'])) @unlink('uploads/tim/' . $data['logo_tim']);
            $model->delete($id);
        }
        return redirect()->to(base_url('admin/klasemen'))->with('msg', 'Data klasemen dihapus!');
    }

    // --- 4. FITUR CRUD SEJARAH ---
    public function saveSejarah()
{
    $model = new \App\Models\SejarahModel();
    $id = $this->request->getVar('id');
    $file = $this->request->getFile('gambar_sejarah');

    $data = [
        'judul_sejarah'  => $this->request->getVar('judul_sejarah'),
        'konten_sejarah' => $this->request->getVar('konten_sejarah'),
    ];

    // Logika Upload Gambar
    if ($file && $file->isValid() && !$file->hasMoved()) {
        $namaFile = $file->getRandomName();
        $file->move('uploads/sejarah', $namaFile);
        $data['gambar_sejarah'] = $namaFile;

        // Hapus gambar lama jika sedang update (Edit)
        if ($id) {
            $old = $model->find($id);
            if (!empty($old['gambar_sejarah']) && file_exists('uploads/sejarah/' . $old['gambar_sejarah'])) {
                @unlink('uploads/sejarah/' . $old['gambar_sejarah']);
            }
        }
    }

    // Eksekusi Database
    if ($id) {
        $model->update($id, $data);
        $msg = "Sejarah berhasil diperbarui!";
    } else {
        $model->save($data);
        $msg = "Sejarah berhasil ditambahkan!";
    }

    // Gunakan site_url agar redirect ke dashboard admin/sejarah berjalan mulus
    return redirect()->to(site_url('admin/sejarah'))->with('msg', $msg);
}

public function deleteSejarah($id = null)
{
    if (!$id) return redirect()->to(site_url('admin/sejarah'));

    $model = new \App\Models\SejarahModel();
    $data = $model->find($id);

    if ($data) {
        // Hapus file fisik agar folder uploads tidak penuh
        if (!empty($data['gambar_sejarah']) && file_exists('uploads/sejarah/' . $data['gambar_sejarah'])) {
            @unlink('uploads/sejarah/' . $data['gambar_sejarah']);
        }
        
        $model->delete($id);
        return redirect()->to(site_url('admin/sejarah'))->with('msg', 'Data sejarah berhasil dihapus!');
    }

    return redirect()->to(site_url('admin/sejarah'))->with('err', 'Data tidak ditemukan!');
}
    // --- 5. FITUR CRUD MITRA ---
    public function saveMitra()
{
    $model = new \App\Models\MitraModel();
    $id = $this->request->getVar('id');
    $file = $this->request->getFile('logo_perusahaan');

    $data = [
        'nama_perusahaan' => $this->request->getVar('nama_perusahaan'),
        'kategori'        => $this->request->getVar('kategori'),
        'link_web'        => $this->request->getVar('link_web'),
    ];

    if ($file && $file->isValid() && !$file->hasMoved()) {
        $namaFile = $file->getRandomName();
        $file->move('uploads/mitra', $namaFile);
        $data['logo_perusahaan'] = $namaFile;

        if ($id) {
            $old = $model->find($id);
            if (!empty($old['logo_perusahaan']) && file_exists('uploads/mitra/' . $old['logo_perusahaan'])) {
                @unlink('uploads/mitra/' . $old['logo_perusahaan']);
            }
        }
    }

    $id ? $model->update($id, $data) : $model->save($data);
    return redirect()->to(site_url('admin/mitra'))->with('msg', 'Data mitra berhasil disimpan!');
}

    public function deleteMitra($id)
    {
        $model = new MitraModel();
        $data = $model->find($id);
        if ($data) {
            if (!empty($data['logo_perusahaan'])) @unlink('uploads/mitra/' . $data['logo_perusahaan']);
            $model->delete($id);
        }
        return redirect()->to(base_url('admin/mitra'))->with('msg', 'Mitra dihapus!');
    }

 // Fungsi Tampilan (Bisa nampil biasa atau nampil data buat diedit)
public function galeri($id = null)
{
    $model = new \App\Models\GaleriModel();
    $data = [
        'title' => 'Kelola Galeri Foto',
        'page'  => 'galeri',
        'list'  => $model->orderBy('id', 'DESC')->findAll(),
        'edit'  => $id ? $model->find($id) : null // Jika ada ID, ambil data buat diisi ke form
    ];
    return view('admin/dashboard', $data);
}

// Logika Save & Update (Disatukan)
public function saveGaleri()
{
    $model = new \App\Models\GaleriModel();
    $id = $this->request->getPost('id'); // Ambil ID jika ada (untuk edit)
    $file = $this->request->getFile('file_gambar');

    $data = [
        'nama_gambar' => $this->request->getPost('nama_gambar'),
        'kategori'    => $this->request->getPost('kategori'),
    ];

    if ($file && $file->isValid() && !$file->hasMoved()) {
        $newName = $file->getRandomName();
        $file->move('assets/img/galeri', $newName);
        $data['nama_file'] = $newName;

        // Hapus foto lama jika sedang edit
        if ($id) {
            $old = $model->find($id);
            if (file_exists('assets/img/galeri/' . $old['nama_file'])) {
                unlink('assets/img/galeri/' . $old['nama_file']);
            }
        }
    }

    if ($id) {
        $model->update($id, $data);
        $msg = 'Foto berhasil diperbarui!';
    } else {
        $model->save($data);
        $msg = 'Foto berhasil ditambahkan!';
    }

    return redirect()->to(base_url('admin/galeri'))->with('msg', $msg);
}

public function deleteGaleri($id = null)
{
    // 1. Cek apakah ID ada
    if ($id === null) {
        return redirect()->to(base_url('admin/galeri'));
    }

    $model = new \App\Models\GaleriModel();
    $data = $model->find($id);

    if ($data) {
        // 2. Hapus file fisik di folder public/assets/img/galeri
        $filePath = FCPATH . 'assets/img/galeri/' . $data['nama_file'];
        if (file_exists($filePath)) {
            @unlink($filePath);
        }

        // 3. Hapus data di database
        $model->delete($id);

        return redirect()->to(base_url('admin/galeri'))->with('msg', 'Foto berhasil dihapus!');
    }

    return redirect()->to(base_url('admin/galeri'))->with('err', 'Data tidak ditemukan!');
}

}