<?php

namespace Tests\Feature;

use App\Models\LogAktivitasModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\Traits\BuatAkun;
use Tests\Support\Traits\BuatKegiatan;

/**
 * FR-P31 dan FR-P32.
 *
 * @internal
 */
final class LogAktivitasTest extends CIUnitTestCase
{
    use BuatAkun;
    use BuatKegiatan;
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace;

    private function isiLog(): int
    {
        $admin = $this->buatAkun('admin', 'budi@uji.test');
        $this->db->table('log_aktivitas')->insertBatch([
            ['user_id' => $admin->id, 'aksi' => 'ekspor CSV', 'target' => '<b>x</b>', 'ip' => '10.0.0.1', 'waktu' => '2026-12-01 23:59:59'],
            ['user_id' => $admin->id, 'aksi' => 'masuk', 'target' => '', 'ip' => '10.0.0.1', 'waktu' => '2026-12-02 00:00:00'],
            ['user_id' => null, 'aksi' => 'masuk', 'target' => '', 'ip' => '10.0.0.2', 'waktu' => '2026-12-02 08:00:00'],
        ]);

        return $admin->id;
    }

    public function testSaringan(): void
    {
        $this->isiLog();
        $jumlah = static fn (string ...$saring): int => count(model(LogAktivitasModel::class)->saring(...$saring)->findAll());

        $this->assertSame(3, $jumlah('', '', ''));
        $this->assertSame(2, $jumlah('budi@', '', ''));
        $this->assertSame(0, $jumlah('%', '', ''));
        $this->assertSame(2, $jumlah('', 'masuk', ''));
        $this->assertSame(1, $jumlah('', '', '2026-12-01'));
        $this->assertSame(1, $jumlah('budi', 'masuk', '2026-12-02'));
    }

    // AC-P32.1
    public function testHalamanHanyaUntukSuperadmin(): void
    {
        $this->isiLog();
        $this->actingAs($this->buatAkun('superadmin'));

        $isi = $this->get('log', ['aksi' => 'ekspor CSV', 'tanggal' => 'bukan-tanggal'])->response()->getBody();
        $this->assertStringContainsString('&lt;b&gt;x', $isi);
        $this->assertStringNotContainsString('10.0.0.2', $isi);
        $this->get('log', ['pengguna' => ['x']])->assertOK();
    }

    // AC-P32.2
    public function testKataSandiTidakMasukLog(): void
    {
        $siswa = $this->buatAkun('mahasiswa');
        $this->actingAs($this->buatAkun('admin'));
        $this->kirim("mahasiswa/{$siswa->id}/reset-password")->assertSessionHas('sandi');
        $sandi = session('sandi')['sandi'];

        $this->assertSame(['id', 'user_id', 'aksi', 'target', 'ip', 'waktu'], $this->db->getFieldNames('log_aktivitas'));
        $this->assertStringNotContainsString($sandi, json_encode($this->db->table('log_aktivitas')->get()->getResultArray()));
    }

    // AC-P31.1: rute POST baru otomatis ikut diperiksa.
    public function testPemantauTidakPunyaRuteUbah(): void
    {
        $rute    = service('routes')->loadRoutes();
        $sendiri = ['logout', 'profil', 'profil/password', 'profil/foto', 'profil/foto/hapus', '/'];
        $dicek   = 0;

        foreach (['POST', 'PUT', 'PATCH', 'DELETE'] as $metode) {
            foreach (array_keys($rute->getRoutes($metode)) as $jalur) {
                $filter = implode(' ', $rute->getFiltersForRoute($jalur, $metode));

                if (in_array($jalur, $sendiri, true) || $filter === 'role:tamu') {
                    continue;
                }
                $this->assertMatchesRegularExpression('/^role:(mahasiswa|pengunjung|admin|superadmin|,)+$/', $filter, "{$metode} {$jalur}");
                $dicek++;
            }
        }
        $this->assertGreaterThan(20, $dicek);
    }

    // AC-P31.2
    public function testPemantauTidakMelihatTombolUbah(): void
    {
        $id    = $this->buatKegiatanSelesai();
        $siswa = $this->buatAkun('mahasiswa');
        $this->daftarkan($siswa->id, $id);
        $this->db->table('narasumber')->insert(['kegiatan_id' => $id, 'nama' => 'Ani']);
        $this->db->table('dokumentasi')->insert(['kegiatan_id' => $id, 'berkas' => 'x', 'thumbnail' => 'y', 'created_at' => $this->jam(0)]);
        $this->actingAs($this->buatAkun('pemantau'));

        foreach (['dashboard', 'kegiatan', "kegiatan/{$id}", "kegiatan/{$id}/pendaftar", "kegiatan/{$id}/dokumentasi", 'rekap', 'kegiatan/statistik'] as $url) {
            $isi = $this->get($url)->response()->getBody();
            preg_match_all('/<form[^>]*method="post"[^>]*>/i', $isi, $form);
            $this->assertCount(1, array_unique($form[0]), $url);
            $this->assertStringContainsString('logout', $form[0][0], $url);
            $this->assertDoesNotMatchRegularExpression('~href="[^"]*/(ubah|tambah|poster|narasumber|mahasiswa|kategori|akun-staf|log)(/\d+)?"|data-dialog=~', $isi, $url);
        }
    }
}
