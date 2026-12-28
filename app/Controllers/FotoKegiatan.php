<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Models\KegiatanModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class FotoKegiatan extends BaseController
{
    private function temukan(int $id): array
    {
        $item = (new KegiatanModel())->cari($id);
        if ($item === null) {
            throw PageNotFoundException::forPageNotFound('Kegiatan tidak ditemukan.');
        }
        return $item;
    }

    public function form(int $id)
    {
        return view('kegiatan/foto_form', [
            'item' => $this->temukan($id),
        ]);
    }

    public function simpan(int $id)
    {
        $item = $this->temukan($id);

        $rules = [
            'foto' => 'uploaded[foto]|is_image[foto]'
                . '|mime_in[foto,image/jpeg,image/png,image/webp]'
                . '|ext_in[foto,jpg,jpeg,png,webp]'
                . '|max_size[foto,2048]', // Maksimal 2MB
        ];

        if (!$this->validateData([], $rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('foto');
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return redirect()->back()->with('errors', [
                'foto' => 'File tidak valid.',
            ]);
        }

        // Simpan di folder public/uploads/kegiatan
        $dir = FCPATH . 'uploads/kegiatan';
        if (! is_dir($dir) && ! mkdir($dir, 0755, true) && ! is_dir($dir)) {
            return redirect()->back()->with('errors', [
                'foto' => 'Folder upload tidak dapat dibuat.',
            ]);
        }

        $newName = $file->getRandomName();

        try {
            $file->move($dir, $newName);
            (new KegiatanModel())->update($id, ['foto' => $newName]);
        } catch (\Throwable $e) {
            if (is_file($dir . DIRECTORY_SEPARATOR . $newName)) {
                @unlink($dir . DIRECTORY_SEPARATOR . $newName);
            }
            log_message('error', 'Gagal unggah foto kegiatan: ' . $e->getMessage());
            return redirect()->back()->with('errors', [
                'foto' => 'Upload gagal; coba kembali.',
            ]);
        }

        AuditLogger::catat('ganti poster', 'kegiatan ' . $id);

        return redirect()->to('kegiatan/' . $id)
            ->with('success', 'Foto berhasil diunggah.');
    }
}
