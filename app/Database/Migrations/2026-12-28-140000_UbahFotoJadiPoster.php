<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UbahFotoJadiPoster extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('kegiatan', [
            'foto' => ['name' => 'poster_flyer', 'type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addColumn('kegiatan', [
            'poster_kartu' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'poster_flyer'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('kegiatan', 'poster_kartu');
        $this->forge->modifyColumn('kegiatan', [
            'poster_flyer' => ['name' => 'foto', 'type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
    }
}
