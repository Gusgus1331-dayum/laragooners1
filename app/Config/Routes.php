<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->addRedirect('/', 'kegiatan');

// ==========================================
// ROUTE AUTH (LOGIN/LOGOUT)
// ==========================================
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::proses', ['filter' => 'csrf']);
$routes->post('logout', 'Auth::logout', ['filter' => ['auth', 'csrf']]);

// ==========================================
// ROUTE PUBLIK (Bisa diakses tanpa login)
// ==========================================
$routes->get('kegiatan', 'Kegiatan::index');
$routes->get('kegiatan/statistik', 'Kegiatan::statistik');
$routes->get('kegiatan/(:num)', 'Kegiatan::detail/$1');

// ==========================================
// ROUTE KHUSUS ADMIN (Wajib Login + Role Admin)
// ==========================================
$admin = ['auth', 'admin'];
$adminPost = ['auth', 'admin', 'csrf'];

$routes->get('kegiatan/tambah', 'Kegiatan::tambah', ['filter' => $admin]);
$routes->post('kegiatan/simpan', 'Kegiatan::simpan', ['filter' => $adminPost]);

$routes->get('kegiatan/(:num)/edit', 'Kegiatan::edit/$1', ['filter' => $admin]);
$routes->post('kegiatan/(:num)/update', 'Kegiatan::perbarui/$1', ['filter' => $adminPost]);
$routes->post('kegiatan/(:num)/hapus', 'Kegiatan::hapus/$1', ['filter' => $adminPost]);

// ==========================================
// ROUTE UPLOAD FOTO KEGIATAN (Tahap 5)
// ==========================================
$routes->get('kegiatan/(:num)/foto', 'FotoKegiatan::form/$1', ['filter' => $admin]);
$routes->post('kegiatan/(:num)/foto', 'FotoKegiatan::simpan/$1', ['filter' => $adminPost]);
