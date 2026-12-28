<?php

namespace App\Models;

use CodeIgniter\I18n\Time;
use CodeIgniter\Model;

class FavoritModel extends Model
{
    protected $table         = 'favorit';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'kegiatan_id', 'created_at'];

    /**
     * Menambah favorit, atau menghapusnya jika sudah ada.
     */
    public function balik(int $userId, int $kegiatanId): void
    {
        $data = ['user_id' => $userId, 'kegiatan_id' => $kegiatanId];
        $this->where($data)->delete();

        if ($this->db->affectedRows() === 0) {
            // ignore: dua klik bersamaan tetap menghasilkan satu baris karena indeks unik.
            $this->ignore()->insert($data + ['created_at' => Time::now()->toDateTimeString()]);
        }
    }

    /**
     * Jumlah favorit yang tampil di halaman Favorit, jadi draft tidak dihitung.
     */
    public function jumlah(int $userId): int
    {
        return $this->join('kegiatan', 'kegiatan.id = favorit.kegiatan_id')
            ->where(['favorit.user_id' => $userId, 'kegiatan.status' => 'terbit'])
            ->countAllResults();
    }
}
