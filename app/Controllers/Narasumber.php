<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\PengolahGambar;
use App\Models\NarasumberModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Throwable;

class Narasumber extends BaseController
{
    public function index(int $kegiatanId)
    {
        return view('kegiatan/narasumber', [
            'item'       => $this->kegiatanTerlihat($kegiatanId),
            'narasumber' => model(NarasumberModel::class)->milik($kegiatanId),
        ]);
    }

    public function simpan(int $kegiatanId)
    {
        $this->kegiatanTerlihat($kegiatanId);
        $data = [
            'nama'         => trim((string) $this->request->getPost('nama')),
            'jabatan_info' => trim((string) $this->request->getPost('jabatan_info')),
        ];
        $foto   = $this->request->getFile('foto');
        $aturan = ['nama' => 'required|max_length[100]', 'jabatan_info' => 'max_length[150]'];

        if ($adaFoto = $foto !== null && $foto->getError() !== UPLOAD_ERR_NO_FILE) {
            $aturan['foto'] = 'uploaded[foto]|' . PengolahGambar::aturan('foto');
        }

        if (! $this->validateData($data, $aturan, [
            'nama'         => ['required' => 'Isi nama narasumber.', 'max_length' => 'Nama maksimal 100 karakter.'],
            'jabatan_info' => ['max_length' => 'Jabatan maksimal 150 karakter.'],
        ])) {
            return $this->kembali($kegiatanId)->withInput()->with('errors', $this->validator->getErrors());
        }

        $pengolah = PengolahGambar::narasumber();
        $berkas   = [];

        try {
            $berkas = $adaFoto ? $pengolah->buat($foto->getTempName()) : [];
            $id     = model(NarasumberModel::class)->insert($data + $berkas + ['kegiatan_id' => $kegiatanId]);
        } catch (Throwable $e) {
            $pengolah->hapus($berkas);
            log_message('error', 'Gagal menyimpan narasumber: ' . $e->getMessage());

            return $this->kembali($kegiatanId)->withInput()->with('error', 'Narasumber belum tersimpan. Coba lagi dengan foto lain.');
        }

        AuditLogger::catat('tambah narasumber', 'narasumber ' . $id);

        return $this->kembali($kegiatanId)->with('success', 'Narasumber sudah ditambahkan.');
    }

    public function hapus(int $id)
    {
        $model = model(NarasumberModel::class);
        $orang = $model->find($id) ?? throw PageNotFoundException::forPageNotFound('Narasumber tidak ditemukan.');
        $model->delete($id);
        PengolahGambar::narasumber()->hapus([$orang['foto']]);
        AuditLogger::catat('hapus narasumber', 'narasumber ' . $id);

        return $this->kembali((int) $orang['kegiatan_id'])->with('success', 'Narasumber sudah dihapus.');
    }

    private function kembali(int $kegiatanId)
    {
        return redirect()->to(site_url("kegiatan/{$kegiatanId}/narasumber"));
    }
}
