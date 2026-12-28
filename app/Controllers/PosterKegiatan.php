<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\PengolahPoster;
use App\Models\KegiatanModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Throwable;

class PosterKegiatan extends BaseController
{
    public function form(int $id)
    {
        return view('kegiatan/poster', ['item' => $this->temukan($id)]);
    }

    public function simpan(int $id)
    {
        $item  = $this->temukan($id);
        $rules = [
            // Batas 5000 px menjaga memori, karena gambar kecil di disk bisa sangat besar saat dibuka.
            'poster' => 'uploaded[poster]|max_size[poster,2048]|is_image[poster]'
                . '|mime_in[poster,image/jpeg,image/png,image/webp]|ext_in[poster,jpg,jpeg,png,webp]'
                . '|max_dims[poster,5000,5000]',
        ];

        if (! $this->validateData([], $rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $pengolah = new PengolahPoster();
        $baru     = [];

        try {
            $baru = $pengolah->buat($this->request->getFile('poster')->getTempName());
            model(KegiatanModel::class)->update($id, $baru);
        } catch (Throwable $e) {
            $pengolah->hapus($baru);
            log_message('error', 'Gagal menyimpan poster: ' . $e->getMessage());

            return redirect()->back()->with('errors', ['Poster belum tersimpan. Coba lagi dengan gambar lain.']);
        }

        // Berkas lama baru dihapus setelah berkas baru dan database berhasil (AC-P15.4).
        $pengolah->hapus([$item['poster_kartu'], $item['poster_flyer']]);
        AuditLogger::catat('ganti poster', 'kegiatan ' . $id);

        return redirect()->to(site_url('kegiatan/' . $id))->with('success', 'Poster sudah diganti.');
    }

    private function temukan(int $id): array
    {
        return model(KegiatanModel::class)->find($id)
            ?? throw PageNotFoundException::forPageNotFound('Kegiatan tidak ditemukan.');
    }
}
