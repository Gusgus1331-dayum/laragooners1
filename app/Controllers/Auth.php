<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\LoginThrottle;
use App\Models\KegiatanModel;
use App\Models\UserModel;
use CodeIgniter\Shield\Authentication\Authenticators\Session;

class Auth extends BaseController
{
    private const PESAN_GAGAL = 'NIM, email, atau kata sandi salah. Kalau sudah beberapa kali gagal, tunggu sebentar lalu coba lagi.';

    public function login()
    {
        return view('auth/login', ['mendatang' => model(KegiatanModel::class)->mendatang()]);
    }

    public function proses()
    {
        $input = [
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'password' => (string) $this->request->getPost('password'),
        ];

        // Kolom `email` juga menerima NIM.
        $pakaiNim = ! str_contains($input['email'], '@');
        $aturan   = $pakaiNim ? 'required|regex_match[/\A[a-z0-9]{8,20}\z/]' : 'required|valid_email|max_length[190]';

        if (! $this->validateData($input, ['email' => $aturan, 'password' => 'required'])) {
            return $this->gagal();
        }

        // NIM diganti emailnya sebelum dihitung pembatas, supaya NIM dan email satu akun berbagi hitungan gagal.
        if ($pakaiNim) {
            $input['email'] = model(UserModel::class)->emailDariNim($input['email']) ?? $input['email'];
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

        return redirect()->to(beranda())->withCookies();
    }

    public function logout()
    {
        AuditLogger::catat('keluar');
        auth()->logout();

        return redirect()->to(site_url('login'))->with('success', 'Kamu sudah keluar.');
    }

    private function gagal()
    {
        // Hanya NIM atau email yang diisi ulang. Kata sandi tidak boleh tersimpan di sesi.
        return redirect()->to(site_url('login'))
            ->with('email', (string) $this->request->getPost('email'))
            ->with('error', self::PESAN_GAGAL);
    }
}
