<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\LoginThrottle;
use App\Models\KegiatanModel;
use App\Models\UserModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

/**
 * Pendaftaran akun pengunjung luar. Akun mahasiswa berasal dari data kampus (MahasiswaSeeder).
 */
class Registrasi extends BaseController
{
    public function form()
    {
        return view('auth/daftar', ['mendatang' => model(KegiatanModel::class)->mendatang()]);
    }

    public function simpan()
    {
        // Hanya kolom ini yang dibaca, jadi kiriman `role` atau `nim` tidak berpengaruh (AC-P01.3).
        $data = [
            'nama'     => trim((string) $this->request->getPost('nama')),
            'asal'     => trim((string) $this->request->getPost('asal')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'password' => (string) $this->request->getPost('password'),
        ];

        $pembatas = new LoginThrottle();

        if ($pembatas->daftarDitolak($this->request->getIPAddress())) {
            $pembatas->catat(LoginThrottle::DITOLAK, $data['email'], false);

            return $this->ulangi($data, ['Terlalu banyak percobaan daftar. Tunggu 15 menit lalu coba lagi.']);
        }

        $sah = $this->validateData($data, [
            'nama'     => UserModel::ATURAN_DATA['nama'],
            'asal'     => 'required|max_length[100]',
            'email'    => UserModel::ATURAN_EMAIL,
            'password' => UserModel::ATURAN_SANDI,
        ], UserModel::PESAN_DATA + [
            'asal'     => ['required' => 'Isi asal sekolah, kampus, atau instansi.', 'max_length' => 'Asal maksimal 100 karakter.'],
            'email'    => UserModel::PESAN_EMAIL,
            'password' => UserModel::PESAN_SANDI,
        ]);

        if (! $sah) {
            $pembatas->catat(LoginThrottle::DAFTAR, $data['email'], false);

            return $this->ulangi($data, $this->validator->getErrors());
        }

        try {
            $user = model(UserModel::class)->buatAkun($data, 'pengunjung');
        } catch (DatabaseException $e) {
            // Dua pendaftaran bersamaan bisa lolos validasi, lalu ditolak indeks unik.
            $pembatas->catat(LoginThrottle::DAFTAR, $data['email'], false);
            log_message('error', 'Registrasi gagal: ' . $e->getMessage());

            return $this->ulangi($data, ['Akun belum tersimpan. Periksa apakah email sudah terdaftar, lalu coba lagi.']);
        }

        $pembatas->catat(LoginThrottle::DAFTAR, $data['email'], true, $user->id);
        AuditLogger::catat('daftar akun', '', $user->id);

        return redirect()->to(site_url('login'))->with('success', 'Akunmu sudah jadi. Silakan masuk.');
    }

    private function ulangi(array $data, array $galat)
    {
        // Kata sandi sengaja tidak ikut disimpan di sesi.
        return redirect()->to(site_url('daftar'))
            ->with('isian', array_diff_key($data, ['password' => 1]))
            ->with('errors', $galat);
    }
}
