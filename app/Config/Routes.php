<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Route Default (Halaman Beranda)
$routes->get('/', 'Beranda::index');

// Route Tentang (Halaman Tentang)
$routes->get('/tentang', 'Beranda::tentang');

// Route Pengguna (Halaman Profil Pengguna)
$routes->get('/pengguna/(:num)', 'Beranda::pengguna/$1');

// Route Waktu (Halaman Waktu Server)
$routes->get('/waktu', 'Beranda::waktu');

// Route controller Demo
$routes->get('demo', 'Demo::index');

// Route controller Akademik
$routes->get('/akademik', 'Akademik::index');
$routes->get('/matkul', 'Akademik::matkul');
$routes->get('/nilai/(:alphanum)', 'Akademik::nilai/$1');
$routes->get('/profil', 'Profil::index');

// Route controller Galeri
$routes->get('/galeri', 'Galeri::index');


// ═══════════════════════════════════════════
// AUTH ROUTES — tidak butuh login
// ═══════════════════════════════════════════
$routes->get('login', 'Auth::login');
$routes->post('login/proses', 'Auth::prosesLogin');
$routes->get('register', 'Auth::register');
$routes->post('register/proses', 'Auth::prosesRegister');
$routes->get('logout', 'Auth::logout');
// ═══════════════════════════════════════════
// ROUTES YANG MEMBUTUHKAN LOGIN
// ═══════════════════════════════════════════
$routes->group('', ['filter' => 'auth'], function ($routes) {
    // Akun - ganti password
    $routes->get('akun/ganti-password', 'Auth::gantiPassword');
    $routes->post('akun/proses-ganti-password', 'Auth::prosesGantiPassword');

    // Buku - READ boleh semua yang sudah login
    $routes->get('buku', 'Buku::index');
    $routes->get('buku/detail/(:num)', 'Buku::detail/$1');
    $routes->get('buku/export', 'Buku::export');
    $routes->get('buku/statistik', 'Buku::statistik');
    // Buku - WRITE hanya admin dan petugas
    $routes->group('buku', ['filter' => 'role'], function ($routes) {
        $routes->get('tambah', 'Buku::tambah');
        $routes->post('simpan', 'Buku::simpan');
        $routes->get('edit/(:num)', 'Buku::edit/$1');
        $routes->post('update/(:num)', 'Buku::update/$1');
        $routes->get('hapus/(:num)', 'Buku::hapus/$1');
    });
    // Kategori - hanya admin dan petugas
    $routes->group('kategori', ['filter' => 'role'], function ($routes) {
        $routes->get('/', 'Kategori::index');
        $routes->get('tambah', 'Kategori::tambah');
        $routes->post('simpan', 'Kategori::simpan');
        $routes->get('edit/(:num)', 'Kategori::edit/$1');
        $routes->post('update/(:num)', 'Kategori::update/$1');
        $routes->get('hapus/(:num)', 'Kategori::hapus/$1');
    });
    // Area admin - hanya role admin
    $routes->group('admin', ['filter' => 'role:admin'], function ($routes) {
        $routes->get('/', 'Admin\Dashboard::index');
        $routes->get('pengguna', 'Admin\Pengguna::index');
        $routes->post('pengguna/aktifkan/(:num)', 'Admin\Pengguna::toggleAktif/$1');
        $routes->post('pengguna/ubah-role/(:num)', 'Admin\Pengguna::ubahRole/$1');
    });
});
