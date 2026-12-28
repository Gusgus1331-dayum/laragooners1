<?php

namespace App\Models;

use CodeIgniter\I18n\Time;
use CodeIgniter\Model;

class DokumentasiModel extends Model
{
    public const MAKS = 30;

    protected $table         = 'dokumentasi';
    protected $returnType    = 'array';
    protected $allowedFields = ['kegiatan_id', 'berkas', 'thumbnail', 'keterangan', 'created_at'];

    public function milik(int $kegiatanId): array
    {
        return $this->where('kegiatan_id', $kegiatanId)->orderBy('id')->findAll();
    }

    /**
     * Menyimpan semua foto, atau tidak sama sekali jika melewati batas (AC-P24.3).
     *
     * @param list<array{berkas: string, thumbnail: string}> $foto
     */
    public function tambah(int $kegiatanId, array $foto, string $keterangan): ?string
    {
        $this->db->transException(true)->transStart();
        model(KegiatanModel::class)->kunci($kegiatanId);
        $sisa = self::MAKS - $this->where('kegiatan_id', $kegiatanId)->countAllResults();

        if (count($foto) > $sisa) {
            $this->db->transRollback();

            return $sisa <= 0
                ? 'Kegiatan ini sudah punya ' . self::MAKS . ' foto. Hapus beberapa dulu.'
                : "Tersisa tempat untuk {$sisa} foto. Kurangi pilihanmu.";
        }

        foreach ($foto as $satu) {
            $this->insert($satu + ['kegiatan_id' => $kegiatanId, 'keterangan' => $keterangan ?: null, 'created_at' => Time::now()->toDateTimeString()]);
        }

        $this->db->transComplete();

        return null;
    }
}
