<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Models\KategoriModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Kategori extends BaseController
{
    public function index()
    {
        return view('kategori/index', ['kategori' => model(KategoriModel::class)->daftar()]);
    }

    public function simpan()
    {
        return $this->tulis(null, 'Kategori sudah ditambahkan.');
    }

    public function perbarui(int $id)
    {
        $this->pastikanAda($id);

        return $this->tulis($id, 'Nama kategori sudah diubah.');
    }

    public function hapus(int $id)
    {
        $this->pastikanAda($id);

        if (! model(KategoriModel::class)->hapusJikaKosong($id)) {
            return $this->kembali('error', 'Kategori ini masih dipakai kegiatan, jadi tidak bisa dihapus.');
        }

        AuditLogger::catat('hapus kategori', 'kategori ' . $id);

        return $this->kembali('success', 'Kategori sudah dihapus.');
    }

    private function tulis(?int $id, string $sukses)
    {
        $data  = ['nama' => trim((string) $this->request->getPost('nama'))];
        $sah   = $this->validateData($data, ['nama' => 'required|min_length[3]|max_length[80]|is_unique[kategori.nama,id,' . (int) $id . ']'], [
            'nama' => [
                'required'   => 'Isi nama kategori.',
                'min_length' => 'Nama kategori minimal 3 karakter.',
                'max_length' => 'Nama kategori maksimal 80 karakter.',
                'is_unique'  => 'Nama kategori ini sudah ada.',
            ],
        ]);

        if (! $sah) {
            return $this->kembali('errors', $this->validator->getErrors());
        }

        $model = model(KategoriModel::class);
        $id === null ? $id = $model->insert($data) : $model->update($id, $data);
        AuditLogger::catat('simpan kategori', 'kategori ' . $id);

        return $this->kembali('success', $sukses);
    }

    private function kembali(string $jenis, $pesan)
    {
        return redirect()->to(site_url('kategori'))->with($jenis, $pesan);
    }

    private function pastikanAda(int $id): void
    {
        if (model(KategoriModel::class)->find($id) === null) {
            throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }
    }
}
