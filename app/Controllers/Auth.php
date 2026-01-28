<?php

namespace App\Controllers;

use App\Models\AdminModel;

class Auth extends BaseController
{
    public function login()
    {
        // Jika sudah login, langsung lempar ke backend
        if (session()->get('logged_in')) {
            return redirect()->to(site_url('admin/berita'));
        }
        return view('auth/login');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function authCheck()
    {
        $session = session();
        $model = new AdminModel();
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        $user = $model->where('username', $username)->first();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $sessionData = [
                    'id'           => $user['id'],
                    'username'     => $user['username'],
                    'nama_lengkap' => $user['nama_lengkap'],
                    'logged_in'    => TRUE
                ];
                $session->set($sessionData);

                // Pesan Flashdata untuk memicu SweetAlert di Backend
                $session->setFlashdata('msg', 'Selamat Datang Kembali, ' . $user['nama_lengkap'] . '!');
                
                // PERBAIKAN: Langsung arahkan ke Dashboard Admin
                return redirect()->to(site_url('admin/berita')); 
            } else {
                $session->setFlashdata('msg', 'Password yang Anda masukkan salah!');
                return redirect()->to(site_url('login'));
            }
        } else {
            $session->setFlashdata('msg', 'Username atau Email tidak terdaftar!');
            return redirect()->to(site_url('login'));
        }
    }

    public function saveRegister()
    {
        $model = new AdminModel();
        
        $username = $this->request->getVar('username');
        $check = $model->where('username', $username)->first();
        
        if ($check) {
            session()->setFlashdata('msg', 'Maaf, Username/Email sudah digunakan!');
            return redirect()->back()->withInput();
        }

        $data = [
            'username'     => $username,
            'nama_lengkap' => $this->request->getVar('nama_lengkap'),
            'password'     => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
        ];

        $model->save($data);
        
        session()->setFlashdata('msg', 'Pendaftaran Berhasil! Silakan login menggunakan akun baru Anda.');
        return redirect()->to(site_url('login'));
    }

    public function logout()
    {
        session()->destroy();
        
        // Mulai sesi baru hanya untuk mengirim pesan Flashdata
        $session = session();
        $session->setFlashdata('msg', 'Anda telah berhasil keluar dari sistem.');
        return redirect()->to(site_url('login'));
    }
}