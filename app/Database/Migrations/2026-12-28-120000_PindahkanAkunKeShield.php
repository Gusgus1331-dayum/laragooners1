<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use RuntimeException;

/**
 * Menyalin akun dari tabel lama `users` ke tabel Shield. Tabel `users` tidak diubah.
 */
class PindahkanAkunKeShield extends Migration
{
    private const ROLE = [
        'viewer'     => 'mahasiswa',
        'mahasiswa'  => 'mahasiswa',
        'admin'      => 'admin',
        'superadmin' => 'superadmin',
        'pemantau'   => 'pemantau',
    ];

    public function up()
    {
        $this->db->resetDataCache();

        if (! $this->db->tableExists('akun')) {
            throw new RuntimeException('Tabel Shield belum ada. Jalankan: php spark migrate --all');
        }

        // Dicek dulu supaya migrasi bisa diulang jika penyalinan sempat gagal.
        if (! $this->db->fieldExists('nama', 'akun')) {
            $this->forge->addColumn('akun', [
                'nama' => ['type' => 'VARCHAR', 'constraint' => 100, 'default' => '', 'after' => 'username'],
                'nim'  => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'nama', 'unique' => true],
            ]);
        }

        $lama = $this->db->table('users')->get()->getResultArray();
        $kini = date('Y-m-d H:i:s');

        $this->db->transException(true)->transStart();

        foreach ($lama as $akun) {
            $this->db->table('akun')->insert([
                'id'         => $akun['id'],
                'nama'       => $akun['nama'],
                'active'     => 1,
                'created_at' => $kini,
                'updated_at' => $kini,
            ]);
            $this->db->table('auth_identities')->insert([
                'user_id'    => $akun['id'],
                'type'       => 'email_password',
                'secret'     => $akun['email'],
                'secret2'    => $akun['password'],
                'created_at' => $kini,
                'updated_at' => $kini,
            ]);
            $this->db->table('auth_groups_users')->insert([
                'user_id'    => $akun['id'],
                'group'      => self::ROLE[$akun['role']] ?? 'mahasiswa',
                'created_at' => $kini,
            ]);
        }

        if ($this->db->table('akun')->countAllResults() !== count($lama)) {
            throw new RuntimeException('Jumlah akun setelah dipindahkan tidak sama. Pemindahan dibatalkan.');
        }

        $this->db->transComplete();
    }

    public function down()
    {
        $this->db->table('akun')->emptyTable();
        $this->forge->dropColumn('akun', ['nama', 'nim']);
    }
}
