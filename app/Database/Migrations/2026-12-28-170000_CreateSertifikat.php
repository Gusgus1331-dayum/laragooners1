<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSertifikat extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'pendaftaran_id'   => ['type' => 'INT', 'unsigned' => true, 'unique' => true],
            'nomor'            => ['type' => 'VARCHAR', 'constraint' => 40, 'unique' => true],
            'diterbitkan_pada' => ['type' => 'DATETIME'],
            'dicabut_pada'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('pendaftaran_id', 'pendaftaran', 'id');
        $this->forge->createTable('sertifikat', false, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('sertifikat');
    }
}
