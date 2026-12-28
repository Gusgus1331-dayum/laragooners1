<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\LoginThrottle;
use App\Models\UserModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class Registrasi extends BaseController
{
    public function form()
    {
        return view('auth/daftar', ['pengunjung' => $this->request->getGet('jenis') === 'pengunjung']);
    }

    public function simpan()
    {
        // Pengunjung luar tidak punya NIM dan prodi. Jenis lain selalu dianggap mahasiswa.
        $pengunjung = $this->request->getPost('jenis') === 'pengunjung';
        $khusus     = $pengunjung
            ? ['asal' => trim((string) $this->request->getPost('asal'))]
            : ['nim' => strtoupper(trim((string) $this->request->getPost('nim'))), 'prodi' => (string) $this->request->getPost('prodi')];

        // Hanya kolom ini yang dibaca, jadi kiriman `role` tidak berpengaruh (AC-P01.3).
        $data = $khusus + [
            'nama'       => trim((string) $this->request->getPost('nama')),
            'email'      => strtolower(trim((string) $this->request->getPost('email'))),
            'password'   => (string) $this->request->getPost('password'),
            'konfirmasi' => (string) $this->request->getPost('konfirmasi'),
        ];

        $pembatas = new LoginThrottle();

        if ($pembatas->daftarDitolak($this->request->getIPAddress())) {
            $pembatas->catat(LoginThrottle::DITOLAK, $data['email'], false);

            return $this->ulangi($data, ['Terlalu banyak percobaan daftar. Tunggu 15 menit lalu coba lagi.']);
        }

        $aturan = [
            'nama'       => 'required|max_length[100]',
            'email'      => 'required|valid_email|max_length[190]|is_unique[auth_identities.secret]',
            'password'   => UserModel::ATURAN_SANDI,
            'konfirmasi' => 'matches[password]',
        ] + ($pengunjung ? ['asal' => 'required|max_length[100]'] : [
            'nim'   => 'required|regex_match[/\A[A-Z0-9]{8,20}\z/]|is_unique[akun.nim]',
            'prodi' => 'required|in_list[' . implode(',', array_keys(UserModel::PRODI)) . ']',
        ]);

        if (! $this->validateData($data, $aturan, $this->pesan())) {
            $pembatas->catat(LoginThrottle::DAFTAR, $data['email'], false);

            return $this->ulangi($data, $this->validator->getErrors());
        }

        unset($data['konfirmasi']);

        try {
            $user = model(UserModel::class)->buatAkun($data, $pengunjung ? 'pengunjung' : 'mahasiswa');
        } catch (DatabaseException $e) {
            // Dua pendaftaran bersamaan bisa lolos validasi, lalu ditolak indeks unik.
            $pembatas->catat(LoginThrottle::DAFTAR, $data['email'], false);
            log_message('error', 'Registrasi gagal: ' . $e->getMessage());

            return $this->ulangi($data, ['Akun belum tersimpan. Periksa apakah NIM atau email sudah terdaftar, lalu coba lagi.']);
        }

        $pembatas->catat(LoginThrottle::DAFTAR, $data['email'], true, $user->id);
        AuditLogger::catat('daftar akun', '', $user->id);

        return redirect()->to(site_url('login'))->with('success', 'Akunmu sudah jadi. Silakan masuk.');
    }

    private function ulangi(array $data, array $galat)
    {
        // Kata sandi sengaja tidak ikut disimpan di sesi.
        return redirect()->to(site_url('daftar') . (isset($data['asal']) ? '?jenis=pengunjung' : ''))
            ->with('isian', array_diff_key($data, ['password' => 1, 'konfirmasi' => 1]))
            ->with('errors', $galat);
    }

    private function pesan(): array
    {
        return [
            'nama'  => ['required' => 'Isi nama lengkap.', 'max_length' => 'Nama maksimal 100 karakter.'],
            'nim'   => [
                'required'    => 'Isi NIM.',
                'regex_match' => 'NIM berisi 8 sampai 20 huruf atau angka, tanpa spasi.',
                'is_unique'   => 'NIM ini sudah terdaftar.',
            ],
            'prodi' => array_fill_keys(['required', 'in_list'], 'Pilih program studi.'),
            'asal'  => ['required' => 'Isi asal sekolah, kampus, atau instansi.', 'max_length' => 'Asal maksimal 100 karakter.'],
            'email' => [
                'required'    => 'Isi email.',
                'valid_email' => 'Isi email dengan format nama@contoh.com.',
                'max_length'  => 'Email maksimal 190 karakter.',
                'is_unique'   => 'Email ini sudah terdaftar.',
            ],
            'password'   => UserModel::PESAN_SANDI,
            'konfirmasi' => ['matches' => 'Ulangi kata sandi yang sama.'],
        ];
    }
}
