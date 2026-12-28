<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriModel extends Model
{
    protected $table         = 'kategori';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama'];

    /**
     * Semua kategori menurut abjad, beserta jumlah kegiatan yang memakainya.
     */
    public function daftar(): array
    {
        return $this->select('kategori.*, COUNT(kegiatan.id) AS dipakai')
            ->join('kegiatan', 'kegiatan.kategori_id = kategori.id', 'left')
            ->groupBy('kategori.id')
            ->orderBy('kategori.nama')
            ->findAll();
    }

    /**
     * Menghapus kategori yang tidak dipakai. Dicek database sekaligus, jadi tidak ada celah waktu.
     */
    public function hapusJikaKosong(int $id): bool
    {
        $this->db->query(
            'DELETE FROM kategori WHERE id = ? AND NOT EXISTS (SELECT 1 FROM kegiatan WHERE kategori_id = ?)',
            [$id, $id],
        );

        return $this->db->affectedRows() === 1;
    }
}
