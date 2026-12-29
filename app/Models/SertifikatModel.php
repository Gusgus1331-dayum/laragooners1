<?php

namespace App\Models;

use CodeIgniter\I18n\Time;
use CodeIgniter\Model;

/**
 * Aturan sertifikat PRD 6.4. Baris tidak pernah dihapus, jadi nomornya tidak terpakai ulang.
 */
class SertifikatModel extends Model
{
    protected $table         = 'sertifikat';
    protected $returnType    = 'array';
    protected $allowedFields = ['pendaftaran_id', 'nomor', 'diterbitkan_pada', 'dicabut_pada'];

    /**
     * @param array $data Kolom `bersertifikat`, `status_daftar`, `hadir`, dan `tanggal_selesai`.
     */
    public static function tersedia(array $data): bool
    {
        return (int) $data['bersertifikat'] === 1
            && $data['status_daftar'] === 'terdaftar'
            && $data['hadir'] === '1'
            && Time::now()->toDateTimeString() >= $data['tanggal_selesai'];
    }

    /**
     * Data sertifikat milik pengguna, atau null jika bukan miliknya atau belum tersedia.
     * Nomor dibuat pada unduhan pertama.
     */
    public function ambil(int $pendaftaranId, int $userId): ?array
    {
        $data = $this->db->table('pendaftaran p')
            ->select('p.id, p.status AS status_daftar, p.hadir, k.id AS kegiatan_id, k.bersertifikat, k.judul, k.tanggal_mulai, k.tanggal_selesai, a.nama')
            ->join('kegiatan k', 'k.id = p.kegiatan_id')
            ->join('akun a', 'a.id = p.user_id')
            ->where(['p.id' => $pendaftaranId, 'p.user_id' => $userId])
            ->get()->getRowArray();

        if ($data === null || ! self::tersedia($data)) {
            return null;
        }

        return $data + ['nomor' => $this->nomor($data)];
    }

    private function nomor(array $data): string
    {
        // Kegiatan dikunci, supaya dua unduhan pertama yang bersamaan tidak mendapat urutan yang sama.
        $this->db->transException(true)->transStart();
        model(KegiatanModel::class)->kunci((int) $data['kegiatan_id']);
        $nomor = $this->where('pendaftaran_id', $data['id'])->first()['nomor'] ?? null;

        if ($nomor === null) {
            $urut  = $this->join('pendaftaran p', 'p.id = sertifikat.pendaftaran_id')->where('p.kegiatan_id', $data['kegiatan_id'])->countAllResults() + 1;
            $nomor = sprintf('PKK/%s/%d/%04d', substr($data['tanggal_selesai'], 0, 4), $data['kegiatan_id'], $urut);
            $this->insert(['pendaftaran_id' => $data['id'], 'nomor' => $nomor, 'diterbitkan_pada' => Time::now()->toDateTimeString()]);
        }

        $this->db->transComplete();

        return $nomor;
    }
}
