<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Narasumber, dokumentasi, dan catatan acara (FR-P23, FR-P24, FR-P25).
 */
class CreateIsiAcara extends Migration
{
    public function up()
    {
        $this->forge->addColumn('kegiatan', ['catatan_acara' => ['type' => 'TEXT', 'null' => true]]);

        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'kegiatan_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'nama'         => ['type' => 'VARCHAR', 'constraint' => 100],
            'jabatan_info' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'foto'         => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('kegiatan_id', 'kegiatan', 'id', '', 'CASCADE');
        $this->forge->createTable('narasumber', false, ['ENGINE' => 'InnoDB']);

        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'kegiatan_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'berkas'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'thumbnail'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'keterangan'  => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'created_at'  => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('kegiatan_id', 'kegiatan', 'id', '', 'CASCADE');
        $this->forge->createTable('dokumentasi', false, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('dokumentasi');
        $this->forge->dropTable('narasumber');
        $this->forge->dropColumn('kegiatan', 'catatan_acara');
    }
}
