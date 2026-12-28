<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Models\UserModel;

class Profil extends BaseController
{
    public function index()
    {
        return view('akun/profil', ['user' => auth()->user(), 'wajibGanti' => auth()->user()->requiresPasswordReset()]);
    }

    public function simpan()
    {
        // Hanya nama yang dibaca, jadi NIM dan email tidak bisa diubah lewat kiriman form (AC-P10.2).
        $data = ['nama' => trim((string) $this->request->getPost('nama'))];

        if (! $this->validateData($data, ['nama' => 'required|max_length[100]'], ['nama' => ['required' => 'Isi nama lengkap.', 'max_length' => 'Nama maksimal 100 karakter.']])) {
            return $this->kembali('errors', $this->validator->getErrors());
        }

        $user       = auth()->user();
        $user->nama = $data['nama'];
        model(UserModel::class)->save($user);
        AuditLogger::catat('ubah profil');

        return $this->kembali('success', 'Nama sudah disimpan.');
    }

    public function password()
    {
        $data = [
            'lama'       => (string) $this->request->getPost('lama'),
            'password'   => (string) $this->request->getPost('password'),
            'konfirmasi' => (string) $this->request->getPost('konfirmasi'),
        ];
        $sah = $this->validateData($data, [
            'lama'       => 'required',
            'password'   => [...UserModel::ATURAN_SANDI, 'differs[lama]'],
            'konfirmasi' => 'matches[password]',
        ], [
            'lama'       => ['required' => 'Isi kata sandi lama.'],
            'password'   => UserModel::PESAN_SANDI + ['differs' => 'Kata sandi baru harus berbeda dari yang lama.'],
            'konfirmasi' => ['matches' => 'Ulangi kata sandi baru yang sama.'],
        ]);

        if (! $sah) {
            return $this->kembali('errors', $this->validator->getErrors());
        }

        $user = auth()->user();

        if (! service('passwords')->verify($data['lama'], (string) $user->getPasswordHash())) {
            return $this->kembali('errors', ['Kata sandi lama salah.']);
        }

        model(UserModel::class)->gantiSandi($user, $data['password'], false);
        session()->regenerate(true);
        AuditLogger::catat('ganti kata sandi');

        return $this->kembali('success', 'Kata sandi sudah diganti.');
    }

    private function kembali(string $jenis, $pesan)
    {
        return redirect()->to(site_url('profil'))->with($jenis, $pesan);
    }
}
