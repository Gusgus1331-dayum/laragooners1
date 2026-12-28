<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Prodi untuk mahasiswa, asal untuk pengunjung luar, dan pilihan kegiatan yang terbuka untuk umum.
 */
class TambahDataPeserta extends Migration
{
    public function up()
    {
        $this->forge->addColumn('akun', [
            'prodi'   => ['type' => 'VARCHAR', 'constraint' => 2, 'null' => true, 'after' => 'nim'],
            'asal'    => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'prodi'],
            'telepon' => ['type' => 'VARCHAR', 'constraint' => 16, 'null' => true, 'after' => 'asal'],
        ]);
        $this->forge->addColumn('kegiatan', ['untuk_umum' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0]]);
    }

    public function down()
    {
        $this->forge->dropColumn('kegiatan', 'untuk_umum');
        $this->forge->dropColumn('akun', ['prodi', 'asal', 'telepon']);
    }
}
