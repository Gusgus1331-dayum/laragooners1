<?php

namespace App\Models;

use CodeIgniter\I18n\Time;
use CodeIgniter\Model;

/**
 * Aturan pendaftaran PRD 6.4. Setiap metode publik yang mengubah data mengembalikan pesan galat, atau null jika berhasil.
 */
class PendaftaranModel extends Model
{
    protected $table         = 'pendaftaran';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'kegiatan_id', 'status', 'hadir', 'waktu_daftar', 'waktu_batal'];

    public function daftar(int $userId, int $kegiatanId): ?string
    {
        return $this->sambilMengunci($kegiatanId, function (array $kegiatan) use ($userId): ?string {
            $lama = $this->cari($userId, (int) $kegiatan['id']);

            // Klik ganda: permintaan kedua dianggap berhasil tanpa mengubah apa pun.
            if ($lama !== null && $lama['status'] === 'terdaftar') {
                return null;
            }

            if (! $kegiatan['untuk_umum'] && $this->db->table('auth_groups_users')->where(['user_id' => $userId, 'group' => 'pengunjung'])->countAllResults() > 0) {
                return 'Kegiatan ini khusus untuk mahasiswa.';
            }

            $kegiatan['terisi'] = $this->where(['kegiatan_id' => $kegiatan['id'], 'status' => 'terdaftar'])->countAllResults();
            $galat              = match (KegiatanModel::statusTurunan($kegiatan)) {
                'dibuka'  => null,
                'penuh'   => 'Kuota kegiatan ini sudah penuh.',
                'ditutup' => 'Pendaftaran kegiatan ini sudah ditutup.',
                'segera'  => 'Pendaftaran kegiatan ini belum dibuka.',
                'selesai' => 'Kegiatan ini sudah selesai.',
                default   => 'Kegiatan ini belum dibuka.',
            };

            if ($galat !== null) {
                return $galat;
            }

            // Yang pernah batal memakai baris yang sama (AP-18).
            $this->save(($lama === null ? [] : ['id' => $lama['id']]) + [
                'user_id'      => $userId,
                'kegiatan_id'  => $kegiatan['id'],
                'status'       => 'terdaftar',
                'hadir'        => null,
                'waktu_daftar' => Time::now()->toDateTimeString(),
                'waktu_batal'  => null,
            ]);

            return null;
        });
    }

    public function batal(int $userId, int $kegiatanId): ?string
    {
        return $this->sambilMengunci($kegiatanId, function (array $kegiatan) use ($userId): ?string {
            $lama = $this->cari($userId, (int) $kegiatan['id']);

            if ($lama === null || $lama['status'] !== 'terdaftar') {
                return 'Kamu tidak terdaftar di kegiatan ini.';
            }

            if (! self::bisaBatal($kegiatan)) {
                return 'Kegiatan sudah mulai, jadi pendaftaran tidak bisa dibatalkan.';
            }

            $this->update($lama['id'], ['status' => 'batal', 'waktu_batal' => Time::now()->toDateTimeString()]);

            return null;
        });
    }

    /**
     * Menandai kehadiran (FR-P26). Sertifikat yang sudah terbit ikut dicabut atau diaktifkan lagi dengan nomor yang sama.
     */
    public function tandaiHadir(int $id, bool $hadir): ?string
    {
        $kegiatanId = (int) ($this->find($id)['kegiatan_id'] ?? 0);

        return $this->sambilMengunci($kegiatanId, function (array $kegiatan) use ($id, $hadir): ?string {
            if (! self::bisaTandaiHadir($kegiatan)) {
                return 'Kehadiran baru bisa ditandai setelah kegiatan mulai.';
            }

            if ($this->find($id)['status'] !== 'terdaftar') {
                return 'Peserta ini sudah membatalkan pendaftaran.';
            }

            $this->update($id, ['hadir' => (int) $hadir]);
            $this->db->table('sertifikat')->where('pendaftaran_id', $id)
                ->update(['dicabut_pada' => $hadir ? null : Time::now()->toDateTimeString()]);

            return null;
        });
    }

    /**
     * Menandai hadir semua peserta yang belum ditandai. Yang sudah ditandai tidak hadir dibiarkan.
     */
    public function tandaiSemuaHadir(int $kegiatanId): ?string
    {
        return $this->sambilMengunci($kegiatanId, function (array $kegiatan): ?string {
            if (! self::bisaTandaiHadir($kegiatan)) {
                return 'Kehadiran baru bisa ditandai setelah kegiatan mulai.';
            }

            $this->builder()->where(['kegiatan_id' => $kegiatan['id'], 'status' => 'terdaftar', 'hadir' => null])->update(['hadir' => 1]);

            return null;
        });
    }

    public static function bisaTandaiHadir(array $kegiatan): bool
    {
        return $kegiatan['tanggal_mulai'] !== null && ! self::bisaBatal($kegiatan);
    }

    public static function bisaBatal(array $kegiatan): bool
    {
        return Time::now()->toDateTimeString() < $kegiatan['tanggal_mulai'];
    }

    public function cari(int $userId, int $kegiatanId): ?array
    {
        return $this->where(['user_id' => $userId, 'kegiatan_id' => $kegiatanId])->first();
    }

    /**
     * Pendaftar satu kegiatan dengan nama, NIM, prodi atau asal, dan email (FR-P29).
     */
    public function pendaftar(int $kegiatanId, string $cari = ''): static
    {
        if ($cari !== '') {
            $cari = strtr($cari, ['!' => '!!', '%' => '!%', '_' => '!_']);
            $this->groupStart()->like('akun.nama', $cari)->orLike('akun.nim', $cari)->groupEnd();
        }

        return $this->select('pendaftaran.*, akun.nama, akun.nim, akun.prodi, akun.asal, auth_identities.secret AS email')
            ->join('akun', 'akun.id = pendaftaran.user_id')
            ->join('auth_identities', "auth_identities.user_id = akun.id AND auth_identities.type = 'email_password'", 'left')
            ->where('kegiatan_id', $kegiatanId)
            ->orderBy('waktu_daftar')
            ->orderBy('pendaftaran.id');
    }

    /**
     * Baris kegiatan dikunci sampai selesai, jadi dua pendaftar untuk satu kursi terakhir diproses bergantian (NFR-P06).
     */
    private function sambilMengunci(int $kegiatanId, callable $kerja): ?string
    {
        $this->db->transException(true)->transStart();
        $kegiatan = model(KegiatanModel::class)->kunci($kegiatanId);
        $galat    = $kegiatan === null ? 'Kegiatan tidak ditemukan.' : $kerja($kegiatan);
        $this->db->transComplete();

        return $galat;
    }
}
