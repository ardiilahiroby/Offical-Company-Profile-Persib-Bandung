<?php

namespace App\Models;

use CodeIgniter\Model;

class SejarahModel extends Model
{
    protected $table            = 'sejarah';
    protected $primaryKey       = 'id';
    // SESUAIKAN DENGAN GAMBAR DATABASE ANDA
    protected $allowedFields    = ['judul_sejarah', 'konten_sejarah', 'gambar_sejarah'];
}