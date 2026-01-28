<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table      = 'admin'; // Harus sama dengan nama di phpMyAdmin
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'password', 'nama_lengkap']; // Harus sesuai kolom di DB
}