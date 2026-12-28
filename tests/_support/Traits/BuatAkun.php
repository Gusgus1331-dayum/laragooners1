<?php

namespace Tests\Support\Traits;

use App\Models\UserModel;
use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Shield\Test\AuthenticationTesting;
use Config\Services;

trait BuatAkun
{
    use AuthenticationTesting;

    /**
     * Dipanggil otomatis sebelum setiap tes, supaya status login tidak terbawa.
     */
    protected function setUpBuatAkun(): void
    {
        $_SESSION = [];
        Services::resetSingle('auth');
    }

    protected function buatAkun(string $role = 'mahasiswa', string $email = '', string $password = 'Rahasia123'): User
    {
        return model(UserModel::class)->buatAkun([
            'nama'     => ucfirst($role) . ' Uji',
            'email'    => $email ?: $role . '@uji.test',
            'password' => $password,
        ], $role);
    }

    /**
     * Mengirim POST dengan token CSRF yang benar.
     */
    protected function kirim(string $url, array $data = [])
    {
        return $this->post($url, $data + [csrf_token() => csrf_hash()]);
    }
}
