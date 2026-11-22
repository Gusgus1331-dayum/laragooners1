<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFotoToKegiatan extends Migration
{
    public function up()
    {
        $this->forge->addColumn('kegiatan', [
            'foto' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('kegiatan', 'foto');
    }
}
