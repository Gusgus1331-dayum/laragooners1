<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\LoginThrottle;
use App\Models\PengajuanDataModel;
use App\Models\UserModel;
use SensitiveParameter;

class Profil extends BaseController
{
    private const KEAMANAN = 'profil/keamanan';
    private const TUNGGU   = 'Kalau sudah beberapa kali gagal, tunggu sebentar lalu coba lagi.';
    private const TELEPON  = 'permit_empty|regex_match[/\A\+?[0-9]{8,15}\z/]';

    public function index()
    {
        return view('akun/profil', [
            'user'  => auth()->user(),
            'ajuan' => adalah_peserta() ? model(PengajuanDataModel::class)->milik(auth()->id()) : null,
        ]);
    }

    public function ubahData()
    {
        return view('akun/ubah_data', ['user' => auth()->user(), 'ajuan' => model(PengajuanDataModel::class)->milik(auth()->id())]);
    }

    public function keamanan()
    {
        return view('akun/keamanan', ['user' => auth()->user(), 'wajibGanti' => auth()->user()->requiresPasswordReset()]);
    }

    public function simpan()
    {
        // Nama, NIM, dan prodi peserta tidak dibaca di sini. Perubahannya lewat PengajuanData, dan email lewat email() (AC-P10.2).
        $aturan = match (peran()) {
            'mahasiswa'  => ['telepon' => self::TELEPON],
            'pengunjung' => ['asal' => 'required|max_length[100]', 'telepon' => self::TELEPON],
            default      => ['nama' => UserModel::ATURAN_DATA['nama']],
        };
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
            return $this->kembali('errors', ['Kata sandi salah. Email belum diganti. ' . self::TUNGGU], self::KEAMANAN);
        }

        if (! $this->validateData($data, ['email' => UserModel::ATURAN_EMAIL], ['email' => UserModel::PESAN_EMAIL])) {
            return $this->kembali('errors', $this->validator->getErrors(), self::KEAMANAN);
        }

        $user->email = $data['email'];
        model(UserModel::class)->save($user);
        session()->regenerate(true);
        AuditLogger::catat('ganti email');

        return $this->kembali('success', 'Email sudah diganti. Pakai email baru waktu masuk berikutnya.', self::KEAMANAN);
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
