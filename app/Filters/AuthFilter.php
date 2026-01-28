<?php 

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface 
{
    /**
     * Mengecek sesi sebelum mengakses rute admin.
     */
    public function before(RequestInterface $request, $arguments = null) 
    {
        // Sesuaikan 'logged_in' dengan session yang diset di Controller Auth
        if (!session()->get('logged_in')) {
            return redirect()->to(site_url('login'))
                             ->with('msg', 'Sesi berakhir atau Anda belum login. Silakan login kembali.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) 
    {
        // Tidak diperlukan logika setelah request untuk filter auth ini
    }
}