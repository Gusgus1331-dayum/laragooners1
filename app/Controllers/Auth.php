<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\LoginThrottle;
use CodeIgniter\Shield\Authentication\Authenticators\Session;

class Auth extends BaseController
{
    private const PESAN_GAGAL = 'Email atau kata sandi salah. Kalau sudah beberapa kali gagal, tunggu sebentar lalu coba lagi.';

    public function login()
    {
        return view('auth/login');
    }

    public function proses()
    {
        $input = [
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'password' => (string) $this->request->getPost('password'),
        ];

        if (! $this->validateData($input, ['email' => 'required|valid_email|max_length[190]', 'password' => 'required'])) {
            return $this->gagal();
        }

        $pembatas = new LoginThrottle();

        if ($pembatas->loginDitolak($input['email'], $this->request->getIPAddress())) {
            $pembatas->catat(LoginThrottle::DITOLAK, $input['email'], false);

            return $this->gagal();
        }

        /** @var Session $sesi */
        $sesi  = auth('session')->getAuthenticator();
        $hasil = $sesi->check($input);
        $user  = $hasil->isOK() ? $hasil->extraInfo() : null;

        // Akun nonaktif mendapat pesan yang sama dengan password salah (AC-P02.3).
        $berhasil = $user !== null && $user->active;
        $pembatas->catat(LoginThrottle::LOGIN, $input['email'], $berhasil, $user?->id);

        if (! $berhasil) {
            return $this->gagal();
        }

        // "Ingat saya" hanya untuk mahasiswa. Kiriman dari staf diabaikan (FR-P04).
        $ingat = $this->request->getPost('ingat') !== null && $user->inGroup('mahasiswa');
        $sesi->remember($ingat)->login($user);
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
