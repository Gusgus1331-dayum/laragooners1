<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\PengolahGambar;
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
            'poster' => 'uploaded[poster]|' . PengolahGambar::aturan('poster'),
        ];

        if (! $this->validateData([], $rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $pengolah = PengolahGambar::poster();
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

    public function hapus(int $id)
    {
        $item = $this->temukan($id);
        model(KegiatanModel::class)->update($id, ['poster_kartu' => null, 'poster_flyer' => null]);
        PengolahGambar::poster()->hapus([$item['poster_kartu'], $item['poster_flyer']]);
        AuditLogger::catat('hapus poster', 'kegiatan ' . $id);

        return redirect()->to(site_url('kegiatan/' . $id))->with('success', 'Poster sudah dihapus.');
    }

    private function temukan(int $id): array
    {
        return model(KegiatanModel::class)->lengkap(true)->find($id)
            ?? throw PageNotFoundException::forPageNotFound('Kegiatan tidak ditemukan.');
    }
}
