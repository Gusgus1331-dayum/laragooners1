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
            'nama'  => trim((string) $this->request->getPost('nama')),
            'email' => strtolower(trim((string) $this->request->getPost('email'))),
            'role'  => (string) $this->request->getPost('role'),
        ];
        $aturan = [
            'nama'  => 'required|max_length[100]',
            'email' => 'required|valid_email|max_length[190]|is_unique[auth_identities.secret]',
            'role'  => 'required|in_list[admin,pemantau]',
        ];
        $pesan = [
            'nama'  => ['required' => 'Isi nama lengkap.', 'max_length' => 'Nama maksimal 100 karakter.'],
            'email' => [
                'required'    => 'Isi email.',
                'valid_email' => 'Isi email dengan format nama@contoh.com.',
                'max_length'  => 'Email maksimal 190 karakter.',
                'is_unique'   => 'Email ini sudah terdaftar.',
            ],
            'role' => ['required' => 'Pilih role.', 'in_list' => 'Pilih role admin atau pemantau.'],
        ];

        if (! $this->validateData($data, $aturan, $pesan)) {
            return $this->kembali()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            [$user, $sandi] = model(UserModel::class)->buatStaf($data['nama'], $data['email'], $data['role']);
        } catch (DatabaseException $e) {
            log_message('error', 'Gagal membuat akun staf: ' . $e->getMessage());

            return $this->kembali()->withInput()->with('error', 'Akun belum tersimpan. Periksa apakah email sudah terdaftar, lalu coba lagi.');
        }

        AuditLogger::catat('buat akun ' . $data['role'], 'akun ' . $user->id);

        return $this->tampilkanSandi($data['nama'], $sandi);
    }
}
