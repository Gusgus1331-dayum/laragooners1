<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tanggal pendaftaran mulai dibuka. Kosong berarti langsung dibuka setelah terbit, seperti sebelumnya.
 */
class TambahBukaDaftar extends Migration
{
    public function up()
    {
        $this->forge->addColumn('kegiatan', ['buka_daftar' => ['type' => 'DATETIME', 'null' => true, 'after' => 'tanggal_selesai']]);
    }

    public function down()
    {
        $this->forge->dropColumn('kegiatan', 'buka_daftar');
    }
}
