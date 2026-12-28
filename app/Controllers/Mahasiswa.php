<?php

namespace App\Controllers;

use App\Models\UserModel;

class Mahasiswa extends KelolaAkun
{
    protected const HALAMAN    = 'mahasiswa';
    protected const ROLE       = ['mahasiswa'];
    protected const ROLE_RESET = ['mahasiswa'];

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
}
