<?php

namespace App\Models;

use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Shield\Models\RememberModel;
use CodeIgniter\Shield\Models\UserModel as ShieldUserModel;
use Throwable;

class UserModel extends ShieldUserModel
{
    /**
     * Kebijakan kata sandi (FR-P06). bcrypt hanya membaca 72 byte pertama.
     */
    public const ATURAN_SANDI = ['required', 'min_length[8]', 'max_byte[72]', 'regex_match[/^(?=.*[A-Za-z])(?=.*\d)/s]'];

    public const PESAN_SANDI = [
        'required'    => 'Isi kata sandi.',
        'min_length'  => 'Kata sandi minimal 8 karakter.',
        'max_byte'    => 'Kata sandi terlalu panjang.',
        'regex_match' => 'Kata sandi harus berisi huruf dan angka.',
    ];

    public const PRODI = ['TI' => 'Teknik Informatika', 'SI' => 'Sistem Informasi', 'MI' => 'Manajemen Informatika'];

    /**
     * Data diri yang tercetak di sertifikat dan laporan. Setelah akun dibuat, perubahannya lewat PengajuanDataModel.
     */
    public const ATURAN_DATA = [
        'nama'  => 'required|max_length[100]',
        'nim'   => 'required|regex_match[/\A[A-Z0-9]{8,20}\z/]',
        'prodi' => 'required|in_list[TI,SI,MI]',
    ];

    public const PESAN_DATA = [
        'nama'  => ['required' => 'Isi nama lengkap.', 'max_length' => 'Nama maksimal 100 karakter.'],
        'nim'   => [
            'required'    => 'Isi NIM.',
            'regex_match' => 'NIM berisi 8 sampai 20 huruf atau angka, tanpa spasi.',
            'is_unique'   => 'NIM ini sudah terdaftar.',
        ],
        'prodi' => ['required' => 'Pilih program studi.', 'in_list' => 'Pilih program studi.'],
    ];

    public const ATURAN_EMAIL = 'required|valid_email|max_length[190]|is_unique[auth_identities.secret]';

    public const PESAN_EMAIL = [
        'required'    => 'Isi email.',
        'valid_email' => 'Isi email dengan format nama@contoh.com.',
        'max_length'  => 'Email maksimal 190 karakter.',
        'is_unique'   => 'Email ini sudah terdaftar.',
    ];

    protected function initialize(): void
    {
        parent::initialize();

        $this->allowedFields = [...$this->allowedFields, 'nama', 'nim', 'prodi', 'asal', 'telepon'];
    }

    /**
     * Membuat akun aktif dengan satu role. Semua baris tersimpan, atau tidak sama sekali.
     *
     * @param array{nama: string, email: string, password: string, nim?: string, prodi?: string, asal?: string} $data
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

    /**
     * Membuat akun staf dengan kata sandi sementara yang wajib diganti (AP-04).
     *
     * @return array{User, string} Akun dan kata sandi sementaranya.
     */
    public function buatStaf(string $nama, string $email, string $role): array
    {
        $sandi = self::sandiSementara();
        $user  = $this->buatAkun(['nama' => $nama, 'email' => $email, 'password' => $sandi], $role);
        $user->forcePasswordReset();

        return [$user, $sandi];
    }

    public function resetSandi(User $user): string
    {
        $sandi = self::sandiSementara();
        $this->gantiSandi($user, $sandi, true);

        return $sandi;
    }

    /**
     * Mengganti kata sandi dan mencabut semua token "ingat saya" akun itu.
     */
    public function gantiSandi(User $user, string $sandi, bool $sementara): void
    {
        $this->db->transException(true)->transStart();

        // Tanda wajib ganti dipasang lebih dulu, jadi kata sandi sementara tidak pernah berlaku tanpa tanda itu.
        $sementara ? $user->forcePasswordReset() : $user->undoForcePasswordReset();
        $user = $this->findById($user->id);
        $user->password = $sandi;
        $this->save($user);
        model(RememberModel::class)->purgeRememberTokens($user);

        $this->db->transComplete();
    }

    /**
     * Mengaktifkan atau menonaktifkan akun. Mengembalikan pesan galat, atau null jika berhasil.
     */
    public function ubahAktif(int $id, bool $aktif, int $pelaku): ?string
    {
        if ($id === $pelaku) {
            return 'Kamu tidak bisa menonaktifkan akunmu sendiri.';
        }

        $this->db->transException(true)->transStart();

        // Superadmin dikunci, supaya dua superadmin yang saling menonaktifkan tidak sama-sama berhasil.
        $superadmin = array_column($this->db->query(
            "SELECT a.id FROM akun a JOIN auth_groups_users g ON g.user_id = a.id
             WHERE g.`group` = 'superadmin' AND a.active = 1 AND a.deleted_at IS NULL FOR UPDATE",
        )->getResultArray(), 'id');

        if (! $aktif && array_map(intval(...), $superadmin) === [$id]) {
            $this->db->transComplete();

            return 'Harus ada minimal satu superadmin yang aktif.';
        }

        $this->db->table('akun')->where('id', $id)->update(['active' => (int) $aktif]);
        $this->db->transComplete();

        return null;
    }

    public function emailDariNim(string $nim): ?string
    {
        return $this->asArray()
            ->select('i.secret AS email')
            ->join('auth_identities i', "i.user_id = akun.id AND i.type = 'email_password'")
            ->where('akun.nim', strtoupper($nim))
            ->first()['email'] ?? null;
    }

    /**
     * Akun dengan role tertentu sebagai larik, beserta email dan role-nya.
     */
    public function berperan(array $role, string $cari = ''): static
    {
        $this->asArray()
            ->select('akun.id, akun.nama, akun.nim, akun.prodi, akun.asal, akun.active, g.group AS role, i.secret AS email')
            ->join('auth_groups_users g', 'g.user_id = akun.id')
            ->join('auth_identities i', "i.user_id = akun.id AND i.type = 'email_password'")
            ->whereIn('g.group', $role)
            ->orderBy('akun.nama')
            ->orderBy('akun.id');

        if ($cari !== '') {
            $cari = strtr($cari, ['!' => '!!', '%' => '!%', '_' => '!_']);
            $this->groupStart()->like('akun.nama', $cari)->orLike('akun.nim', $cari)->orLike('i.secret', $cari)->groupEnd();
        }

        return $this;
    }

    /**
     * 12 karakter tanpa huruf yang mudah tertukar, dan selalu memenuhi ATURAN_SANDI.
     */
    private static function sandiSementara(): string
    {
        $huruf = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKMNPQRSTUVWXYZ';
        $angka = '23456789';
        $sandi = '';

        for ($i = 0; $i < 12; $i++) {
            $pilihan = $i % 4 === 3 ? $angka : $huruf;
            $sandi  .= $pilihan[random_int(0, strlen($pilihan) - 1)];
        }

        return $sandi;
    }
}
