<?php

namespace App\Controllers;

use App\Models\KegiatanModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (peran() === 'mahasiswa') {
            return redirect()->to(site_url('kegiatan-saya'));
        }

        $model = model(KegiatanModel::class);

        return view('dashboard', [
            'angka'    => $model->ringkasan(),
            'perlu'    => boleh_kelola() ? $model->perluDikerjakan() : null,
            'terdekat' => $model->lengkap(false)->berstatus('berjalan')->orderBy('tanggal_mulai')->findAll(5),
        ]);
    }
}
