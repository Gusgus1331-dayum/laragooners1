<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Setiap rute wajib memakai filter `role`. Tanpa itu, TertutupFilter menolaknya.
// CSRF sudah aktif untuk semua POST di Config\Filters.
$semua   = ['filter' => 'role:semua'];
$tamu    = ['filter' => 'role:tamu'];
$login   = ['filter' => 'role:login'];
$siswa   = ['filter' => 'role:mahasiswa,pengunjung'];
$staf    = ['filter' => 'role:admin,superadmin,pemantau'];
$kelola  = ['filter' => 'role:admin,superadmin'];
$super   = ['filter' => 'role:superadmin'];

$routes->addRedirect('/', 'kegiatan');

// Akun
$routes->get('login', 'Auth::login', $tamu);
$routes->post('login', 'Auth::proses', $tamu);
$routes->get('daftar', 'Registrasi::form', $tamu);
$routes->post('daftar', 'Registrasi::simpan', $tamu);
$routes->post('logout', 'Auth::logout', $login);

$routes->get('dashboard', 'Dashboard::index', $login);
$routes->get('profil', 'Profil::index', $login);
$routes->post('profil', 'Profil::simpan', $login);
$routes->get('profil/ubah-data', 'Profil::ubahData', $siswa);
$routes->get('profil/keamanan', 'Profil::keamanan', $login);
$routes->post('profil/password', 'Profil::password', $login);
$routes->post('profil/foto', 'FotoProfil::simpan', $login);
$routes->post('profil/foto/hapus', 'FotoProfil::hapus', $login);
$routes->get('foto-profil/(:num)', 'FotoProfil::gambar/$1', $login);
$routes->post('profil/email', 'Profil::email', $siswa);
$routes->post('profil/pengajuan', 'PengajuanData::ajukan', $siswa);
$routes->post('profil/pengajuan/batal', 'PengajuanData::batalkan', $siswa);

$routes->get('mahasiswa', 'Mahasiswa::index', $kelola);
$routes->get('mahasiswa/(:num)', 'Mahasiswa::riwayat/$1', $kelola);
$routes->post('mahasiswa/(:num)/reset-password', 'Mahasiswa::resetPassword/$1', $kelola);
$routes->post('mahasiswa/(:num)/status', 'Mahasiswa::status/$1', $kelola);

$routes->post('pengajuan-data/(:num)/setujui', 'PengajuanData::setujui/$1', $kelola);
$routes->post('pengajuan-data/(:num)/tolak', 'PengajuanData::tolak/$1', $kelola);

$routes->get('akun-staf', 'AkunStaf::index', $super);
$routes->post('akun-staf', 'AkunStaf::simpan', $super);
$routes->post('akun-staf/(:num)/reset-password', 'AkunStaf::resetPassword/$1', $super);
$routes->post('akun-staf/(:num)/status', 'AkunStaf::status/$1', $super);

$routes->get('foto-kampus', 'FotoKampus::form', $kelola);
$routes->post('foto-kampus', 'FotoKampus::simpan', $kelola);
$routes->post('foto-kampus/hapus', 'FotoKampus::hapus', $kelola);

// Kegiatan
$routes->get('kegiatan', 'Kegiatan::index', $semua);
$routes->get('kegiatan/statistik', 'Kegiatan::statistik', $semua);
$routes->get('kegiatan/(:num)', 'Kegiatan::detail/$1', $semua);

$routes->post('kegiatan/(:num)/daftar', 'Pendaftaran::daftar/$1', $siswa);
$routes->post('kegiatan/(:num)/batal', 'Pendaftaran::batal/$1', $siswa);
$routes->post('kegiatan/(:num)/favorit', 'Favorit::balik/$1', $siswa);
$routes->get('favorit', 'Favorit::index', $siswa);
$routes->get('kegiatan-saya', 'Pendaftaran::milikSaya', $siswa);
$routes->get('log', 'LogAktivitas::index', $super);
$routes->get('rekap', 'Rekap::index', $staf);
$routes->get('rekap/([a-z]+)\.csv', 'Rekap::csv/$1', $staf);
$routes->get('kegiatan/(:num)/laporan', 'Rekap::laporan/$1', $staf);
$routes->get('sertifikat/(:num)', 'Sertifikat::unduh/$1', $siswa);
$routes->post('pendaftaran/(:num)/hadir', 'Pendaftaran::hadir/$1', $kelola);
$routes->post('kegiatan/(:num)/hadir-semua', 'Pendaftaran::hadirSemua/$1', $kelola);
$routes->get('kegiatan/(:num)/pendaftar', 'Pendaftaran::pendaftar/$1', $staf);

$routes->post('kegiatan/(:num)/catatan', 'Kegiatan::catatan/$1', $kelola);
$routes->get('kegiatan/(:num)/narasumber', 'Narasumber::index/$1', $kelola);
$routes->post('kegiatan/(:num)/narasumber', 'Narasumber::simpan/$1', $kelola);
$routes->post('narasumber/(:num)/hapus', 'Narasumber::hapus/$1', $kelola);
$routes->get('kegiatan/(:num)/dokumentasi', 'Dokumentasi::index/$1', $login);
$routes->post('kegiatan/(:num)/dokumentasi', 'Dokumentasi::simpan/$1', $kelola);
$routes->get('dokumentasi/(:num)/(thumb|full)', 'Dokumentasi::gambar/$1/$2', $login);
$routes->post('dokumentasi/(:num)/hapus', 'Dokumentasi::hapus/$1', $kelola);

$routes->get('kegiatan/tambah', 'Kegiatan::tambah', $kelola);
$routes->post('kegiatan/simpan', 'Kegiatan::simpan', $kelola);
$routes->get('kegiatan/(:num)/edit', 'Kegiatan::edit/$1', $kelola);
$routes->post('kegiatan/(:num)/update', 'Kegiatan::perbarui/$1', $kelola);
$routes->post('kegiatan/(:num)/hapus', 'Kegiatan::hapus/$1', $kelola);
$routes->get('kegiatan/(:num)/poster', 'PosterKegiatan::form/$1', $kelola);
$routes->post('kegiatan/(:num)/poster', 'PosterKegiatan::simpan/$1', $kelola);
$routes->post('kegiatan/(:num)/poster/hapus', 'PosterKegiatan::hapus/$1', $kelola);

$routes->get('kategori', 'Kategori::index', $kelola);
$routes->post('kategori', 'Kategori::simpan', $kelola);
$routes->post('kategori/(:num)/update', 'Kategori::perbarui/$1', $kelola);
$routes->post('kategori/(:num)/hapus', 'Kategori::hapus/$1', $kelola);
