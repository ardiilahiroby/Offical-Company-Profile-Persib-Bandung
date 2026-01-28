<?php

namespace App\Models;

use CodeIgniter\Model;

class KlasemenModel extends Model
{
    protected $table            = 'klasemen';
    protected $primaryKey       = 'id';
    // SESUAIKAN DENGAN GAMBAR DATABASE ANDA
    protected $allowedFields    = ['nama_klub', 'logo_klub', 'main', 'menang', 'seri', 'kalah', 'poin'];
}