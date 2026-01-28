<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// --- 1. FRONTEND (PUBLIK) ---
$routes->get('/', 'Persib::index'); 
$routes->get('persib/jadwal', 'Persib::jadwal'); 
$routes->get('persib/berita', 'Persib::berita');
$routes->get('persib/media', 'Persib::berita'); 
$routes->get('persib/view_news/(:num)', 'Persib::view_news/$1'); 
$routes->get('persib/sejarah', 'Persib::sejarah'); 
$routes->get('persib/mitra', 'Persib::mitra'); 
$routes->get('persib/klasemen', 'Persib::klasemen'); 
$routes->get('persib/kontak', 'Persib::kontak'); 
$routes->get('persib/galeri', 'Persib::galeri');

// --- 2. AUTH (LOGIN & LOGOUT) ---
$routes->get('login', 'Auth::login'); 
$routes->get('register', 'Auth::register');
$routes->post('auth/check', 'Auth::authCheck'); 
$routes->post('auth/saveRegister', 'Auth::saveRegister'); 
$routes->get('logout', 'Auth::logout'); 

// --- 3. BACKEND (ADMIN) ---
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    
    // Dashboard Utama
    $routes->get('/', 'Admin::dashboard/berita'); 
    $routes->get('dashboard', 'Admin::dashboard/berita');

    // Tampilan Utama (Gunakan ini untuk Tambah & Edit)
    $routes->get('galeri', 'Admin::galeri'); 
    $routes->get('galeri/edit/(:num)', 'Admin::galeri/$1'); 
    $routes->post('saveGaleri', 'Admin::saveGaleri'); 
    $routes->get('deleteGaleri/(:num)', 'Admin::deleteGaleri/$1');

    // --- B. RUTE POST (SIMPAN/UPDATE) ---
    $routes->post('saveBerita', 'Admin::saveBerita'); 
    $routes->post('saveJadwal', 'Admin::saveJadwal'); 
    $routes->post('saveSejarah', 'Admin::saveSejarah'); 
    $routes->post('saveMitra', 'Admin::saveMitra'); 
    $routes->post('saveKlasemen', 'Admin::saveKlasemen'); 

    // --- C. RUTE DELETE (GET) ---
    $routes->get('deleteBerita/(:num)', 'Admin::deleteBerita/$1'); 
    $routes->get('deleteJadwal/(:num)', 'Admin::deleteJadwal/$1'); 
    $routes->get('deleteSejarah/(:num)', 'Admin::deleteSejarah/$1'); 
    $routes->get('deleteMitra/(:num)', 'Admin::deleteMitra/$1'); 
    $routes->get('deleteKlasemen/(:num)', 'Admin::deleteKlasemen/$1'); 

    // --- D. RUTE NAVIGASI DINAMIS ---
    // Tetap di paling bawah
    $routes->get('(:segment)', 'Admin::dashboard/$1'); 
});