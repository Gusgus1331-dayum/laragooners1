<?php

namespace App\Models;

use CodeIgniter\I18n\Time;
use CodeIgniter\Model;

/**
 * Pengajuan perubahan data diri peserta. Data di akun baru berubah setelah admin menyetujuinya.
 * Metode yang mengubah data mengembalikan pesan galat, atau null jika berhasil.
 */
class PengajuanDataModel extends Model
{
    protected $table         = 'pengajuan_data';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'nama', 'nim', 'prodi', 'alasan', 'status', 'catatan', 'created_at'];

    /**
     * @param array{nama: string, alasan: string, nim?: string, prodi?: string} $data
     */
    public function ajukan(int $userId, array $data): ?string
    {
        $this->db->transException(true)->transStart();
        $akun  = $this->db->query('SELECT nama, nim, prodi FROM akun WHERE id = ? FOR UPDATE', [$userId])->getRowArray();
        $galat = match (true) {
            $this->milik($userId, 'menunggu') !== null => 'Pengajuanmu masih menunggu admin. Batalkan dulu kalau mau mengganti isinya.',
            array_diff_assoc(array_intersect_key($data, $akun), $akun) === [] => 'Belum ada yang berubah. Ubah data yang salah dulu.',
            default => null,
        };

        if ($galat === null) {
            // Baris baru mendapat nomor baru, jadi admin tidak mungkin menyetujui isi yang belum ia lihat.
            $this->where('user_id', $userId)->delete();
            $this->insert($data + ['user_id' => $userId, 'created_at' => Time::now()->toDateTimeString()]);
        }

        $this->db->transComplete();

        return $galat;
    }

    public function batalkan(int $userId): void
    {
        $this->where(['user_id' => $userId, 'status' => 'menunggu'])->delete();
    }

    public function setujui(int $id): ?string
    {
        $this->db->transException(true)->transStart();
        $ajuan = $this->kunci($id);
        $galat = match (true) {
            $ajuan === null => 'Pengajuan ini sudah dibatalkan atau sudah diproses.',
            $ajuan['nim'] !== null && $this->db->table('akun')->where(['nim' => $ajuan['nim'], 'id !=' => $ajuan['user_id']])->countAllResults() > 0
                => 'NIM ini sudah dipakai akun lain. Tolak pengajuannya atau periksa akun itu.',
            default => null,
        };

        if ($galat === null) {
            // Pengunjung luar tidak mengirim NIM dan prodi, jadi kolom kosong dilewati.
            $this->db->table('akun')->where('id', $ajuan['user_id'])
                ->update(array_filter(['nama' => $ajuan['nama'], 'nim' => $ajuan['nim'], 'prodi' => $ajuan['prodi']], static fn ($nilai): bool => $nilai !== null));
            $this->update($id, ['status' => 'disetujui']);
        }

        $this->db->transComplete();

        return $galat;
    }

    public function tolak(int $id, string $catatan): ?string
    {
        $this->db->transException(true)->transStart();
        $ada = $this->kunci($id) !== null;

        if ($ada) {
            $this->update($id, ['status' => 'ditolak', 'catatan' => $catatan]);
        }

        $this->db->transComplete();

        return $ada ? null : 'Pengajuan ini sudah dibatalkan atau sudah diproses.';
    }

    public function milik(int $userId, ?string $status = null): ?array
    {
        return $this->where(['user_id' => $userId] + ($status === null ? [] : ['status' => $status]))->first();
    }

    /**
     * Pengajuan yang menunggu admin, yang terlama dulu.
     *
     * @return list<array{user_id: string, nama: string, created_at: string}>
     */
    public function menunggu(): array
    {
        return $this->select('pengajuan_data.user_id, pengajuan_data.created_at, akun.nama')
            ->join('akun', 'akun.id = pengajuan_data.user_id')
            ->where('pengajuan_data.status', 'menunggu')
            ->orderBy('pengajuan_data.id')
            ->findAll();
    }

    /**
     * Mengunci pengajuan yang masih menunggu, supaya dua admin tidak memprosesnya bersamaan.
     */
    private function kunci(int $id): ?array
    {
        return $this->db->query("SELECT * FROM pengajuan_data WHERE id = ? AND status = 'menunggu' FOR UPDATE", [$id])->getRowArray();
    }
}
