<?php

namespace App\Controllers;

use App\Models\FavoritModel;
use App\Models\KegiatanModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Favorit extends BaseController
{
    public function index()
    {
        $model = model(KegiatanModel::class);

        return view('kegiatan/favorit', [
            'kegiatan' => $model->lengkap(false)->denganFavorit(auth()->id(), true)->orderBy('tanggal_mulai')->paginate(6),
            'pager'    => $model->pager,
        ]);
    }

    public function balik(int $id)
    {
        if (model(KegiatanModel::class)->lengkap(false)->find($id) === null) {
            throw PageNotFoundException::forPageNotFound('Kegiatan tidak ditemukan.');
        }

        model(FavoritModel::class)->balik(auth()->id(), $id);

        // Kembali ke kartu yang sama, supaya posisi baca tidak hilang.
        return redirect()->to(strtok(previous_url(), '#') . '#kegiatan-' . $id);
    }
}
