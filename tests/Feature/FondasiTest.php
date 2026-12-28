<?php

namespace Tests\Feature;

use App\Database\Seeds\DemoUsersSeeder;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Database;

/**
 * FR-P35: AC-P35.1, AC-P35.2, AC-P35.3.
 *
 * @internal
 */
final class FondasiTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';

    protected function tearDown(): void
    {
        $this->setPasswordDemo(null);
        parent::tearDown();
    }

    private function setPasswordDemo(?string $password): void
    {
        unset($_SERVER['seed.demo.password']);
        $_ENV['seed.demo.password'] = $password ?? '';
        putenv('seed.demo.password=' . ($password ?? ''));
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
        $this->setPasswordDemo(null);
        $this->expectException(\RuntimeException::class);
        $this->seed(DemoUsersSeeder::class);
    }

    public function testSeederMembuatLaluMenggantiPassword(): void
    {
        $this->setPasswordDemo('PertamaKali1');
        $this->seed(DemoUsersSeeder::class);
        $this->setPasswordDemo('GantiBaru2');
        $this->seed(DemoUsersSeeder::class);

        $akun = $this->db->table('users')->get()->getResultArray();

        $this->assertCount(2, $akun);

        foreach ($akun as $baris) {
            $this->assertTrue(password_verify('GantiBaru2', $baris['password']));
        }
    }
}
