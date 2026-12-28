<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Models\UserModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class AkunStaf extends KelolaAkun
{
    protected const HALAMAN    = 'akun-staf';
    protected const ROLE       = ['admin', 'pemantau', 'superadmin'];
    protected const ROLE_RESET = ['admin', 'pemantau'];

    public function index()
    {
        return view('akun/staf', ['akun' => model(UserModel::class)->berperan(self::ROLE)->findAll()]);
    }

    public function simpan()
    {
        $data = [
            'nama'       => trim((string) $this->request->getPost('nama')),
            'email'      => strtolower(trim((string) $this->request->getPost('email'))),
            'role'       => (string) $this->request->getPost('role'),
            'password'   => (string) $this->request->getPost('password'),
            'konfirmasi' => (string) $this->request->getPost('konfirmasi'),
        ];
        $aturan = [
            'nama'       => UserModel::ATURAN_DATA['nama'],
            'email'      => UserModel::ATURAN_EMAIL,
            'role'       => 'required|in_list[admin,pemantau]',
            'password'   => UserModel::ATURAN_SANDI,
            'konfirmasi' => 'matches[password]',
        ];
        $pesan = [
            'nama'       => UserModel::PESAN_DATA['nama'],
            'email'      => UserModel::PESAN_EMAIL,
            'role'       => ['required' => 'Pilih role.', 'in_list' => 'Pilih role admin atau pemantau.'],
            'password'   => UserModel::PESAN_SANDI,
            'konfirmasi' => ['matches' => 'Ulangi kata sandi yang sama.'],
        ];

        if (! $this->validateData($data, $aturan, $pesan)) {
            return $this->ulangi($data, $this->validator->getErrors());
        }

        try {
            $user = model(UserModel::class)->buatStaf($data['nama'], $data['email'], $data['password'], $data['role']);
        } catch (DatabaseException $e) {
            log_message('error', 'Gagal membuat akun staf: ' . $e->getMessage());

            return $this->ulangi($data, ['Akun belum tersimpan. Periksa apakah email sudah terdaftar, lalu coba lagi.']);
        }

        AuditLogger::catat('buat akun ' . $data['role'], 'akun ' . $user->id);

        return $this->kembali()->with('success', "Akun {$data['nama']} sudah jadi. Beri tahu dia email dan kata sandinya. Kata sandi itu wajib diganti saat pertama masuk.");
    }

    private function ulangi(array $data, array $galat)
    {
        // Kata sandi sengaja tidak ikut disimpan di sesi.
        return $this->kembali()->with('isian', array_diff_key($data, ['password' => 1, 'konfirmasi' => 1]))->with('errors', $galat);
    }
}
