<?php

namespace Tests\Feature;

use App\Database\Migrations\PindahkanAkunKeShield;
use App\Models\UserModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Database;
use Tests\Support\Traits\BuatAkun;

/**
 * FR-P01, FR-P02, FR-P05, FR-P06, dan AC-P35.4 bagian role.
 *
 * @internal
 */
final class AkunTest extends CIUnitTestCase
{
    use BuatAkun;
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace;

    private const DAFTAR = [
        'nama'       => 'Peserta Uji',
        'nim'        => 'c2024000001',
        'prodi'      => 'TI',
        'email'      => 'Peserta@Uji.test',
        'password'   => 'Rahasia123',
        'konfirmasi' => 'Rahasia123',
    ];

    // AC-P01.1, AC-P01.3, AC-P06.2
    public function testRegistrasiMembuatMahasiswaWalauRoleDikirim(): void
    {
        $this->kirim('daftar', self::DAFTAR + ['role' => 'superadmin', 'group' => 'superadmin', 'active' => 1])
            ->assertRedirectTo(site_url('login'));

        $user = model(UserModel::class)->findByCredentials(['email' => 'peserta@uji.test']);

        $this->assertSame(['mahasiswa'], $user->getGroups());
        $this->assertSame('C2024000001', $user->nim);
        $this->assertStringStartsWith('$2y$', $user->password_hash);
        $this->assertTrue(password_verify('Rahasia123', $user->password_hash));
        $this->seeInDatabase('log_aktivitas', ['aksi' => 'daftar akun', 'user_id' => $user->id]);
    }

    public function testPengunjungLuarDaftarTanpaNim(): void
    {
        $this->kirim('daftar', ['jenis' => 'pengunjung', 'asal' => 'SMA Uji', 'nim' => 'C2024000009'] + self::DAFTAR)->assertRedirectTo(site_url('login'));
        $user = model(UserModel::class)->findByCredentials(['email' => 'peserta@uji.test']);

        $this->assertSame(['pengunjung'], $user->getGroups());
        $this->assertSame(['SMA Uji', null, null], [$user->asal, $user->nim, $user->prodi]);

        $this->kirim('login', ['email' => 'peserta@uji.test', 'password' => 'Rahasia123', 'ingat' => '1'])->assertRedirectTo(site_url('kegiatan'));
        $this->assertTrue(auth()->loggedIn());
        $this->seeNumRecords(0, 'auth_remember_tokens', []);
    }

    // AC-P01.2
    public function testEmailAtauNimGandaDitolak(): void
    {
        $this->kirim('daftar', self::DAFTAR);
        $this->kirim('daftar', ['nim' => 'C2024000002'] + self::DAFTAR)->assertSessionHas('errors');
        $this->kirim('daftar', ['email' => 'lain@uji.test'] + self::DAFTAR)->assertSessionHas('errors');

        $this->seeNumRecords(1, 'akun', []);
    }

    public function testAkunGandaDiDatabaseTidakMeninggalkanBarisSetengahJadi(): void
    {
        $this->buatAkun('mahasiswa', 'sama@uji.test');

        try {
            $this->buatAkun('mahasiswa', 'sama@uji.test');
            $this->fail('Email ganda seharusnya ditolak database.');
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException) {
            $this->seeNumRecords(1, 'akun', []);
            $this->seeNumRecords(1, 'auth_groups_users', []);
        }
    }

    // AC-P06.1
    public function testIsianTidakSahDitolak(): void
    {
        $salah = [
            ['password' => 'abc1234', 'konfirmasi' => 'abc1234'],
            ['password' => 'hanyahuruf', 'konfirmasi' => 'hanyahuruf'],
            ['password' => '1234567890', 'konfirmasi' => '1234567890'],
            ['konfirmasi' => 'Berbeda123'],
            ['nim' => '12345'],
            ['prodi' => ''],
            ['prodi' => 'XX'],
            ['jenis' => 'pengunjung', 'asal' => ' '],
            ['nim' => 'C2024 00001'],
            ['email' => 'bukan-email'],
            ['nama' => ' '],
        ];

        foreach ($salah as $isian) {
            $this->kirim('daftar', $isian + self::DAFTAR)->assertSessionHas('errors');
        }

        $this->seeNumRecords(0, 'akun', []);
    }

    // AC-P02.1
    public function testLoginBenar(): void
    {
        $user = $this->buatAkun();
        $this->kirim('login', ['email' => 'mahasiswa@uji.test', 'password' => 'Rahasia123'])
            ->assertRedirectTo(site_url('kegiatan'));

        $this->assertSame($user->id, auth()->id());
        $this->seeInDatabase('auth_logins', ['identifier' => 'mahasiswa@uji.test', 'success' => 1]);
        $this->seeInDatabase('log_aktivitas', ['aksi' => 'masuk', 'user_id' => $user->id]);
    }

    public function testMahasiswaMasukDenganNim(): void
    {
        $this->kirim('daftar', self::DAFTAR);
        $id = model(UserModel::class)->findByCredentials(['email' => 'peserta@uji.test'])->id;

        foreach (['C2024000001', ' c2024000001 ', 'peserta@uji.test'] as $isian) {
            $this->kirim('login', ['email' => $isian, 'password' => 'Rahasia123'])->assertRedirectTo(site_url('kegiatan'));
            $this->assertSame($id, auth()->id());
            auth()->logout();
        }

        foreach (['C2024000001' => 'Salah12345', 'C2024000002' => 'Rahasia123'] as $nim => $sandi) {
            $this->kirim('login', ['email' => $nim, 'password' => $sandi])->assertSessionHas('error');
            $this->assertFalse(auth()->loggedIn());
        }
    }

    // AC-P02.2, AC-P02.3
    public function testPesanGagalSelaluSama(): void
    {
        $this->buatAkun();
        $nonaktif         = $this->buatAkun('mahasiswa', 'nonaktif@uji.test');
        $nonaktif->active = false;
        model(UserModel::class)->save($nonaktif);

        $pesan = [];

        foreach (['mahasiswa@uji.test' => 'Salah12345', 'tidakada@uji.test' => 'Rahasia123', 'nonaktif@uji.test' => 'Rahasia123', 'C2099000001' => 'Rahasia123', 'x' => ''] as $email => $sandi) {
            $this->kirim('login', ['email' => $email, 'password' => $sandi])->assertRedirectTo(site_url('login'));
            $pesan[] = session('error');
            $this->assertFalse(auth()->loggedIn());
        }

        $this->assertNotEmpty($pesan[0]);
        $this->assertCount(1, array_unique($pesan));
    }

    // AC-P05.1, AC-P05.2
    public function testLogoutHanyaLewatPostDenganCsrf(): void
    {
        $user = $this->buatAkun();

        try {
            $this->actingAs($user)->get('logout');
            $this->fail('GET /logout seharusnya ditolak.');
        } catch (\CodeIgniter\Exceptions\PageNotFoundException) {
            $this->assertTrue(auth()->loggedIn());
        }

        $this->tolakTanpaCsrf('logout');
        $this->assertTrue(auth()->loggedIn());

        $this->kirim('logout')->assertRedirectTo(site_url('login'));
        $this->assertFalse(auth()->loggedIn());
    }

    private function tolakTanpaCsrf(string $url): void
    {
        $this->post($url, [])->assertSessionHas('error', lang('Security.disallowedAction'));
    }

    // AC-P35.4 (role), tanpa kehilangan baris
    public function testAkunLamaDipindahkanLengkap(): void
    {
        $hash = password_hash('SandiLama1', PASSWORD_DEFAULT);
        $this->db->table('users')->insertBatch([
            ['id' => 3, 'nama' => 'Lama Admin', 'email' => 'a@lama.test', 'password' => $hash, 'role' => 'admin'],
            ['id' => 7, 'nama' => 'Lama Viewer', 'email' => 'v@lama.test', 'password' => $hash, 'role' => 'viewer'],
            ['id' => 9, 'nama' => 'Lama Aneh', 'email' => 'x@lama.test', 'password' => $hash, 'role' => 'entah'],
        ]);

        (new PindahkanAkunKeShield(Database::forge('tests')))->up();

        $this->seeNumRecords(3, 'users', []);
        $this->seeNumRecords(3, 'akun', []);

        foreach (['a@lama.test' => [3, 'admin'], 'v@lama.test' => [7, 'mahasiswa'], 'x@lama.test' => [9, 'mahasiswa']] as $email => [$id, $role]) {
            $user = model(UserModel::class)->findByCredentials(['email' => $email]);
            $this->assertSame($id, $user->id);
            $this->assertSame([$role], $user->getGroups());
        }

        $this->kirim('login', ['email' => 'v@lama.test', 'password' => 'SandiLama1'])->assertRedirectTo(site_url('kegiatan'));
        $this->assertSame(7, auth()->id());
    }
}
