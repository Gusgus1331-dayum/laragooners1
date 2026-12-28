<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TambahFotoProfil extends Migration
{
    public function up()
    {
        $this->forge->addColumn('akun', ['foto' => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true, 'after' => 'telepon']]);
    }

    public function down()
    {
        $this->forge->dropColumn('akun', 'foto');
    }
}
