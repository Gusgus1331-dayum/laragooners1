<?php

namespace Tests\Feature;

use App\Database\Seeds\DemoUsersSeeder;
use App\Models\UserModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Database;
use Tests\Support\Traits\BuatAkun;

/**
 * FR-P35: AC-P35.1, AC-P35.2, AC-P35.3.
 *
 * @internal
 */
final class FondasiTest extends CIUnitTestCase
{
    use BuatAkun;
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace;

    protected function tearDown(): void
    {
        $this->setPassword('', '');
        parent::tearDown();
    }

    private function setPassword(string $superadmin, string $demo): void
    {
        foreach (['superadmin' => $superadmin, 'demo' => $demo] as $kunci => $nilai) {
            unset($_SERVER["seed.{$kunci}.password"]);
            $_ENV["seed.{$kunci}.password"] = $nilai;
            putenv("seed.{$kunci}.password={$nilai}");
        }
    }

    public function testBerandaMengarahKeKegiatan(): void
    {
        $this->get('/')->assertRedirectTo(base_url('kegiatan'));
        $this->get('kegiatan')->assertOK();
    }

    public function testZonaWaktuWib(): void
    {
        $this->assertSame('Asia/Jakarta', app_timezone());
        $this->assertSame('Asia/Jakarta', date_default_timezone_get());
    }

    public function testDatabaseTesDitolakJikaSamaDenganDatabaseKerja(): void
    {
        $_ENV['database.tests.database'] = 'db_portal_kampus';
        $_ENV['database.default.database'] = 'db_portal_kampus';

        try {
            $this->expectException(\RuntimeException::class);
            new Database();
        } finally {
            unset($_ENV['database.tests.database'], $_ENV['database.default.database']);
        }
    }

    public function testSeederMenolakPasswordKosong(): void
    {
        $this->setPassword('', 'Demo12345');
        $this->expectException(\RuntimeException::class);
        $this->seed(DemoUsersSeeder::class);
    }

    public function testSeederMembuatSatuAkunPerRoleLaluMenggantiPassword(): void
    {
        $this->setPassword('SuperLama1', 'DemoLama1');
        $this->seed(DemoUsersSeeder::class);
        $this->setPassword('SuperBaru2', 'DemoBaru2');
        $this->seed(DemoUsersSeeder::class);

        $this->seeNumRecords(5, 'akun', []);

        foreach (['superadmin' => 'SuperBaru2', 'admin' => 'DemoBaru2', 'pemantau' => 'DemoBaru2', 'viewer' => 'DemoBaru2', 'pengunjung' => 'DemoBaru2'] as $nama => $password) {
            $user = model(UserModel::class)->findByCredentials(['email' => $nama . '@kelas.test']);
            $this->assertTrue(password_verify($password, $user->password_hash));
            $this->assertSame([$nama === 'viewer' ? 'mahasiswa' : $nama], $user->getGroups());
        }
    }
}
