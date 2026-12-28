<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\PengolahGambar;
use App\Models\DokumentasiModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Throwable;

class Dokumentasi extends BaseController
{
    /**
     * Galeri untuk semua pengguna login. Form unggah dan tombol hapus hanya untuk pengelola.
     */
    public function index(int $kegiatanId)
    {
        return view('kegiatan/dokumentasi', [
            'item' => $this->kegiatanTerlihat($kegiatanId),
            'foto' => model(DokumentasiModel::class)->milik($kegiatanId),
        ]);
    }

    /**
     * Berkas ada di luar folder publik, jadi selalu lewat sini. Nama berkasnya hanya dari database.
     */
    public function gambar(int $id, string $ukuran)
    {
        $foto = $this->temukan($id);
        $this->kegiatanTerlihat((int) $foto['kegiatan_id']);
        $lokasi = PengolahGambar::dokumentasi()->lokasi($foto[$ukuran === 'thumb' ? 'thumbnail' : 'berkas'])
            ?? throw PageNotFoundException::forPageNotFound('Foto tidak ditemukan.');

        return $this->response->setContentType(str_ends_with($lokasi, '.webp') ? 'image/webp' : 'image/jpeg', '')
            ->setBody(file_get_contents($lokasi));
    }

    public function simpan(int $kegiatanId)
    {
        $this->kegiatanTerlihat($kegiatanId);
        $data = ['keterangan' => trim((string) $this->request->getPost('keterangan'))];

        if (! $this->validateData($data, [
            'keterangan' => 'max_length[150]',
            'foto'       => 'uploaded[foto]|' . PengolahGambar::aturan('foto'),
        ], ['keterangan' => ['max_length' => 'Keterangan maksimal 150 karakter.']])) {
            return $this->kembali($kegiatanId)->withInput()->with('errors', $this->validator->getErrors());
        }

        $pengolah = PengolahGambar::dokumentasi();
        $baru     = [];

        try {
            foreach ($this->request->getFileMultiple('foto') as $berkas) {
                $baru[] = $pengolah->buat($berkas->getTempName());
            }
            $galat = model(DokumentasiModel::class)->tambah($kegiatanId, $baru, $data['keterangan']);
        } catch (Throwable $e) {
            log_message('error', 'Gagal menyimpan dokumentasi: ' . $e->getMessage());
            $galat = 'Foto belum tersimpan. Coba lagi dengan gambar lain.';
        }

        if ($galat !== null) {
            $pengolah->hapus(array_merge(...array_map(array_values(...), $baru)));

            return $this->kembali($kegiatanId)->withInput()->with('error', $galat);
        }

        AuditLogger::catat('unggah dokumentasi', 'kegiatan ' . $kegiatanId);

        return $this->kembali($kegiatanId)->with('success', count($baru) . ' foto sudah diunggah.');
    }

    public function hapus(int $id)
    {
        $foto = $this->temukan($id);
        model(DokumentasiModel::class)->delete($id);
        PengolahGambar::dokumentasi()->hapus([$foto['berkas'], $foto['thumbnail']]);
        AuditLogger::catat('hapus dokumentasi', 'kegiatan ' . $foto['kegiatan_id']);

        return $this->kembali((int) $foto['kegiatan_id'])->with('success', 'Foto sudah dihapus.');
    }

    private function temukan(int $id): array
    {
        return model(DokumentasiModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound('Foto tidak ditemukan.');
    }

    private function kembali(int $kegiatanId)
    {
        return redirect()->to(site_url("kegiatan/{$kegiatanId}/dokumentasi"));
    }
}
