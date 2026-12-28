<?php

namespace App\Controllers;

use App\Models\LogAktivitasModel;

class LogAktivitas extends BaseController
{
    public function index()
    {
        $model  = model(LogAktivitasModel::class);
        $saring = [];

        foreach (['pengguna', 'aksi', 'tanggal'] as $kunci) {
            $nilai          = $this->request->getGet($kunci);
            $saring[$kunci] = is_string($nilai) ? trim($nilai) : '';
        }

        if (! service('validation')->check($saring['tanggal'], 'valid_date[Y-m-d]')) {
            $saring['tanggal'] = '';
        }

        return view('log', [
            'saring'     => $saring,
            'daftarAksi' => $model->daftarAksi(),
            'log'        => $model->saring(...$saring)->paginate(30),
            'pager'      => $model->pager,
        ]);
    }
}
