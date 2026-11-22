<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DemoUsersSeeder extends Seeder
{
    public function run()
    {
        // HANYA untuk komputer/lab pengembangan.
        $password = password_hash('Praktikum#2026', PASSWORD_DEFAULT);

        $this->db->table('users')->insertBatch([
            [
                'nama'     => 'Admin Lab',
                'email'    => 'admin@kelas.test',
                'password' => $password,
                'role'     => 'admin'
            ],
            [
                'nama'     => 'Mahasiswa Demo',
                'email'    => 'viewer@kelas.test',
                'password' => $password,
                'role'     => 'viewer'
            ],
        ]);
    }
}
