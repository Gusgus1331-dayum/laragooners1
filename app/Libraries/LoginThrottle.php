<?php

namespace App\Libraries;

use CodeIgniter\I18n\Time;
use CodeIgniter\Shield\Authentication\Authenticators\Session;
use CodeIgniter\Shield\Models\LoginModel;

/**
 * Pembatas percobaan login dan registrasi (FR-P03), berdasarkan catatan di auth_logins.
 */
class LoginThrottle
{
    public const LOGIN   = Session::ID_TYPE_EMAIL_PASSWORD;
    public const DAFTAR  = 'daftar';
    public const DITOLAK = 'ditolak';

    private const GAGAL_PER_IP  = 20;
    private const DAFTAR_PER_IP = 10;

    private LoginModel $catatan;

    public function __construct()
    {
        $this->catatan = model(LoginModel::class);
    }

    /**
     * Lama kunci dalam detik setelah gagal sebanyak $gagal kali.
     */
    public static function lamaKunci(int $gagal): int
    {
        return match (true) {
            $gagal < 5   => 0,
            $gagal === 5 => 30,
            $gagal === 6 => 2 * MINUTE,
            $gagal === 7 => 5 * MINUTE,
            default      => 15 * MINUTE,
        };
    }

    public function loginDitolak(string $email, string $ip): bool
    {
        // Percobaan untuk email yang sama diproses bergantian, supaya kiriman serentak tidak lolos hitungan.
        // Kunci ini lepas sendiri saat koneksi database ditutup.
        // Namanya memuat nama database, karena GET_LOCK berlaku untuk seluruh server MySQL.
        $db    = $this->catatan->db;
        $antre = $db->query('SELECT GET_LOCK(?, 5) AS dapat', ['login:' . md5($db->getDatabase() . $email)])->getRow();

        if ((int) $antre->dapat !== 1) {
            return true;
        }

        return $this->emailTerkunci($email) || $this->jumlahDariIp(self::LOGIN, $ip, 0) >= self::GAGAL_PER_IP;
    }

    public function daftarDitolak(string $ip): bool
    {
        return $this->jumlahDariIp(self::DAFTAR, $ip) >= self::DAFTAR_PER_IP;
    }

    /**
     * Percobaan yang ditolak dicatat dengan jenis DITOLAK, sehingga tidak menambah hukuman.
     */
    public function catat(string $jenis, string $email, bool $berhasil, ?int $userId = null): void
    {
        $request = service('request');

        $this->catatan->recordLoginAttempt(
            $jenis,
            mb_substr($email, 0, 190),
            $berhasil,
            $request->getIPAddress(),
            mb_substr((string) $request->getUserAgent(), 0, 255),
            $userId,
        );

        if ($berhasil) {
            // 8 hari cukup: delapan kegagalan berjarak kurang dari 24 jam paling lama terentang 7 hari.
            $this->catatan->where('date <', Time::now()->subDays(8)->toDateTimeString())->delete();
        }
    }

    private function emailTerkunci(string $email): bool
    {
        $baris = $this->catatan->asArray()
            ->select('success, date')
            ->where(['id_type' => self::LOGIN, 'identifier' => $email])
            ->orderBy('id', 'DESC')
            ->findAll(8);

        $gagal      = 0;
        $sesudahnya = Time::now()->getTimestamp();
        $terakhir   = 0;

        // Mundur dari yang terbaru. Berhenti di login berhasil atau jeda 24 jam tanpa gagal.
        foreach ($baris as $percobaan) {
            $waktu = strtotime((string) $percobaan['date']);

            if ((int) $percobaan['success'] === 1 || $sesudahnya - $waktu >= DAY) {
                break;
            }

            $terakhir   = $terakhir ?: $waktu;
            $sesudahnya = $waktu;
            $gagal++;
        }

        return Time::now()->getTimestamp() < $terakhir + self::lamaKunci($gagal);
    }

    private function jumlahDariIp(string $jenis, string $ip, ?int $berhasil = null): int
    {
        $syarat = ['id_type' => $jenis, 'ip_address' => $ip, 'date >' => Time::now()->subMinutes(15)->toDateTimeString()];

        if ($berhasil !== null) {
            $syarat['success'] = $berhasil;
        }

        return $this->catatan->where($syarat)->countAllResults();
    }
}
