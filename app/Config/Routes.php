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

// Route CRUD Buku
$routes->get('buku', 'Buku::index');
$routes->get('buku/tambah', 'Buku::tambah');
$routes->post('buku/simpan', 'Buku::simpan');
$routes->get('buku/detail/(:num)', 'Buku::detail/$1');
$routes->get('buku/edit/(:num)', 'Buku::edit/$1');
$routes->post('buku/update/(:num)', 'Buku::update/$1');
$routes->get('buku/hapus/(:num)', 'Buku::hapus/$1');
$routes->get('buku/ekspor', 'Buku::ekspor');
