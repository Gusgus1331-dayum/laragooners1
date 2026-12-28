<?php

namespace App\Models;

use CodeIgniter\Model;

class LogAktivitasModel extends Model
{
    protected $table         = 'log_aktivitas';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'aksi', 'target', 'ip', 'waktu'];

    /**
     * Catatan terbaru beserta nama dan email pelakunya (FR-P32).
     */
    public function saring(string $pengguna, string $aksi, string $tanggal): static
    {
        $this->select('log_aktivitas.*, a.nama, i.secret AS email')
            ->join('akun a', 'a.id = log_aktivitas.user_id', 'left')
            ->join('auth_identities i', "i.user_id = a.id AND i.type = 'email_password'", 'left')
            ->orderBy('log_aktivitas.id', 'DESC');

        if ($pengguna !== '') {
            $pengguna = strtr($pengguna, ['!' => '!!', '%' => '!%', '_' => '!_']);
            $this->groupStart()->like('a.nama', $pengguna)->orLike('i.secret', $pengguna)->groupEnd();
        }

        if ($aksi !== '') {
            $this->where('aksi', $aksi);
        }

        if ($tanggal !== '') {
            $this->where('waktu >=', $tanggal . ' 00:00:00')->where('waktu <=', $tanggal . ' 23:59:59');
        }

        return $this;
    }

    /**
     * @return list<string>
     */
    public function daftarAksi(): array
    {
        return array_column($this->db->table($this->table)->distinct()->select('aksi')->orderBy('aksi')->get()->getResultArray(), 'aksi');
    }
}
