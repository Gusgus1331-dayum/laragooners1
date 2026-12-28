<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFavorit extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'kegiatan_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'created_at'  => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['user_id', 'kegiatan_id']);
        $this->forge->addForeignKey('user_id', 'akun', 'id', '', 'CASCADE');
        $this->forge->addForeignKey('kegiatan_id', 'kegiatan', 'id', '', 'CASCADE');
        $this->forge->createTable('favorit', false, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('favorit');
    }
}
