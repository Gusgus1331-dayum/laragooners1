<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Shield\Entities\User;

/**
 * Aksi yang sama untuk akun mahasiswa dan akun staf. Role yang boleh disentuh dibatasi kelas turunannya.
 */
abstract class KelolaAkun extends BaseController
{
    protected const HALAMAN = '';

    /** Role yang bisa dinonaktifkan dan diaktifkan. */
    protected const ROLE = [];

    /** Role yang kata sandinya bisa direset. */
    protected const ROLE_RESET = [];

    public function resetPassword(int $id)
    {
        $user  = $this->temukan($id, static::ROLE_RESET);
        $sandi = model(UserModel::class)->resetSandi($user);
        AuditLogger::catat('reset kata sandi', 'akun ' . $id);

        return $this->tampilkanSandi($user->nama, $sandi);
    }

    public function status(int $id)
    {
        $user  = $this->temukan($id, static::ROLE);
        $aktif = ! $user->active;
        $galat = model(UserModel::class)->ubahAktif($id, $aktif, auth()->id());

        if ($galat !== null) {
            return $this->kembali()->with('error', $galat);
        }

        AuditLogger::catat($aktif ? 'aktifkan akun' : 'nonaktifkan akun', 'akun ' . $id);

        return $this->kembali()->with('success', "Akun {$user->nama} sudah " . ($aktif ? 'diaktifkan.' : 'dinonaktifkan.'));
    }

    protected function kembali()
    {
        return redirect()->to(site_url(static::HALAMAN));
    }

    /**
     * Kata sandi hanya muncul sekali di halaman berikutnya, lalu hilang dari sesi.
     */
    protected function tampilkanSandi(string $nama, string $sandi)
    {
        return $this->kembali()->with('sandi', ['nama' => $nama, 'sandi' => $sandi]);
    }

    /**
     * Akun dengan role lain dianggap tidak ada, jadi mengganti ID di alamat tidak membuka akses.
     */
    protected function temukan(int $id, array $role): User
    {
        $user = model(UserModel::class)->findById($id);

        if ($user === null || ! $user->inGroup(...$role)) {
            throw PageNotFoundException::forPageNotFound('Akun tidak ditemukan.');
        }

        return $user;
    }
}
