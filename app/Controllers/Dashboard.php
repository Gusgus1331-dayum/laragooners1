<?php

namespace App\Controllers;

use App\Models\KegiatanModel;
use App\Models\PengajuanDataModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (adalah_peserta()) {
            return redirect()->to(site_url('kegiatan-saya'));
        }

        $model = model(KegiatanModel::class);

        return view('dashboard', [
            'angka'    => $model->ringkasan(),
            'perlu'    => boleh_kelola() ? $model->perluDikerjakan() : null,
            'ajuan'    => boleh_kelola() ? model(PengajuanDataModel::class)->menunggu() : [],
            'terdekat' => $model->lengkap(false)->berstatus('berjalan')->orderBy('tanggal_mulai')->findAll(5),
        ]);
    }
}
