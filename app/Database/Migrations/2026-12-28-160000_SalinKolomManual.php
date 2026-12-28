<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Menyalin isi `lokasi_lama` dan `deskripsi_lama` ke kolom portal yang masih kosong. Kolom lama tetap disimpan.
 */
class SalinKolomManual extends Migration
{
    public function up()
    {
        $this->db->resetDataCache();

        foreach (['lokasi' => 150, 'deskripsi' => 10000] as $kolom => $panjang) {
            if ($this->db->fieldExists("{$kolom}_lama", 'kegiatan')) {
                $this->db->query("UPDATE kegiatan SET {$kolom} = LEFT({$kolom}_lama, {$panjang}) WHERE {$kolom} IS NULL");
            }
        }
    }

    public function down()
    {
        // Tidak ada struktur yang diubah.
    }
}
