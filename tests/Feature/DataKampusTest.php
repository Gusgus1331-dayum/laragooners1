<?php

namespace Tests\Feature;

use App\Database\Seeds\MahasiswaSeeder;
use App\Libraries\LoginThrottle;
use App\Models\UserModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Database;
use RuntimeException;
use Tests\Support\Traits\BuatAkun;
use Tests\Support\Traits\UnggahGambar;

/**
 * Akun mahasiswa dari data kampus (FR-P01, P02, P10).
 *
 * @internal
 */
final class DataKampusTest extends CIUnitTestCase
{
    use BuatAkun;
    use DatabaseTestTrait;
    use FeatureTestTrait;
    use UnggahGambar;

    protected $namespace;

    private const AWAL = 'SandiAwal2026';

    protected function setUp(): void
    {
        parent::setUp();
        $_ENV['seed.mahasiswa.password'] = self::AWAL;
    }

    protected function tearDown(): void
    {
        unset($_ENV['seed.mahasiswa.password']);
        parent::tearDown();
    }

    private function masukkan(string $isi = ''): void
    {
        $seeder = (new MahasiswaSeeder(new Database(), $this->db))->setSilent(true);
        $seeder->berkas = $this->sementara . '/mahasiswa.csv';
        $isi === '' ?: file_put_contents($seeder->berkas, $isi);
        $seeder->run();
    }

    public function testTigaPuluhDataContohAmanDijalankanBerulang(): void
    {
        $this->masukkan();
        $this->seeNumRecords(30, 'akun', []);
        $this->seeNumRecords(30, 'auth_groups_users', ['group' => 'mahasiswa']);
        $this->seeNumRecords(30, 'auth_identities', ['force_reset' => 1]);

        $this->masukkan();
        $this->seeNumRecords(30, 'akun', []);
    }

    public function testBerkasKampusDibacaDanBarisSalahDilewati(): void
    {
        $this->masukkan("nim;nama;prodi\r\nc2024000001;Budi, S;ti\r\n\r\n12;Pendek;TI\r\nC2024000002;;SI\r\nC2024000003;Salah Prodi;XX\r\nC2024000004\r\n");
        $this->seeNumRecords(1, 'akun', []);
        $this->seeInDatabase('akun', ['nim' => 'C2024000001', 'nama' => 'Budi, S', 'prodi' => 'TI']);

        // Data kampus yang diperbaiki mengubah nama dan prodi saja.
        $this->db->table('akun')->update(['telepon' => '081234567890']);
        $this->masukkan("nim,nama,prodi\nC2024000001,Budi Santoso,SI\n");
        $this->seeInDatabase('akun', ['nim' => 'C2024000001', 'nama' => 'Budi Santoso', 'prodi' => 'SI', 'telepon' => '081234567890']);
        $this->seeInDatabase('auth_identities', ['secret' => 'c2024000001']);
    }

    public function testTanpaKataSandiAwalSeederBerhenti(): void
    {
        $_ENV['seed.mahasiswa.password'] = 'pendek';
        $this->expectException(RuntimeException::class);
        $this->masukkan();
    }

    public function testMasukDenganNimLaluMenambahkanEmail(): void
    {
        $this->masukkan("nim,nama,prodi\nC2024000001,Budi,TI\n");

        // Pertama masuk: wajib mengganti kata sandi awal.
        $this->kirim('login', ['email' => 'C2024000001', 'password' => self::AWAL]);
        $this->assertTrue(auth()->loggedIn());
        $this->get('kegiatan-saya')->assertRedirectTo(site_url('profil/keamanan'));
        $this->kirim('profil/password', ['lama' => self::AWAL, 'password' => 'SandiBaru77', 'konfirmasi' => 'SandiBaru77'])->assertSessionHas('success');

        // Masuk lagi, karena tes menyimpan data akun lama di memori.
        auth()->logout();
        $this->kirim('login', ['email' => 'C2024000001', 'password' => 'SandiBaru77'])->assertRedirectTo(site_url('kegiatan'));

        // NIM pengganti email tidak ditampilkan sebagai email.
        $isi = $this->get('profil/kontak')->response()->getBody();
        $this->assertStringContainsString('Belum ditambahkan', $isi);
        $this->assertStringNotContainsString('c2024000001', $isi);

        $this->kirim('profil/email', ['email' => 'budi@uji.test', 'sandi' => 'SandiBaru77'])->assertSessionHas('success');

        foreach (['C2024000001', 'budi@uji.test'] as $isian) {
            auth()->logout();
            $this->kirim('login', ['email' => $isian, 'password' => 'SandiBaru77']);
            $this->assertTrue(auth()->loggedIn(), $isian);
        }
    }

    public function testKunciBertahapBerlakuTanpaEmail(): void
    {
        $this->masukkan("nim,nama,prodi\nC2024000001,Budi,TI\n");

        for ($i = 0; $i < 5; $i++) {
            $this->kirim('login', ['email' => 'C2024000001', 'password' => "Salah{$i}abc"])->assertSessionHas('error');
        }
        $this->assertTrue((new LoginThrottle())->loginDitolak('c2024000001', service('request')->getIPAddress()));
        $this->kirim('login', ['email' => 'C2024000001', 'password' => self::AWAL])->assertSessionHas('error');
        $this->assertFalse(auth()->loggedIn());
    }

    public function testAdminMelihatMahasiswaTanpaEmail(): void
    {
        $this->masukkan("nim,nama,prodi\nC2024000001,Budi,TI\n");
        $id = model(UserModel::class)->findByCredentials(['email' => 'c2024000001'])->id;
        $this->actingAs($this->buatAkun('admin'));

        foreach (['mahasiswa', "mahasiswa/{$id}"] as $url) {
            $isi = $this->get($url)->response()->getBody();
            $this->assertStringContainsString('C2024000001', $isi);
            $this->assertStringNotContainsString('c2024000001', $isi);
        }
        $this->kirim("mahasiswa/{$id}/reset-password")->assertSessionHas('sandi');
    }
}
