<?php

namespace App\Controllers;

use App\Models\FavoritModel;
use App\Models\KegiatanModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Favorit extends BaseController
{
    /**
     * Favorit sekarang satu bagian di Kegiatan saya. Alamat lama tetap jalan.
     */
    public function index()
    {
        return redirect()->to(site_url('kegiatan-saya') . '?bagian=favorit');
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
