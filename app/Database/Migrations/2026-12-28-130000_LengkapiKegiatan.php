<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use RuntimeException;

/**
 * Memindahkan kategori lama ke tabel `kategori` dan menambah data kegiatan (FR-P11, AC-P35.4).
 * Setiap langkah dicek dulu, supaya migrasi bisa diulang jika sempat berhenti di tengah.
 */
class LengkapiKegiatan extends Migration
{
    public function up()
    {
        $this->db->resetDataCache();

        // Transaksi dan foreign key membutuhkan InnoDB.
        $this->db->query('ALTER TABLE kegiatan ENGINE=InnoDB');

        if (! $this->db->tableExists('kategori')) {
            $this->forge->addField([
                'id'   => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'nama' => ['type' => 'VARCHAR', 'constraint' => 80, 'unique' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('kategori', false, ['ENGINE' => 'InnoDB']);
        }

        if (! $this->db->fieldExists('kategori_id', 'kegiatan')) {
            $this->forge->addColumn('kegiatan', [
                'kategori_id'     => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'after' => 'judul'],
                'deskripsi'       => ['type' => 'TEXT', 'null' => true],
                'lokasi'          => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
                'tanggal_mulai'   => ['type' => 'DATETIME', 'null' => true],
                'tanggal_selesai' => ['type' => 'DATETIME', 'null' => true],
                'batas_daftar'    => ['type' => 'DATETIME', 'null' => true],
                'status'          => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'draft'],
                'created_at'      => ['type' => 'DATETIME', 'null' => true],
                'updated_at'      => ['type' => 'DATETIME', 'null' => true],
            ]);
        }

        if ($this->db->fieldExists('kategori', 'kegiatan')) {
            $this->pindahkanKategori();
            $this->forge->dropColumn('kegiatan', 'kategori');
            $this->db->query('ALTER TABLE kegiatan
                MODIFY kategori_id INT UNSIGNED NOT NULL,
                ADD KEY status_tanggal (status, tanggal_mulai),
                ADD CONSTRAINT kegiatan_kategori_fk FOREIGN KEY (kategori_id) REFERENCES kategori (id)');
        }

        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'kegiatan_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'status'       => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'terdaftar'],
            'hadir'        => ['type' => 'TINYINT', 'constraint' => 1, 'null' => true],
            'waktu_daftar' => ['type' => 'DATETIME'],
            'waktu_batal'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['user_id', 'kegiatan_id']);
        $this->forge->addKey(['kegiatan_id', 'status']);
        // Tanpa CASCADE: riwayat pendaftaran tidak boleh hilang karena akun atau kegiatan dihapus.
        $this->forge->addForeignKey('user_id', 'akun', 'id');
        $this->forge->addForeignKey('kegiatan_id', 'kegiatan', 'id');
        $this->forge->createTable('pendaftaran', true, ['ENGINE' => 'InnoDB']);
    }

    private function pindahkanKategori(): void
    {
        $nama = "COALESCE(NULLIF(TRIM(kategori), ''), 'Lainnya')";

        $this->db->query("INSERT IGNORE INTO kategori (nama) SELECT DISTINCT {$nama} FROM kegiatan");
        $this->db->query("UPDATE kegiatan JOIN kategori k ON k.nama = COALESCE(NULLIF(TRIM(kegiatan.kategori), ''), 'Lainnya') SET kegiatan.kategori_id = k.id");

        if ($this->db->table('kegiatan')->where('kategori_id', null)->countAllResults() !== 0) {
            throw new RuntimeException('Ada kegiatan yang kategorinya belum terpindah. Kolom lama tidak dihapus.');
        }
    }

    public function down()
    {
        $this->forge->dropTable('pendaftaran', true);
        $this->forge->addColumn('kegiatan', ['kategori' => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => '', 'after' => 'judul']]);
        $this->db->query('UPDATE kegiatan JOIN kategori k ON k.id = kegiatan.kategori_id SET kegiatan.kategori = k.nama');
        $this->db->query('ALTER TABLE kegiatan DROP FOREIGN KEY kegiatan_kategori_fk, DROP KEY status_tanggal');
        $this->forge->dropColumn('kegiatan', ['kategori_id', 'deskripsi', 'lokasi', 'tanggal_mulai', 'tanggal_selesai', 'batas_daftar', 'status', 'created_at', 'updated_at']);
        $this->forge->dropTable('kategori', true);
    }
}
