<?php

namespace Tests\Feature;

use App\Libraries\LoginThrottle;
use CodeIgniter\I18n\Time;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\Traits\BuatAkun;

/**
 * FR-P03 (kunci bertahap menggantikan AC-P03.1 dan AC-P03.2, AC-P03.3, AC-P03.4) dan FR-P04.
 *
 * @internal
 */
final class PengamanLoginTest extends CIUnitTestCase
{
    use BuatAkun;
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace;

    private const EMAIL = 'mahasiswa@uji.test';
    private const IP    = '10.0.0.9';

    private int $detik = 0;

    protected function setUp(): void
    {
        parent::setUp();
        $this->maju(0);
    }

    protected function tearDown(): void
    {
        Time::setTestNow();
        parent::tearDown();
    }

    private function maju(int $detik): void
    {
        $this->detik += $detik;
        Time::setTestNow(Time::createFromTimestamp(strtotime('2027-01-04 08:00:00') + $this->detik, 'Asia/Jakarta'));
    }

    private function gagal(int $kali, string $email = self::EMAIL): void
    {
        for ($i = 0; $i < $kali; $i++) {
            (new LoginThrottle())->catat(LoginThrottle::LOGIN, $email, false);
        }
    }

    private function ditolak(string $email = self::EMAIL): bool
    {
        return (new LoginThrottle())->loginDitolak($email, self::IP);
    }

    public function testLamaKunciBertahap(): void
    {
        $this->assertSame(
            [0, 0, 30, 120, 300, 900, 900],
            array_map(LoginThrottle::lamaKunci(...), [0, 4, 5, 6, 7, 8, 50]),
        );
    }

    public function testKunciTerbukaTepatWaktuDiSetiapTahap(): void
    {
        $this->gagal(4);
        $this->assertFalse($this->ditolak());

        foreach ([30, 120, 300, 900, 900] as $lama) {
            $this->gagal(1);
            $this->maju($lama - 1);
            $this->assertTrue($this->ditolak(), "Harus masih terkunci sebelum {$lama} detik.");
            $this->maju(1);
            $this->assertFalse($this->ditolak(), "Harus terbuka setelah {$lama} detik.");
        }
    }

    public function testAkunLainTidakIkutTerkunci(): void
    {
        $this->gagal(5);
        $this->assertTrue($this->ditolak());
        $this->assertFalse($this->ditolak('lain@uji.test'));
    }

    public function testResetSetelahBerhasilAtau24JamTanpaGagal(): void
    {
        $this->gagal(5);
        $this->maju(DAY);
        $this->gagal(4);
        $this->assertFalse($this->ditolak());

        (new LoginThrottle())->catat(LoginThrottle::LOGIN, self::EMAIL, true);
        $this->gagal(4);
        $this->assertFalse($this->ditolak());
        $this->gagal(1);
        $this->assertTrue($this->ditolak());
    }

    public function testHitunganTetapJalanJikaJedaKurangDari24Jam(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->maju(DAY - 60);
            $this->gagal(1);
        }

        $this->assertTrue($this->ditolak());
    }

    public function testDuaPuluhGagalDariSatuIpDitolakSelama15Menit(): void
    {
        for ($i = 0; $i < 20; $i++) {
            $this->gagal(1, "orang{$i}@uji.test");
        }

        $ip = service('request')->getIPAddress();
        $this->assertTrue((new LoginThrottle())->loginDitolak('baru@uji.test', $ip));
        $this->assertFalse((new LoginThrottle())->loginDitolak('baru@uji.test', self::IP));

        $this->maju(15 * MINUTE);
        $this->assertFalse((new LoginThrottle())->loginDitolak('baru@uji.test', $ip));
    }

    // Lewat halaman login: password benar tetap ditolak, pesannya sama, dan tidak menambah hukuman. AC-P03.3
    public function testPasswordBenarDitolakSelamaTerkunci(): void
    {
        $this->buatAkun();

        for ($i = 0; $i < 5; $i++) {
            $this->kirim('login', ['email' => self::EMAIL, 'password' => 'Salah12345']);
        }
        $pesan = session('error');

        for ($i = 0; $i < 3; $i++) {
            // Huruf besar tidak boleh membuka jalan lain ke akun yang sama.
            $this->kirim('login', ['email' => 'Mahasiswa@Uji.test', 'password' => 'Rahasia123'])->assertRedirectTo(site_url('login'));
            $this->assertSame($pesan, session('error'));
        }

        $this->seeNumRecords(5, 'auth_logins', ['id_type' => 'email_password', 'success' => 0]);
        $this->seeNumRecords(3, 'auth_logins', ['id_type' => 'ditolak']);

        $this->maju(30);
        $this->kirim('login', ['email' => self::EMAIL, 'password' => 'Rahasia123'])->assertRedirectTo(site_url('kegiatan'));
    }

    public function testNimDanEmailBerbagiHitunganGagal(): void
    {
        $this->kirim('daftar', ['nama' => 'Uji', 'prodi' => 'TI', 'nim' => 'C2024000001', 'email' => self::EMAIL, 'password' => 'Rahasia123', 'konfirmasi' => 'Rahasia123']);

        foreach ([self::EMAIL, 'C2024000001', self::EMAIL, 'c2024000001', 'C2024000001'] as $isian) {
            $this->kirim('login', ['email' => $isian, 'password' => 'Salah12345']);
        }

        foreach ([self::EMAIL, 'C2024000001'] as $isian) {
            $this->kirim('login', ['email' => $isian, 'password' => 'Rahasia123']);
            $this->assertFalse(auth()->loggedIn());
        }

        $this->maju(30);
        $this->kirim('login', ['email' => 'C2024000001', 'password' => 'Rahasia123'])->assertRedirectTo(site_url('kegiatan'));
    }

    // AC-P03.4
    public function testRegistrasiKesebelasDitolak(): void
    {
        $data = ['nama' => 'Uji', 'prodi' => 'TI', 'email' => 'baru@uji.test', 'password' => 'Rahasia123', 'konfirmasi' => 'Rahasia123'];

        for ($i = 0; $i < 10; $i++) {
            $this->kirim('daftar', ['nim' => 'pendek'] + $data);
        }

        $this->kirim('daftar', ['nim' => 'C2024000001'] + $data);
        $this->seeNumRecords(0, 'akun', []);

        $this->maju(15 * MINUTE);
        $this->kirim('daftar', ['nim' => 'C2024000001'] + $data);
        $this->seeNumRecords(1, 'akun', []);
    }

    // AC-P04.2
    public function testIngatSayaHanyaUntukMahasiswa(): void
    {
        foreach (['admin', 'superadmin', 'pemantau'] as $role) {
            $this->buatAkun($role);
            $this->kirim('login', ['email' => $role . '@uji.test', 'password' => 'Rahasia123', 'ingat' => '1']);
            $this->assertTrue(auth()->loggedIn());
            $this->seeNumRecords(0, 'auth_remember_tokens', []);
            auth()->logout();
        }

        $this->buatAkun();
        $this->kirim('login', ['email' => self::EMAIL, 'password' => 'Rahasia123']);
        $this->seeNumRecords(0, 'auth_remember_tokens', []);
        auth()->logout();

        $this->kirim('login', ['email' => self::EMAIL, 'password' => 'Rahasia123', 'ingat' => '1']);
        $this->seeNumRecords(1, 'auth_remember_tokens', []);

        // AC-P04.4
        $this->kirim('logout');
        $this->seeNumRecords(0, 'auth_remember_tokens', []);
    }
}
