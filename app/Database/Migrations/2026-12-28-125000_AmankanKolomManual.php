<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use RuntimeException;

/**
 * Di sebagian laptop, tabel `kegiatan` sudah ditambah kolom secara manual, sehingga LengkapiKegiatan gagal.
 * Kolom itu diganti nama menjadi `<nama>_lama`. Isinya tidak dihapus.
 */
class AmankanKolomManual extends Migration
{
    private const KOLOM = ['deskripsi', 'lokasi', 'tanggal_mulai', 'tanggal_selesai', 'batas_daftar', 'status', 'created_at', 'updated_at'];

    public function up()
    {
        $this->db->resetDataCache();

        // LengkapiKegiatan sudah pernah berhasil, jadi kolomnya memang milik portal.
        if ($this->db->fieldExists('kategori_id', 'kegiatan')) {
            return;
        }

        foreach (['pendaftaran', 'favorit'] as $tabel) {
            if ($this->db->tableExists($tabel)) {
                throw new RuntimeException("Tabel {$tabel} sudah ada dan bukan buatan portal. Belum ada yang diubah. Kirim pesan ini ke pengembang.");
            }
        }

        if ($this->db->tableExists('kategori') && ! $this->db->fieldExists('nama', 'kategori')) {
            throw new RuntimeException('Tabel kategori sudah ada dengan susunan berbeda. Belum ada yang diubah. Kirim pesan ini ke pengembang.');
        }

        foreach ($this->db->query('SHOW FULL COLUMNS FROM kegiatan')->getResultArray() as $kolom) {
            if (in_array($kolom['Field'], self::KOLOM, true)) {
                // Dibuat boleh kosong, supaya kegiatan baru tetap bisa disimpan tanpa mengisi kolom lama.
                $susunan = $kolom['Collation'] === null ? '' : " COLLATE {$kolom['Collation']}";
                $this->db->query("ALTER TABLE kegiatan CHANGE `{$kolom['Field']}` `{$kolom['Field']}_lama` {$kolom['Type']}{$susunan} NULL");
            }
        }

        $this->db->resetDataCache();
    }

    public function down()
    {
        $this->db->resetDataCache();

        foreach ($this->db->query('SHOW FULL COLUMNS FROM kegiatan')->getResultArray() as $kolom) {
            $asal = substr($kolom['Field'], 0, -5);

            if (str_ends_with($kolom['Field'], '_lama') && in_array($asal, self::KOLOM, true) && ! $this->db->fieldExists($asal, 'kegiatan')) {
                $this->forge->modifyColumn('kegiatan', [$kolom['Field'] => ['name' => $asal, 'type' => $kolom['Type'], 'null' => true]]);
            }
        }
    }
}
