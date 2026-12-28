<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\PengolahGambar;
use Throwable;

/**
 * Satu foto kampus untuk dashboard, halaman masuk, dan halaman buat akun.
 */
class FotoKampus extends BaseController
{
    public function form()
    {
        return view('foto_kampus');
    }

    public function simpan()
    {
        $maks  = PengolahGambar::maksKampus();
        $pesan = ['uploaded' => "Pilih foto dulu. Ukurannya maksimal {$maks} MB.", 'max_size' => "Foto maksimal {$maks} MB."] + PengolahGambar::PESAN;

        if (! $this->validateData([], ['foto' => 'uploaded[foto]|' . PengolahGambar::aturan('foto', $maks)], ['foto' => $pesan])) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $lama     = berkas_foto_kampus();
        $pengolah = PengolahGambar::kampus();

        try {
            $pengolah->buat($this->request->getFile('foto')->getTempName());
        } catch (Throwable $e) {
            log_message('error', 'Gagal menyimpan foto kampus: ' . $e->getMessage());

            return redirect()->back()->with('errors', ['Foto belum tersimpan. Coba lagi dengan gambar lain.']);
        }

        // Foto lama baru dihapus setelah yang baru berhasil ditulis.
        $pengolah->hapus($lama);
        AuditLogger::catat('ganti foto kampus');

        return redirect()->to(site_url('dashboard'))->with('success', 'Foto kampus sudah diganti.');
    }

    public function hapus()
    {
        PengolahGambar::kampus()->hapus(berkas_foto_kampus());
        AuditLogger::catat('hapus foto kampus');

        return redirect()->to(site_url('dashboard'))->with('success', 'Foto kampus sudah dihapus.');
    }
}
