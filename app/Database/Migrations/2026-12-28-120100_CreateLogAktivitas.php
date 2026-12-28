<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLogAktivitas extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'      => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'aksi'    => ['type' => 'VARCHAR', 'constraint' => 50],
            'target'  => ['type' => 'VARCHAR', 'constraint' => 190, 'default' => ''],
            'ip'      => ['type' => 'VARCHAR', 'constraint' => 45],
            'waktu'   => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('waktu');
        $this->forge->createTable('log_aktivitas', false, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('log_aktivitas');
    }
}
