<?php

namespace App\Controllers;

use App\Models\KegiatanModel;
use App\Models\UserModel;

/**
 * Akun peserta: mahasiswa dan pengunjung luar.
 */
class Mahasiswa extends KelolaAkun
{
    protected const HALAMAN    = 'mahasiswa';
    protected const ROLE       = ['mahasiswa', 'pengunjung'];
    protected const ROLE_RESET = self::ROLE;

    public function index()
    {
        $cari  = $this->request->getGet('cari');
        $cari  = is_string($cari) ? trim($cari) : '';
        $model = model(UserModel::class);

        return view('akun/mahasiswa', [
            'akun'  => $model->berperan(self::ROLE, $cari)->paginate(20),
            'pager' => $model->pager,
            'cari'  => $cari,
        ]);
    }

    /**
     * Kegiatan yang pernah diikuti satu peserta (FR-P30). Pemantau tidak mendapat rute ini.
     */
    public function riwayat(int $id)
    {
        return view('akun/riwayat', [
            'user'    => $this->temukan($id, self::ROLE),
            'riwayat' => array_reverse(model(KegiatanModel::class)->diikuti($id)),
        ]);
    }
}
