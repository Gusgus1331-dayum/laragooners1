<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TambahAlamat extends Migration
{
    public function up()
    {
        $this->forge->addColumn('akun', ['alamat' => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true, 'after' => 'asal']]);
    }

    public function down()
    {
        $this->forge->dropColumn('akun', 'alamat');
    }
}
