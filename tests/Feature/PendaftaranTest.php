<?php

namespace Tests\Feature;

use App\Models\PendaftaranModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\I18n\Time;
use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\Traits\BuatAkun;
use Tests\Support\Traits\BuatKegiatan;

/**
 * FR-P18 sampai FR-P21, FR-P29, dan NFR-P06.
 *
 * @internal
 */
final class PendaftaranTest extends CIUnitTestCase
{
    use BuatAkun;
    use BuatKegiatan;
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = $this->buatAkun('mahasiswa', 'saya@uji.test');
        $this->actingAs($this->user);
    }

    protected function tearDown(): void
    {
        Time::setTestNow();
        parent::tearDown();
    }

    /**
     * Menjalankan beberapa pendaftaran bersamaan di proses terpisah.
     *
     * @param list<int> $userId
     */
    private function serentak(array $userId, int $kegiatanId): array
    {
        $mulai  = microtime(true) + 1.5;
        $proses = [];

        foreach ($userId as $id) {
            $perintah = [PHP_BINARY, SUPPORTPATH . 'daftar_serentak.php', $this->db->getDatabase(), (string) $id, (string) $kegiatanId, (string) $mulai];
            $pipa     = [];
            $proses[] = [proc_open($perintah, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipa), $pipa];
        }

        return array_map(static function (array $satu): string {
            $keluaran = stream_get_contents($satu[1][1]) . stream_get_contents($satu[1][2]);
            proc_close($satu[0]);

            return $keluaran;
        }, $proses);
    }

    // AC-P18.3
    public function testSatuKursiTerakhirDiperebutkanDelapanOrang(): void
    {
        $id    = $this->buatKegiatan(['kuota' => 3]);
        $orang = [];

        for ($i = 0; $i < 10; $i++) {
            $orang[] = $this->buatAkun('mahasiswa', "orang{$i}@uji.test")->id;
        }
        $this->daftarkan(array_pop($orang), $id);
        $this->daftarkan(array_pop($orang), $id);

        $hasil = array_count_values($this->serentak($orang, $id));

        $this->assertSame(['berhasil' => 1, 'Kuota kegiatan ini sudah penuh.' => 7], [
            'berhasil'                        => $hasil['berhasil'] ?? 0,
            'Kuota kegiatan ini sudah penuh.' => $hasil['Kuota kegiatan ini sudah penuh.'] ?? 0,
        ], json_encode($hasil));
        $this->seeNumRecords(3, 'pendaftaran', ['kegiatan_id' => $id, 'status' => 'terdaftar']);
    }

    // AC-P18.2
    public function testKlikGandaBersamaanTetapSatuBaris(): void
    {
        $id = $this->buatKegiatan();

        $this->assertSame(['berhasil' => 5], array_count_values($this->serentak(array_fill(0, 5, $this->user->id), $id)));
        $this->seeNumRecords(1, 'pendaftaran', []);
    }

    // AC-P18.1, AC-P19.1, AP-18
    public function testDaftarBatalLaluDaftarLagi(): void
    {
        $id   = $this->buatKegiatan(['kuota' => 1]);
        $lain = $this->buatAkun('mahasiswa', 'lain@uji.test')->id;

        $this->kirim("kegiatan/{$id}/daftar")->assertSessionHas('success');
        $this->seeNumRecords(1, 'pendaftaran', ['user_id' => $this->user->id, 'kegiatan_id' => $id, 'status' => 'terdaftar']);
        $this->assertNotNull(model(PendaftaranModel::class)->daftar($lain, $id));

        $this->kirim("kegiatan/{$id}/batal")->assertSessionHas('success');
        $this->seeInDatabase('pendaftaran', ['user_id' => $this->user->id, 'status' => 'batal']);

        $this->kirim("kegiatan/{$id}/daftar")->assertSessionHas('success');
        $this->seeNumRecords(1, 'pendaftaran', []);
        $this->seeInDatabase('pendaftaran', ['status' => 'terdaftar', 'waktu_batal' => null]);

        // Setelah batal, kursinya bisa dipakai orang lain.
        $this->kirim("kegiatan/{$id}/batal");
        $this->assertNull(model(PendaftaranModel::class)->daftar($lain, $id));
        $this->kirim("kegiatan/{$id}/daftar")->assertSessionHas('error');
        $this->seeNumRecords(4, 'log_aktivitas', ['user_id' => $this->user->id]);
    }

    // AC-P18.4
    public function testKegiatanYangTidakDibukaDitolak(): void
    {
        $tolak = [
            $this->buatKegiatan(['kuota' => 0]),
            $this->buatKegiatan(['buka_daftar' => $this->jam(24)]),
            $this->buatKegiatan(['batas_daftar' => $this->jam(-1)]),
            $this->buatKegiatan(['batas_daftar' => $this->jam(-3), 'tanggal_mulai' => $this->jam(-2), 'tanggal_selesai' => $this->jam(-1)]),
        ];

        foreach ($tolak as $id) {
            $this->kirim("kegiatan/{$id}/daftar")->assertSessionHas('error');
            $this->assertStringNotContainsString('Daftar kegiatan ini', $this->get("kegiatan/{$id}")->response()->getBody());
        }

        $draft = $this->buatKegiatan(['status' => 'draft']);
        $this->assertNotNull(model(PendaftaranModel::class)->daftar($this->user->id, $draft));

        try {
            $this->kirim("kegiatan/{$draft}/daftar");
            $this->fail('Draft seharusnya tidak ditemukan.');
        } catch (PageNotFoundException) {
            $this->seeNumRecords(0, 'pendaftaran', []);
        }
    }

    public function testPengunjungLuarHanyaBisaDaftarKegiatanUmum(): void
    {
        $khusus = $this->buatKegiatan();
        $umum   = $this->buatKegiatan(['untuk_umum' => 1]);
        auth()->logout();
        $this->actingAs($this->buatAkun('pengunjung'));

        $this->assertStringNotContainsString('Daftar kegiatan ini', $this->get("kegiatan/{$khusus}")->response()->getBody());
        $this->kirim("kegiatan/{$khusus}/daftar")->assertSessionHas('error');
        $this->seeNumRecords(0, 'pendaftaran', []);

        $this->assertStringContainsString('Daftar kegiatan ini', $this->get("kegiatan/{$umum}")->response()->getBody());
        $this->kirim("kegiatan/{$umum}/daftar")->assertSessionHas('success');
        $this->seeNumRecords(1, 'pendaftaran', ['kegiatan_id' => $umum]);
        $this->get('kegiatan-saya')->assertSee('Kegiatan Uji');
    }

    // AC-P19.2
    public function testBatalPadaSaatMulaiDitolak(): void
    {
        $id    = $this->buatKegiatan();
        $mulai = Time::parse($this->db->table('kegiatan')->where('id', $id)->get()->getRow()->tanggal_mulai);
        $this->daftarkan($this->user->id, $id);
        $model = model(PendaftaranModel::class);

        Time::setTestNow($mulai);
        $this->assertNotNull($model->batal($this->user->id, $id));

        Time::setTestNow($mulai->subSeconds(1));
        $this->assertNull($model->batal($this->user->id, $id));
    }

    // AC-P19.3
    public function testTidakBisaMembatalkanPunyaOrangLain(): void
    {
        $id   = $this->buatKegiatan();
        $lain = $this->buatAkun('mahasiswa', 'lain@uji.test')->id;
        $this->daftarkan($lain, $id);

        $this->kirim("kegiatan/{$id}/batal", ['user_id' => $lain])->assertSessionHas('error');
        $this->seeInDatabase('pendaftaran', ['user_id' => $lain, 'status' => 'terdaftar']);
    }

    // AC-P17.2
    public function testTombolDaftarSesuaiPeran(): void
    {
        $id = $this->buatKegiatan();
        $this->get("kegiatan/{$id}")->assertSee('Daftar kegiatan ini');
        $this->kirim("kegiatan/{$id}/daftar");
        $this->get("kegiatan/{$id}")->assertSee('Batalkan pendaftaran');
        $this->get("kegiatan/{$id}")->assertDontSee('Daftar kegiatan ini');
        auth()->logout();

        $this->get("kegiatan/{$id}")->assertDontSee('Daftar kegiatan ini');
        $this->get("kegiatan/{$id}")->assertSee('Masuk untuk mendaftar');

        $this->actingAs($this->buatAkun('pemantau'));
        $this->get("kegiatan/{$id}")->assertDontSee('Daftar kegiatan ini');
        $this->get("kegiatan/{$id}")->assertSee('Lihat pendaftar');
    }

    // AC-P20.1, AC-P20.3, AC-P16.4
    public function testFavorit(): void
    {
        $id   = $this->buatKegiatan(['judul' => 'Kesukaanku']);
        $lain = $this->buatKegiatan(['judul' => 'Kesukaan Orang']);
        $this->db->table('favorit')->insert(['user_id' => $this->buatAkun('mahasiswa', 'lain@uji.test')->id, 'kegiatan_id' => $lain, 'created_at' => $this->jam(0)]);

        $this->kirim("kegiatan/{$id}/favorit");
        $this->seeNumRecords(1, 'favorit', ['user_id' => $this->user->id, 'kegiatan_id' => $id]);

        // Halaman Favorit lama pindah ke tab di Kegiatan saya; alamatnya tetap mengantar ke sana.
        $this->get('favorit')->assertRedirectTo(site_url('kegiatan-saya') . '?bagian=favorit');
        foreach (['kegiatan-saya' => ['bagian' => 'favorit'], 'kegiatan' => ['favorit' => '1']] as $url => $saring) {
            $hasil = $this->get($url, $saring);
            $hasil->assertSee('Kesukaanku');
            $hasil->assertDontSee('Kesukaan Orang');
        }
        $this->get('kegiatan', ['favorit' => ''])->assertSee('Kesukaan Orang');

        $this->kirim("kegiatan/{$id}/favorit");
        $this->seeNumRecords(0, 'favorit', ['user_id' => $this->user->id]);

        auth()->logout();
        $hasil = $this->get('kegiatan', ['favorit' => '1']);
        $hasil->assertSee('Kesukaanku');
        $hasil->assertDontSee('Hanya favorit');
    }

    // AC-P21.1, AC-P21.2
    public function testKegiatanSayaHanyaMilikSendiri(): void
    {
        $lewat = ['batas_daftar' => $this->jam(-9), 'tanggal_mulai' => $this->jam(-8), 'tanggal_selesai' => $this->jam(-7)];
        $hadir = $this->daftarkan($this->user->id, $this->buatKegiatan(['judul' => 'Sudah Hadir'] + $lewat));
        $this->db->table('pendaftaran')->where('id', $hadir)->update(['hadir' => 1]);
        $this->daftarkan($this->user->id, $this->buatKegiatan(['judul' => 'Nanti Ikut']));
        $this->daftarkan($this->user->id, $this->buatKegiatan(['judul' => 'Tidak Jadi']), 'batal');
        $this->daftarkan($this->buatAkun('mahasiswa', 'lain@uji.test')->id, $this->buatKegiatan(['judul' => 'Milik Orang']));

        $datang  = $this->get('kegiatan-saya')->response()->getBody();
        $lainnya = $this->get('kegiatan-saya', ['bagian' => 'riwayat'])->response()->getBody();
        $favorit = $this->get('kegiatan-saya', ['bagian' => 'favorit'])->response()->getBody();

        $this->assertStringContainsString('Nanti Ikut', $datang);
        $this->assertStringContainsString('>Terdaftar<', $datang);
        $this->assertStringNotContainsString('Sudah Hadir', $datang);
        $this->assertStringNotContainsString('Nanti Ikut', $lainnya);
        $this->assertStringContainsString('Sudah Hadir', $lainnya);
        $this->assertStringContainsString('>Hadir<', $lainnya);
        $this->assertStringContainsString('Tidak Jadi', $lainnya);
        $this->assertStringContainsString('>Batal<', $lainnya);
        $this->assertStringNotContainsString('Milik Orang', $datang . $lainnya . $favorit);
    }

    // FR-P29, AC-P29.2
    public function testDaftarPendaftar(): void
    {
        $id = $this->buatKegiatan();
        $this->db->table('akun')->where('id', $this->user->id)->update(['nim' => 'C2024000001', 'nama' => '<b>Uji</b>']);
        $this->daftarkan($this->user->id, $id);
        auth()->logout();
        $this->actingAs($this->buatAkun('pemantau'));

        $isi = $this->get("kegiatan/{$id}/pendaftar")->response()->getBody();

        foreach (['C2024000001', 'saya@uji.test', '1 dari 10 kursi terisi', '&lt;b&gt;Uji'] as $teks) {
            $this->assertStringContainsString($teks, $isi);
        }
        $this->assertStringNotContainsString('Hapus', $isi);
    }
}
