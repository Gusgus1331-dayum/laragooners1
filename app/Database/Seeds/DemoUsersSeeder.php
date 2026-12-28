<?php

namespace App\Database\Seeds;

use App\Models\UserModel;
use CodeIgniter\Database\Seeder;
use RuntimeException;

class DemoUsersSeeder extends Seeder
{
    /**
     * Membuat satu akun per role, atau mengganti password-nya jika akun sudah ada.
     */
    public function run()
    {
        $demo       = (string) env('seed.demo.password', '');
        $superadmin = (string) env('seed.superadmin.password', '');

        if ($demo === '' || $superadmin === '') {
            throw new RuntimeException('Isi seed.superadmin.password dan seed.demo.password di file .env dulu.');
        }

        $this->akun('Superadmin', 'superadmin@kelas.test', 'superadmin', $superadmin);
        $this->akun('Admin Lab', 'admin@kelas.test', 'admin', $demo);
        $this->akun('Pemantau Demo', 'pemantau@kelas.test', 'pemantau', $demo);
        $this->akun('Mahasiswa Demo', 'viewer@kelas.test', 'mahasiswa', $demo);
    }

    private function akun(string $nama, string $email, string $role, string $password): void
    {
        $model = model(UserModel::class);
        $user  = $model->findByCredentials(['email' => $email]);

        if ($user === null) {
            $model->buatAkun(compact('nama', 'email', 'password'), $role);

            return;
        }

        $user->password = $password;
        $model->save($user);
    }
}
