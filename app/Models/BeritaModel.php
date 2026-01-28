<?php

namespace App\Models;

use CodeIgniter\Model;

class BeritaModel extends Model
{
    protected $table            = 'berita';
    protected $primaryKey       = 'id';
    // Sesuai dengan gambar database berita Anda
    protected $allowedFields    = ['judul', 'isi_berita', 'gambar', 'status'];
}