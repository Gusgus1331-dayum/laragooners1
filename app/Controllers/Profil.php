<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\LoginThrottle;
use App\Models\UserModel;
use SensitiveParameter;

class Profil extends BaseController
{
    private const KEAMANAN = 'profil/keamanan';
    private const KONTAK   = 'profil/kontak';
    private const TUNGGU   = 'Kalau sudah beberapa kali gagal, tunggu sebentar lalu coba lagi.';
    private const TELEPON  = 'permit_empty|regex_match[/\A\+?[0-9]{8,15}\z/]';
    private const ALAMAT   = 'max_length[200]';

    public function index()
    {
        return view('akun/profil', ['user' => auth()->user()]);
    }

    public function kontak()
    {
        return view('akun/kontak', ['user' => auth()->user()]);
    }

    public function keamanan()
    {
        return view('akun/keamanan', ['user' => auth()->user(), 'wajibGanti' => auth()->user()->requiresPasswordReset()]);
    }

    public function simpan()
    {
        // Nama, NIM, dan prodi mahasiswa berasal dari kampus, jadi tidak dibaca di sini. Email lewat email() (AC-P10.2).
        $kontak = ['alamat' => self::ALAMAT, 'telepon' => self::TELEPON];
        $aturan = match (peran()) {
            'mahasiswa'  => $kontak,
            'pengunjung' => ['nama' => UserModel::ATURAN_DATA['nama'], 'asal' => 'required|max_length[100]'] + $kontak,
            default      => ['nama' => UserModel::ATURAN_DATA['nama']],
        };
        $halaman = adalah_peserta() ? self::KONTAK : 'profil';
        $data = [];

        foreach (array_keys($aturan) as $kolom) {
            $data[$kolom] = trim((string) $this->request->getPost($kolom));
        }

        if (isset($data['telepon'])) {
            $data['telepon'] = str_replace([' ', '-'], '', $data['telepon']);
        }

        if (! $this->validateData($data, $aturan, [
            'nama'    => UserModel::PESAN_DATA['nama'],
            'asal'    => ['required' => 'Isi asal sekolah, kampus, atau instansi.', 'max_length' => 'Asal maksimal 100 karakter.'],
            'alamat'  => ['max_length' => 'Alamat maksimal 200 karakter.'],
            'telepon' => ['regex_match' => 'Nomor telepon berisi 8 sampai 15 angka.'],
        ])) {
            return $this->kembali('errors', $this->validator->getErrors(), $halaman)->with('isian', $data);
        }

        $user = auth()->user();
        // Nama tercetak di sertifikat, jadi nama lamanya dicatat supaya admin bisa menelusuri.
        $ganti = isset($data['nama']) && $data['nama'] !== $user->nama ? mb_strimwidth("nama lama: {$user->nama}", 0, 100, '...') : '';
        $user->fill(array_map(static fn (string $nilai): ?string => $nilai === '' ? null : $nilai, $data));
        model(UserModel::class)->save($user);
        AuditLogger::catat('ubah profil', $ganti);

        return $this->kembali('success', 'Perubahan sudah disimpan.', $halaman);
    }

    /**
     * Email dipakai untuk masuk, jadi menggantinya butuh kata sandi.
     */
    public function email()
    {
        $data = [
            'email' => strtolower(trim((string) $this->request->getPost('email'))),
            'sandi' => (string) $this->request->getPost('sandi'),
        ];
        $user = auth()->user();

        // Kata sandi diperiksa dulu, supaya email yang sudah terdaftar tidak bisa ditebak dari sini.
        if (! $this->sandiCocok($data['sandi'])) {
            return $this->kembali('errors', ['Kata sandi salah. Email belum disimpan. ' . self::TUNGGU], self::KONTAK);
        }

        if (! $this->validateData($data, ['email' => UserModel::ATURAN_EMAIL], ['email' => UserModel::PESAN_EMAIL])) {
            return $this->kembali('errors', $this->validator->getErrors(), self::KONTAK);
        }

        $user->email = $data['email'];
        model(UserModel::class)->save($user);
        session()->regenerate(true);
        AuditLogger::catat('ganti email');

        return $this->kembali('success', 'Email sudah disimpan. Email ini bisa dipakai untuk masuk.', self::KONTAK);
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
            return $this->kembali('errors', $this->validator->getErrors(), self::KEAMANAN);
        }

        $user = auth()->user();

        if (! $this->sandiCocok($data['lama'])) {
            return $this->kembali('errors', ['Kata sandi lama salah. ' . self::TUNGGU], self::KEAMANAN);
        }

        model(UserModel::class)->gantiSandi($user, $data['password'], false);
        session()->remove('sidik_sandi');
        session()->regenerate(true);
        AuditLogger::catat('ganti kata sandi');

        return $this->kembali('success', 'Kata sandi sudah diganti. Perangkat lain yang masih masuk ikut dikeluarkan.', self::KEAMANAN);
    }

    /**
     * Memakai pembatas yang sama dengan halaman masuk, supaya sesi yang tertinggal tidak bisa dipakai menebak kata sandi.
     */
    private function sandiCocok(#[SensitiveParameter] string $sandi): bool
    {
        $user     = auth()->user();
        $pembatas = new LoginThrottle();

        if ($pembatas->loginDitolak((string) $user->email, $this->request->getIPAddress())) {
            return false;
        }

        $cocok = service('passwords')->verify($sandi, (string) $user->getPasswordHash());

        if (! $cocok) {
            $pembatas->catat(LoginThrottle::LOGIN, (string) $user->email, false, (int) $user->id);
        }

        return $cocok;
    }

    private function kembali(string $jenis, $pesan, string $halaman = 'profil')
    {
        return redirect()->to(site_url($halaman))->with($jenis, $pesan);
    }
}
