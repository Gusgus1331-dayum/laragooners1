<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\LoginThrottle;
use App\Libraries\PengolahGambar;
use App\Models\KegiatanModel;
use App\Models\UserModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use Throwable;

class Registrasi extends BaseController
{
    public function form()
    {
        return view('auth/daftar', [
            'pengunjung' => $this->request->getGet('jenis') === 'pengunjung',
            'mendatang'  => model(KegiatanModel::class)->mendatang(),
        ]);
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
            'nama'       => UserModel::ATURAN_DATA['nama'],
            'email'      => UserModel::ATURAN_EMAIL,
            'password'   => UserModel::ATURAN_SANDI,
            'konfirmasi' => 'matches[password]',
        ] + ($pengunjung ? ['asal' => 'required|max_length[100]'] : [
            'nim'   => UserModel::ATURAN_DATA['nim'] . '|is_unique[akun.nim]',
            'prodi' => UserModel::ATURAN_DATA['prodi'],
        ]);
        $foto = $this->request->getFile('foto');

        if ($adaFoto = $foto !== null && $foto->getError() !== UPLOAD_ERR_NO_FILE) {
            $aturan['foto'] = 'uploaded[foto]|' . PengolahGambar::aturan('foto');
        }

        if (! $this->validateData($data, $aturan, $this->pesan())) {
            $pembatas->catat(LoginThrottle::DAFTAR, $data['email'], false);

            return $this->ulangi($data, $this->validator->getErrors());
        }

        unset($data['konfirmasi']);
        $pengolah = PengolahGambar::profil();
        $berkas   = [];

        try {
            $berkas = $adaFoto ? $pengolah->buat($foto->getTempName()) : [];
        } catch (Throwable $e) {
            $pembatas->catat(LoginThrottle::DAFTAR, $data['email'], false);
            log_message('error', 'Foto pendaftaran gagal: ' . $e->getMessage());

            return $this->ulangi($data, ['Foto tidak bisa dipakai. Pilih foto lain, atau kosongkan dulu.']);
        }

        try {
            $user = model(UserModel::class)->buatAkun($data + $berkas, $pengunjung ? 'pengunjung' : 'mahasiswa');
        } catch (DatabaseException $e) {
            $pengolah->hapus($berkas);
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
        return UserModel::PESAN_DATA + [
            'asal'       => ['required' => 'Isi asal sekolah, kampus, atau instansi.', 'max_length' => 'Asal maksimal 100 karakter.'],
            'email'      => UserModel::PESAN_EMAIL,
            'password'   => UserModel::PESAN_SANDI,
            'konfirmasi' => ['matches' => 'Ulangi kata sandi yang sama.'],
            'foto'       => PengolahGambar::PESAN,
        ];
    }
}
