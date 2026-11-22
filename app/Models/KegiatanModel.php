<?php

namespace App\Models;

use CodeIgniter\Model;

class KegiatanModel extends Model
{
    protected $table = 'kegiatan';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['judul', 'kategori', 'kuota', 'foto'];
    protected $useTimestamps = false;

    public function semua(): array
    {
        return $this->orderBy('id', 'ASC')->findAll();
    }

    public function cari(int $id): ?array
    {
        return $this->find($id);
    }

    public function ringkasanKategori(): array
    {
        return $this->builder()
            ->select('kategori')
            ->selectCount('id', 'total')
            ->groupBy('kategori')
            ->orderBy('total', 'DESC')
            ->get()
            ->getResultArray();
    }
    public function daftarKategori(): array
    {
        return $this->builder()
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori', 'ASC')
            ->get()->getResultArray();
    }
}
