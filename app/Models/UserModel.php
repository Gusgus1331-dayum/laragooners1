<?php

namespace App\Models;

use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Shield\Models\UserModel as ShieldUserModel;
use Throwable;

class UserModel extends ShieldUserModel
{
    /**
     * Kebijakan kata sandi (FR-P06). bcrypt hanya membaca 72 byte pertama.
     */
    public const ATURAN_SANDI = ['required', 'min_length[8]', 'max_byte[72]', 'regex_match[/^(?=.*[A-Za-z])(?=.*\d)/s]'];

    protected function initialize(): void
    {
        parent::initialize();

        $this->allowedFields = [...$this->allowedFields, 'nama', 'nim'];
    }

    /**
     * Membuat akun aktif dengan satu role. Semua baris tersimpan, atau tidak sama sekali.
     *
     * @param array{nama: string, email: string, password: string, nim?: string} $data
     */
    public function buatAkun(array $data, string $role): User
    {
        $this->db->transException(true)->transStart();

        try {
            $id   = $this->insert(new User($data + ['active' => true]));
            $user = $this->findById($id);
            $user->addGroup($role);
            $this->db->transComplete();
        } catch (Throwable $e) {
            // Tanpa reset, transaksi berikutnya di koneksi ini ikut dibatalkan.
            $this->db->transRollback();
            $this->db->resetTransStatus();

            throw $e;
        }

        return $user;
    }
}
