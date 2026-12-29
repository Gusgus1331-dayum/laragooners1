<?php

namespace Tests\Feature;

use App\Libraries\PembuatPdf;
use App\Models\PendaftaranModel;
use App\Models\SertifikatModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\Traits\BuatAkun;
use Tests\Support\Traits\BuatKegiatan;

/**
 * FR-P26 dan FR-P27.
 *
 * @internal
 */
final class SertifikatTest extends CIUnitTestCase
{
    use BuatAkun;
    use BuatKegiatan;
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace;

    private User $siswa;

    protected function setUp(): void
    {
        parent::setUp();
        $this->siswa = $this->buatAkun('mahasiswa', 'saya@uji.test');
    }

    private function hadir(int $id, bool $hadir = true): void
    {
        $this->assertNull(model(PendaftaranModel::class)->tandaiHadir($id, $hadir));
    }

    private function pastikanTidakAda(int $id): void
    {
        try {
            $this->get("sertifikat/{$id}");
            $this->fail('Sertifikat seharusnya tidak ditemukan.');
        } catch (PageNotFoundException) {
            $this->addToAssertionCount(1);
        }
    }

    public function testTandaiSemuaHadirHanyaYangBelumDitandai(): void
    {
        $this->actingAs($this->buatAkun('admin'));
        $nanti = $this->buatKegiatan();
        $this->daftarkan($this->siswa->id, $nanti);
        $this->kirim("kegiatan/{$nanti}/hadir-semua")->assertSessionHas('error');

        $id    = $this->buatKegiatanSelesai();
        $belum = $this->daftarkan($this->siswa->id, $id);
        $tidak = $this->daftarkan($this->buatAkun('mahasiswa', 'b@uji.test')->id, $id);
        $batal = $this->daftarkan($this->buatAkun('mahasiswa', 'c@uji.test')->id, $id, 'batal');
        $lain  = $this->daftarkan($this->siswa->id, $this->buatKegiatanSelesai());
        $this->hadir($tidak, false);

        $this->kirim("kegiatan/{$id}/hadir-semua")->assertSessionHas('success');

        foreach ([$belum => 1, $tidak => 0, $batal => null, $lain => null] as $pendaftaran => $hadir) {
            $this->seeInDatabase('pendaftaran', ['id' => $pendaftaran, 'hadir' => $hadir]);
        }
    }

    public function testPengunjungLuarDitandaiHadirDanMendapatSertifikat(): void
    {
        $tamu  = $this->buatAkun('pengunjung');
        $id    = $this->buatKegiatanSelesai(['untuk_umum' => 1]);
        $satu  = $this->daftarkan($tamu->id, $id);
        $semua = $this->daftarkan($tamu->id, $lain = $this->buatKegiatanSelesai(['untuk_umum' => 1]));

        $this->actingAs($this->buatAkun('admin'));
        $this->kirim("pendaftaran/{$satu}/hadir", ['hadir' => '1'])->assertSessionHas('success');
        $this->kirim("kegiatan/{$lain}/hadir-semua")->assertSessionHas('success');
        auth()->logout();
        $this->actingAs($tamu);

        foreach ([$satu, $semua] as $pendaftaran) {
            $this->seeInDatabase('pendaftaran', ['id' => $pendaftaran, 'hadir' => 1]);
            $this->assertStringStartsWith('%PDF', (string) $this->get("sertifikat/{$pendaftaran}")->response()->getBody());
        }
    }

    public function testCariPendaftar(): void
    {
        $id = $this->buatKegiatan();
        $this->db->table('akun')->where('id', $this->siswa->id)->update(['nama' => 'Budi', 'nim' => 'C2024000001']);
        $this->daftarkan($this->siswa->id, $id);
        $lain = $this->buatAkun('mahasiswa', 'lain@uji.test')->id;
        $this->db->table('akun')->where('id', $lain)->update(['nama' => 'Citra', 'nim' => 'C2024000002']);
        $this->daftarkan($lain, $id);
        $this->actingAs($this->buatAkun('admin'));

        foreach (['bud', '000001'] as $cari) {
            $isi = $this->get("kegiatan/{$id}/pendaftar", ['cari' => $cari])->response()->getBody();
            $this->assertStringContainsString('Budi', $isi);
            $this->assertStringNotContainsString('Citra', $isi);
        }
        $this->get("kegiatan/{$id}/pendaftar", ['cari' => '%'])->assertSee('Pendaftar tidak ditemukan');
    }

    // AC-P26.1, AC-P26.3
    public function testKehadiranHanyaSetelahMulai(): void
    {
        $this->actingAs($this->buatAkun('admin'));
        $nanti = $this->daftarkan($this->siswa->id, $this->buatKegiatan());
        $sudah = $this->daftarkan($this->siswa->id, $this->buatKegiatan(['batas_daftar' => $this->jam(-2), 'tanggal_mulai' => $this->jam(0)]));
        $batal = $this->daftarkan($this->siswa->id, $this->buatKegiatanSelesai(), 'batal');

        foreach ([$nanti, $batal] as $id) {
            $this->kirim("pendaftaran/{$id}/hadir", ['hadir' => '1'])->assertSessionHas('error');
            $this->seeInDatabase('pendaftaran', ['id' => $id, 'hadir' => null]);
        }

        $this->kirim("pendaftaran/{$sudah}/hadir", ['hadir' => '1'])->assertSessionHas('success');
        $this->seeInDatabase('pendaftaran', ['id' => $sudah, 'hadir' => 1]);
        $this->kirim("pendaftaran/{$sudah}/hadir", ['hadir' => '0'])->assertSessionHas('success');
        $this->seeInDatabase('pendaftaran', ['id' => $sudah, 'hadir' => 0]);

        foreach (['tandai hadir', 'tandai tidak hadir'] as $aksi) {
            $this->seeNumRecords(1, 'log_aktivitas', ['aksi' => $aksi, 'target' => 'pendaftaran ' . $sudah]);
        }
    }

    // AC-P26.2
    public function testTombolHadirHanyaUntukPengelola(): void
    {
        $id = $this->buatKegiatanSelesai();
        $this->daftarkan($this->siswa->id, $id);

        foreach (['admin' => true, 'pemantau' => false] as $role => $ada) {
            $this->setUpBuatAkun();
            $this->actingAs($this->buatAkun($role));
            $isi = $this->get("kegiatan/{$id}/pendaftar")->response()->getBody();
            $this->assertSame($ada, str_contains($isi, 'name="hadir"'));
        }
    }

    // AC-P27.1, AC-P27.3
    public function testSertifikatHanyaUntukPemilikYangHadirDanSudahSelesai(): void
    {
        $lain    = $this->buatAkun('mahasiswa', 'lain@uji.test')->id;
        $id      = $this->daftarkan($this->siswa->id, $this->buatKegiatanSelesai());
        $orang   = $this->daftarkan($lain, $this->buatKegiatanSelesai());
        $belum   = $this->daftarkan($this->siswa->id, $this->buatKegiatan(['batas_daftar' => $this->jam(-2), 'tanggal_mulai' => $this->jam(-1), 'tanggal_selesai' => $this->jam(1)]));
        $this->actingAs($this->siswa);
        $this->pastikanTidakAda($id);

        foreach ([$id, $orang, $belum] as $satu) {
            $this->hadir($satu);
        }
        $this->pastikanTidakAda($orang);
        $this->pastikanTidakAda($belum);

        $hasil = $this->get("sertifikat/{$id}");
        $hasil->assertHeader('Content-Type', 'application/pdf; charset=UTF-8');
        $this->assertStringStartsWith('%PDF-', $hasil->response()->getBody());

        $isi = $this->get('kegiatan-saya', ['bagian' => 'riwayat'])->response()->getBody();
        $this->assertStringContainsString("sertifikat/{$id}\"", $isi);
        $this->assertStringNotContainsString("sertifikat/{$belum}\"", $isi);
    }

    // AC-P27.2, AC-P27.4
    public function testNomorTetapDanDicabutSaatHadirDibatalkan(): void
    {
        $model    = model(SertifikatModel::class);
        $lain     = $this->buatAkun('mahasiswa', 'lain@uji.test')->id;
        $kegiatan = $this->buatKegiatanSelesai();
        $satu     = $this->daftarkan($this->siswa->id, $kegiatan);
        $dua      = $this->daftarkan($lain, $kegiatan);
        $this->hadir($satu);
        $this->hadir($dua);
        $tahun = substr($this->jam(-1), 0, 4);

        $this->assertSame("PKK/{$tahun}/{$kegiatan}/0001", $model->ambil($satu, $this->siswa->id)['nomor']);
        $this->hadir($satu, false);
        $this->assertNull($model->ambil($satu, $this->siswa->id));
        $this->dontSeeInDatabase('sertifikat', ['pendaftaran_id' => $satu, 'dicabut_pada' => null]);

        // Nomor yang dicabut tidak dipakai orang lain, dan kembali ke pemiliknya jika hadir lagi.
        $this->assertSame("PKK/{$tahun}/{$kegiatan}/0002", $model->ambil($dua, $lain)['nomor']);
        $this->hadir($satu);
        $this->assertSame("PKK/{$tahun}/{$kegiatan}/0001", $model->ambil($satu, $this->siswa->id)['nomor']);
        $this->seeInDatabase('sertifikat', ['pendaftaran_id' => $satu, 'dicabut_pada' => null]);
        $this->seeNumRecords(2, 'sertifikat', []);
    }

    public function testSertifikatTerpanjangTetapSatuHalamanDanAman(): void
    {
        $data = ['nomor' => 'PKK/2027/1/0001', 'nama' => '<b>' . str_repeat('Nama Panjang ', 7), 'judul' => str_repeat('Judul Panjang ', 10),
            'tanggal_mulai' => '2027-01-31 09:00:00', 'tanggal_selesai' => '2027-02-01 12:00:00'];

        $this->assertStringContainsString('&lt;b&gt;', view('pdf/sertifikat', ['data' => $data]));
        $this->assertSame(1, preg_match_all('~/Type /Page\b(?!s)~', PembuatPdf::buat('pdf/sertifikat', ['data' => $data], 'landscape')));
    }
}
