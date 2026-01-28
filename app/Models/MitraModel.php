<?php

namespace App\Models;

use CodeIgniter\Model;

class MitraModel extends Model
{
    protected $table            = 'mitra';
    protected $primaryKey       = 'id';
    // SESUAIKAN DENGAN STRUKTUR DATABASE ANDA
    protected $allowedFields    = ['nama_perusahaan', 'logo_perusahaan', 'kategori', 'link_web'];
}