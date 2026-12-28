<?php

namespace App\Models;

use CodeIgniter\Model;

class NarasumberModel extends Model
{
    protected $table         = 'narasumber';
    protected $returnType    = 'array';
    protected $allowedFields = ['kegiatan_id', 'nama', 'jabatan_info', 'foto'];

    public function milik(int $kegiatanId): array
    {
        return $this->where('kegiatan_id', $kegiatanId)->orderBy('id')->findAll();
    }
}
