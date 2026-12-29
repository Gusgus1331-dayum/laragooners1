<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Models\PengajuanDataModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Perubahan nama, NIM, dan prodi: diajukan peserta, diputuskan admin.
 */
class PengajuanData extends BaseController
{
    public function ajukan()
    {
        $kolom = peran() === 'mahasiswa' ? ['nama', 'nim', 'prodi'] : ['nama'];
        $data  = [];

        foreach ([...$kolom, 'alasan'] as $nama) {
            $data[$nama] = trim((string) $this->request->getPost($nama));
        }

        $aturan = array_intersect_key(UserModel::ATURAN_DATA, $data) + ['alasan' => 'required|max_length[200]'];

        if (isset($data['nim'])) {
            $data['nim']    = strtoupper($data['nim']);
            $aturan['nim'] .= '|is_unique[akun.nim,id,' . (int) auth()->id() . ']';
        }

        $sah   = $this->validateData($data, $aturan, UserModel::PESAN_DATA + ['alasan' => ['required' => 'Isi alasan perubahan.', 'max_length' => 'Alasan maksimal 200 karakter.']]);
        $galat = $sah ? model(PengajuanDataModel::class)->ajukan(auth()->id(), $data) : $this->validator->getErrors();

        if ($galat !== null) {
            return $this->keProfil()->with('errors', $galat)->with('isian', $data);
        }

        AuditLogger::catat('ajukan ubah data');

        return $this->keProfil()->with('success', 'Pengajuan sudah dikirim. Datamu berubah setelah admin menyetujuinya.');
    }

    public function batalkan()
    {
        model(PengajuanDataModel::class)->batalkan(auth()->id());

        return $this->keProfil()->with('success', 'Pengajuan sudah dibatalkan.');
    }

    public function setujui(int $id)
    {
        $userId = $this->pemilik($id);

        return $this->selesai($userId, model(PengajuanDataModel::class)->setujui($id), 'setujui ubah data', 'Data peserta sudah diperbarui.');
    }

    public function tolak(int $id)
    {
        $userId = $this->pemilik($id);
        $data   = ['catatan' => trim((string) $this->request->getPost('catatan'))];

        if (! $this->validateData($data, ['catatan' => 'required|max_length[200]'], ['catatan' => ['required' => 'Isi alasan penolakan.', 'max_length' => 'Alasan maksimal 200 karakter.']])) {
            return redirect()->to(site_url("mahasiswa/{$userId}"))->with('errors', $this->validator->getErrors());
        }

        return $this->selesai($userId, model(PengajuanDataModel::class)->tolak($id, $data['catatan']), 'tolak ubah data', 'Pengajuan sudah ditolak.');
    }

    private function pemilik(int $id): int
    {
        return (int) (model(PengajuanDataModel::class)->find($id)['user_id'] ?? throw PageNotFoundException::forPageNotFound('Pengajuan tidak ditemukan.'));
    }

    private function selesai(int $userId, ?string $galat, string $aksi, string $pesan)
    {
        if ($galat === null) {
            AuditLogger::catat($aksi, 'akun ' . $userId);
        }

        return redirect()->to(site_url("mahasiswa/{$userId}"))->with($galat === null ? 'success' : 'error', $galat ?? $pesan);
    }

    private function keProfil()
    {
        return redirect()->to(site_url('profil/ubah-data'));
    }
}
