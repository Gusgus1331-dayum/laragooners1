<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Models\UserModel;

class Profil extends BaseController
{
    private const TELEPON = 'permit_empty|regex_match[/\A\+?[0-9]{8,15}\z/]';

    public function index()
    {
        return view('akun/profil', ['user' => auth()->user(), 'wajibGanti' => auth()->user()->requiresPasswordReset()]);
    }

    public function simpan()
    {
        // Isian mengikuti jenis akun. NIM dan email tidak pernah dibaca, jadi tidak bisa diubah lewat kiriman form (AC-P10.2).
        $aturan = ['nama' => 'required|max_length[100]'] + match (peran()) {
            'mahasiswa'  => ['prodi' => 'required|in_list[' . implode(',', array_keys(UserModel::PRODI)) . ']', 'telepon' => self::TELEPON],
            'pengunjung' => ['asal' => 'required|max_length[100]', 'telepon' => self::TELEPON],
            default      => [],
        };
        $data = [];

        foreach (array_keys($aturan) as $kolom) {
            $data[$kolom] = trim((string) $this->request->getPost($kolom));
        }

        if (isset($data['telepon'])) {
            $data['telepon'] = str_replace([' ', '-'], '', $data['telepon']);
        }

        if (! $this->validateData($data, $aturan, [
            'nama'    => ['required' => 'Isi nama lengkap.', 'max_length' => 'Nama maksimal 100 karakter.'],
            'prodi'   => array_fill_keys(['required', 'in_list'], 'Pilih program studi.'),
            'asal'    => ['required' => 'Isi asal sekolah, kampus, atau instansi.', 'max_length' => 'Asal maksimal 100 karakter.'],
            'telepon' => ['regex_match' => 'Nomor telepon berisi 8 sampai 15 angka.'],
        ])) {
            return $this->kembali('errors', $this->validator->getErrors());
        }

        $user = auth()->user();
        $user->fill(array_map(static fn (string $nilai): ?string => $nilai === '' ? null : $nilai, $data));
        model(UserModel::class)->save($user);
        AuditLogger::catat('ubah profil');

        return $this->kembali('success', 'Profil sudah disimpan.');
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
