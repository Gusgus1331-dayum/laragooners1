<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\PengolahGambar;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Throwable;

/**
 * Foto wajah termasuk data pribadi, jadi hanya terlihat pemiliknya dan pengelola (NFR-P10).
 */
class FotoProfil extends BaseController
{
    public function gambar(int $id)
    {
        $user   = $id === (int) auth()->id() || boleh_kelola() ? model(UserModel::class)->findById($id) : null;
        $lokasi = PengolahGambar::profil()->lokasi((string) $user?->foto)
            ?? throw PageNotFoundException::forPageNotFound('Foto tidak ditemukan.');

        return $this->response->setContentType(str_ends_with($lokasi, '.webp') ? 'image/webp' : 'image/jpeg', '')
            ->setBody(file_get_contents($lokasi));
    }

    public function simpan()
    {
        if (! $this->validateData([], ['foto' => 'uploaded[foto]|' . PengolahGambar::aturan('foto')], ['foto' => PengolahGambar::PESAN])) {
            return $this->kembali('errors', $this->validator->getErrors());
        }

        try {
            $baru = PengolahGambar::profil()->buat($this->request->getFile('foto')->getTempName());
        } catch (Throwable $e) {
            log_message('error', 'Gagal menyimpan foto profil: ' . $e->getMessage());

            return $this->kembali('errors', ['Foto belum tersimpan. Coba lagi dengan gambar lain.']);
        }

        $this->ganti($baru['foto']);
        AuditLogger::catat('ganti foto profil');

        return $this->kembali('success', 'Foto profil sudah diganti.');
    }

    public function hapus()
    {
        $this->ganti(null);
        AuditLogger::catat('hapus foto profil');

        return $this->kembali('success', 'Foto profil sudah dihapus.');
    }

    /**
     * Berkas lama baru dihapus setelah database memakai yang baru.
     */
    private function ganti(?string $berkas): void
    {
        $user = auth()->user();
        $lama = $user->foto;
        model(UserModel::class)->builder()->where('id', $user->id)->update(['foto' => $berkas]);
        $user->foto = $berkas;
        PengolahGambar::profil()->hapus([$lama]);
    }

    private function kembali(string $jenis, $pesan)
    {
        return redirect()->to(site_url('profil'))->with($jenis, $pesan);
    }
}
