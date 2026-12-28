<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Pengajuan perubahan nama, NIM, dan prodi yang menunggu persetujuan admin. Satu akun hanya menyimpan pengajuan terakhir.
 */
class CreatePengajuanData extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'nama'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'nim'        => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'prodi'      => ['type' => 'VARCHAR', 'constraint' => 2, 'null' => true],
            'alasan'     => ['type' => 'VARCHAR', 'constraint' => 200],
            'status'     => ['type' => 'ENUM', 'constraint' => ['menunggu', 'disetujui', 'ditolak'], 'default' => 'menunggu'],
            'catatan'    => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('user_id');
        $this->forge->addForeignKey('user_id', 'akun', 'id', '', 'CASCADE');
        $this->forge->createTable('pengajuan_data', false, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('pengajuan_data');
    }
}
