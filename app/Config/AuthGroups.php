<?php

namespace Config;

use CodeIgniter\Shield\Config\AuthGroups as ShieldAuthGroups;

class AuthGroups extends ShieldAuthGroups
{
    public string $defaultGroup = 'mahasiswa';

    public array $groups = [
        'mahasiswa'  => ['title' => 'Mahasiswa', 'description' => 'Melihat dan mengikuti kegiatan.'],
        'pengunjung' => ['title' => 'Pengunjung', 'description' => 'Orang luar kampus. Mengikuti kegiatan yang terbuka untuk umum.'],
        'admin'      => ['title' => 'Admin', 'description' => 'Mengelola kegiatan.'],
        'superadmin' => ['title' => 'Superadmin', 'description' => 'Mengelola kegiatan dan akun staf.'],
        'pemantau'   => ['title' => 'Pemantau', 'description' => 'Melihat data tanpa mengubah.'],
    ];

    // Hak akses diatur per role di Routes.php, bukan lewat izin Shield.
    public array $permissions = [];
    public array $matrix      = [];
}
