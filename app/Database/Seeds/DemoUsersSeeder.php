<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DemoUsersSeeder extends Seeder
{
    /**
     * Membuat akun demo, atau mengganti password-nya jika akun sudah ada.
     */
    public function run()
    {
        $password = (string) env('seed.demo.password', '');

        if ($password === '') {
            throw new \RuntimeException('Isi seed.demo.password di file .env dulu.');
        }

        $hash  = password_hash($password, PASSWORD_BCRYPT);
        $users = $this->db->table('users');

        $demo = [
            ['nama' => 'Admin Lab', 'email' => 'admin@kelas.test', 'role' => 'admin'],
            ['nama' => 'Mahasiswa Demo', 'email' => 'viewer@kelas.test', 'role' => 'viewer'],
        ];

        foreach ($demo as $akun) {
            if ($users->where('email', $akun['email'])->countAllResults() > 0) {
                $users->where('email', $akun['email'])->update(['password' => $hash]);
            } else {
                $users->insert($akun + ['password' => $hash]);
            }
        }
    }
}
