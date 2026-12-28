<?php

/**
 * Satu pendaftar dalam proses terpisah, dipakai PendaftaranTest untuk menguji pendaftaran bersamaan.
 * Argumen: nama database tes, ID pengguna, ID kegiatan, waktu mulai (detik).
 */
[, $database, $userId, $kegiatanId, $mulai] = $argv;

$_ENV['database.tests.database'] = $_SERVER['database.tests.database'] = $database;
putenv('database.tests.database=' . $database);

chdir(__DIR__ . '/../..');
require 'vendor/codeigniter4/framework/system/Test/bootstrap.php';

if (config('Database')->tests['database'] !== $database) {
    exit('Database tes salah.');
}

$model = model(App\Models\PendaftaranModel::class);
$model->countAllResults(); // Buka koneksi dulu, supaya semua proses mulai dari garis yang sama.
time_sleep_until((float) $mulai);

echo $model->daftar((int) $userId, (int) $kegiatanId) ?? 'berhasil';
