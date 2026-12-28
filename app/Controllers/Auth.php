<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use CodeIgniter\Shield\Authentication\Authenticators\Session;
use CodeIgniter\Shield\Models\LoginModel;

class Auth extends BaseController
{
    private const PESAN_GAGAL = 'Email atau kata sandi salah.';

    public function login()
    {
        return view('auth/login');
    }

    public function proses()
    {
        $input = [
            'email'    => trim((string) $this->request->getPost('email')),
            'password' => (string) $this->request->getPost('password'),
        ];

        if (! $this->validateData($input, ['email' => 'required|valid_email|max_length[190]', 'password' => 'required'])) {
            return $this->gagal();
        }

        /** @var Session $sesi */
        $sesi  = auth('session')->getAuthenticator();
        $hasil = $sesi->check($input);
        $user  = $hasil->isOK() ? $hasil->extraInfo() : null;

        // Akun nonaktif mendapat pesan yang sama dengan password salah (AC-P02.3).
        $berhasil = $user !== null && $user->active;

        model(LoginModel::class)->recordLoginAttempt(
            Session::ID_TYPE_EMAIL_PASSWORD,
            $input['email'],
            $berhasil,
            $this->request->getIPAddress(),
            (string) $this->request->getUserAgent(),
            $user?->id,
        );

        if (! $berhasil) {
            return $this->gagal();
        }

        $sesi->login($user);
        AuditLogger::catat('masuk');

        return redirect()->to(site_url('kegiatan'))->withCookies();
    }

    public function logout()
    {
        AuditLogger::catat('keluar');
        auth()->logout();

        return redirect()->to(site_url('login'))->with('success', 'Kamu sudah keluar.');
    }

    private function gagal()
    {
        // Hanya email yang diisi ulang. Kata sandi tidak boleh tersimpan di sesi.
        return redirect()->to(site_url('login'))
            ->with('email', (string) $this->request->getPost('email'))
            ->with('error', self::PESAN_GAGAL);
    }
}
