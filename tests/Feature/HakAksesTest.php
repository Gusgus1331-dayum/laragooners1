<?php

namespace Tests\Feature;

use App\Models\UserModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\Traits\BuatAkun;
use Tests\Support\Traits\BuatKegiatan;

/**
 * FR-P07: AC-P07.1 sampai AC-P07.4.
 *
 * @internal
 */
final class HakAksesTest extends CIUnitTestCase
{
    use BuatAkun;
    use BuatKegiatan;
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace;

    private int $id;

    protected function setUp(): void
    {
        parent::setUp();

        $this->id = $this->buatKegiatan();
    }

    /**
     * Rute yang hanya boleh untuk admin dan superadmin.
     *
     * @return list<array{string, string}>
     */
    private function ruteKelola(): array
    {
        return [
            ['get', 'kegiatan/tambah'],
            ['get', "kegiatan/{$this->id}/edit"],
            ['get', "kegiatan/{$this->id}/poster"],
            ['get', 'kategori'],
            ['get', 'mahasiswa'],
            ['get', 'foto-kampus'],
            ['post', 'foto-kampus'],
            ['post', 'foto-kampus/hapus'],
            ['get', 'mahasiswa/1'],
            ['post', 'mahasiswa/1/reset-password'],
            ['post', 'mahasiswa/1/status'],
            ['post', 'pengajuan-data/1/setujui'],
            ['post', 'pengajuan-data/1/tolak'],
            ['post', 'pendaftaran/1/hadir'],
            ['post', "kegiatan/{$this->id}/hadir-semua"],
            ['post', "kegiatan/{$this->id}/catatan"],
            ['get', "kegiatan/{$this->id}/narasumber"],
            ['post', "kegiatan/{$this->id}/narasumber"],
            ['post', 'narasumber/1/hapus'],
            ['post', "kegiatan/{$this->id}/dokumentasi"],
            ['post', 'dokumentasi/1/hapus'],
            ['post', 'kategori'],
            ['post', "kategori/{$this->idKategori()}/update"],
            ['post', "kategori/{$this->idKategori()}/hapus"],
            ['post', 'kegiatan/simpan'],
            ['post', "kegiatan/{$this->id}/update"],
            ['post', "kegiatan/{$this->id}/poster"],
            ['post', "kegiatan/{$this->id}/poster/hapus"],
            ['post', "kegiatan/{$this->id}/hapus"],
        ];
    }

    private function buka(string $metode, string $url)
    {
        return $metode === 'get' ? $this->get($url) : $this->kirim($url);
    }

    // AC-P07.2, AC-P07.4
    public function testMahasiswaDanPemantauDitolakDiRuteKelola(): void
    {
        foreach (['mahasiswa', 'pengunjung', 'pemantau'] as $role) {
            $this->actingAs($this->buatAkun($role));

            foreach ($this->ruteKelola() as [$metode, $url]) {
                $this->buka($metode, $url)->assertStatus(403);
            }

            auth()->logout();
        }

        $this->seeInDatabase('kegiatan', ['id' => $this->id]);
    }

    // AC-P18.5, AC-P20.2, AC-P29.1
    public function testRuteMahasiswaDanRutePendaftar(): void
    {
        $siswa = [['get', 'favorit'], ['get', 'kegiatan-saya'], ['get', 'sertifikat/1'], ['post', "kegiatan/{$this->id}/daftar"], ['post', "kegiatan/{$this->id}/batal"], ['post', "kegiatan/{$this->id}/favorit"], ['post', 'profil/email'], ['post', 'profil/pengajuan'], ['post', 'profil/pengajuan/batal']];
        $staf  = [['get', "kegiatan/{$this->id}/pendaftar"], ['get', 'rekap'], ['get', 'rekap/kegiatan.csv'], ['get', "kegiatan/{$this->id}/laporan"]];

        foreach ([...$siswa, ...$staf] as [$metode, $url]) {
            $this->buka($metode, $url)->assertRedirectTo(site_url('login'));
        }

        foreach (['admin', 'superadmin', 'pemantau', 'mahasiswa'] as $role) {
            $this->actingAs($this->buatAkun($role));

            foreach ($role === 'mahasiswa' ? $staf : $siswa as [$metode, $url]) {
                $this->buka($metode, $url)->assertStatus(403);
            }

            if ($role !== 'mahasiswa') {
                foreach ($staf as [, $url]) {
                    $this->get($url)->assertOK();
                }
            }
            auth()->logout();
        }

        $this->seeNumRecords(0, 'pendaftaran', []);
        $this->seeNumRecords(0, 'favorit', []);
    }

    // AC-P08.1
    public function testAkunStafHanyaUntukSuperadmin(): void
    {
        $rute = [['get', 'log'], ['get', 'akun-staf'], ['post', 'akun-staf'], ['post', 'akun-staf/1/reset-password'], ['post', 'akun-staf/1/status']];

        foreach (['', 'mahasiswa', 'pemantau', 'admin'] as $role) {
            if ($role !== '') {
                $this->actingAs($this->buatAkun($role));
            }

            foreach ($rute as [$metode, $url]) {
                $hasil = $this->buka($metode, $url);
                $role === '' ? $hasil->assertRedirectTo(site_url('login')) : $hasil->assertStatus(403);
            }
            auth()->logout();
        }

        $this->actingAs($this->buatAkun('superadmin'));
        $this->get('akun-staf')->assertOK();
        $this->get('log')->assertOK();
    }

    // AC-P07.3
    public function testTamuDiarahkanKeLogin(): void
    {
        foreach ($this->ruteKelola() as [$metode, $url]) {
            $this->buka($metode, $url)->assertRedirectTo(site_url('login'));
        }

        $this->seeInDatabase('kegiatan', ['id' => $this->id]);
    }

    public function testAdminDanSuperadminBolehMengelola(): void
    {
        foreach (['admin', 'superadmin'] as $role) {
            $this->actingAs($this->buatAkun($role));
            $this->get('kegiatan/tambah')->assertOK();
            $this->kirim('kegiatan/simpan', $this->isiForm(['judul' => 'Buatan ' . $role]));
            $this->seeInDatabase('kegiatan', ['judul' => 'Buatan ' . $role]);
            auth()->logout();
        }

        $this->seeNumRecords(2, 'log_aktivitas', ['aksi' => 'tambah kegiatan']);
    }

    // AC-P07.1
    public function testSetiapRuteMendaftarkanRole(): void
    {
        $rute = service('routes')->loadRoutes();

        foreach (['GET', 'POST'] as $metode) {
            foreach (array_keys($rute->getRoutes($metode)) as $pola) {
                if ($pola === '/') {
                    continue; // Hanya pengalihan ke /kegiatan.
                }

                $filter = implode(' ', (array) $rute->getFiltersForRoute($pola, $metode));
                $this->assertMatchesRegularExpression('/role:\w/', $filter, "{$metode} {$pola} belum mendaftarkan role.");
            }
        }
    }

    public function testRuteTanpaRoleDitolakUntukSiapaPun(): void
    {
        $this->actingAs($this->buatAkun('superadmin'));
        $this->withRoutes([['GET', 'rute-baru', 'Kegiatan::index']])->get('rute-baru')->assertStatus(403);
    }

    public function testPemantauMelihatTabelTanpaTombolUbah(): void
    {
        $isi = $this->actingAs($this->buatAkun('pemantau'))->get('kegiatan')->response()->getBody();

        $this->assertStringContainsString('class="sidebar', $isi);
        $this->assertStringContainsString('Kegiatan Uji', $isi);
        $this->assertStringNotContainsString('Hapus', $isi);
        $this->assertStringNotContainsString('Kegiatan baru', $isi);
        $this->assertStringNotContainsString('/edit', $isi);
    }

    public function testAkunDinonaktifkanLangsungKeluar(): void
    {
        $user = $this->buatAkun('admin');
        $this->actingAs($user);
        $user->active = false;
        model(UserModel::class)->save($user);

        $this->get('kegiatan/tambah')->assertRedirectTo(site_url('login'));
        $this->assertFalse(auth()->loggedIn());
    }
}
