<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Setiap rute wajib memakai filter `role`. Tanpa itu, TertutupFilter menolaknya.
// CSRF sudah aktif untuk semua POST di Config\Filters.
$semua   = ['filter' => 'role:semua'];
$tamu    = ['filter' => 'role:tamu'];
$login   = ['filter' => 'role:login'];
$kelola  = ['filter' => 'role:admin,superadmin'];

$routes->addRedirect('/', 'kegiatan');

// Akun
$routes->get('login', 'Auth::login', $tamu);
$routes->post('login', 'Auth::proses', $tamu);
$routes->get('daftar', 'Registrasi::form', $tamu);
$routes->post('daftar', 'Registrasi::simpan', $tamu);
$routes->post('logout', 'Auth::logout', $login);

// Kegiatan
$routes->get('kegiatan', 'Kegiatan::index', $semua);
$routes->get('kegiatan/statistik', 'Kegiatan::statistik', $semua);
$routes->get('kegiatan/(:num)', 'Kegiatan::detail/$1', $semua);

$routes->get('kegiatan/tambah', 'Kegiatan::tambah', $kelola);
$routes->post('kegiatan/simpan', 'Kegiatan::simpan', $kelola);
$routes->get('kegiatan/(:num)/edit', 'Kegiatan::edit/$1', $kelola);
$routes->post('kegiatan/(:num)/update', 'Kegiatan::perbarui/$1', $kelola);
$routes->post('kegiatan/(:num)/hapus', 'Kegiatan::hapus/$1', $kelola);
$routes->get('kegiatan/(:num)/poster', 'PosterKegiatan::form/$1', $kelola);
$routes->post('kegiatan/(:num)/poster', 'PosterKegiatan::simpan/$1', $kelola);

$routes->get('kategori', 'Kategori::index', $kelola);
$routes->post('kategori', 'Kategori::simpan', $kelola);
$routes->post('kategori/(:num)/update', 'Kategori::perbarui/$1', $kelola);
$routes->post('kategori/(:num)/hapus', 'Kategori::hapus/$1', $kelola);
