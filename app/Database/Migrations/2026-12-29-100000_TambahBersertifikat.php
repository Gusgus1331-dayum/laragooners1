<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Admin memilih kegiatan mana yang memberi sertifikat. Kegiatan yang sertifikatnya sudah pernah diunduh tetap memberi.
 */
class TambahBersertifikat extends Migration
{
    public function up()
    {
        $this->forge->addColumn('kegiatan', ['bersertifikat' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'after' => 'untuk_umum']]);
        $this->db->query('UPDATE kegiatan SET bersertifikat = 1 WHERE id IN (SELECT p.kegiatan_id FROM sertifikat s JOIN pendaftaran p ON p.id = s.pendaftaran_id)');
    }

    public function down()
    {
        $this->forge->dropColumn('kegiatan', 'bersertifikat');
    }
}
