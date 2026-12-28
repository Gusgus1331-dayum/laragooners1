<?php

namespace Tests\Feature;

use App\Libraries\PembuatCsv;
use App\Models\KegiatanModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\Traits\BuatAkun;
use Tests\Support\Traits\BuatKegiatan;

/**
 * FR-P28 dan FR-P30.
 *
 * @internal
 */
final class RekapTest extends CIUnitTestCase
{
    use BuatAkun;
    use BuatKegiatan;
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace;

    // AC-P30.1, AC-P30.2
    public function testCsvAmanDiExcel(): void
    {
        $csv = PembuatCsv::buat(['Nama'], [['=1+1'], ['+62'], ['-5'], ['@SUM(A1)'], [' =1'], ["\t=1"], ['-'], ['Budi; "Ani"'], ['Élan'], [null]]);

        $this->assertStringStartsWith("\xEF\xBB\xBFNama\r\n", $csv);

        foreach (["'=1+1", "'+62", "'-5", "'@SUM(A1)", "' =1", "'\t=1", '"Budi; ""Ani"""', 'Élan'] as $isi) {
            $this->assertStringContainsString($isi, $csv);
        }
        // NIM yang mirip angka tetap teks, angka biasa tetap angka.
        $this->assertStringContainsString("\"=\"\"2024000001\"\"\";\"=\"\"0012\"\"\";\"=\"\"1234E567\"\"\";0;100\r\n", PembuatCsv::buat(['A'], [['2024000001', '0012', '1234E567', 0, 100]]));
        $this->assertDoesNotMatchRegularExpression('/^"?\s*[=+\-@]/m', $csv);
    }

    // AC-P30.4
    public function testEksporPesertaTanpaEmailDanTercatat(): void
    {
        $id    = $this->buatKegiatan();
        $siswa = $this->buatAkun('mahasiswa', 'rahasia@uji.test');
        $this->db->table('akun')->where('id', $siswa->id)->update(['nama' => '=cmd()', 'nim' => 'C2024000001', 'prodi' => 'SI']);
        $this->daftarkan($siswa->id, $id);
        $this->actingAs($this->buatAkun('pemantau'));

        $hasil = $this->get('rekap/peserta.csv', ['kegiatan' => (string) $id]);
        $hasil->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString("1;'=cmd();C2024000001;\"Sistem Informasi\";", $hasil->response()->getBody());
        $this->assertStringNotContainsString('rahasia@uji.test', $hasil->response()->getBody());
        $this->seeInDatabase('log_aktivitas', ['aksi' => 'ekspor CSV', 'target' => 'peserta kegiatan ' . $id]);

        $this->assertStringContainsString("Terdaftar;\"Belum ditandai\"\r\n", $hasil->response()->getBody());
        $this->assertStringContainsString("filename=\"peserta-{$id}-kegiatan-uji-", $hasil->response()->getHeaderLine('Content-Disposition'));

        $isi = $this->get('rekap/kegiatan.csv')->response()->getBody();
        $this->assertStringContainsString("\r\n\r\nNo;Kegiatan;Kategori;", $isi);
        $this->assertStringContainsString(";Total;;;;;;10;1;0;0;0%\r\n", $isi);
        $this->seeNumRecords(2, 'log_aktivitas', ['aksi' => 'ekspor CSV']);

        // Pemantau tidak bisa mengambil peserta dari kegiatan draft.
        $draft = $this->buatKegiatan(['status' => 'draft']);
        $this->expectException(PageNotFoundException::class);
        $this->get('rekap/peserta.csv', ['kegiatan' => (string) $draft]);
    }

    public function testAngkaRekap(): void
    {
        $id = $this->buatKegiatanSelesai(['judul' => 'Hitung Aku']);

        foreach ([['terdaftar', 1], ['terdaftar', 0], ['terdaftar', null], ['batal', null]] as $n => [$status, $hadir]) {
            $baris = $this->daftarkan($this->buatAkun('mahasiswa', "m{$n}@uji.test")->id, $id, $status);
            $this->db->table('pendaftaran')->where('id', $baris)->update(['hadir' => $hadir]);
        }
        $this->daftarkan(1, $this->buatKegiatan(['status' => 'draft', 'judul' => 'Masih Draft']));
        $model = model(KegiatanModel::class);

        $item = $model->rekap(false)->find($id);
        $this->assertSame(['3', '1', '1'], [$item['terisi'], $item['batal'], $item['hadir']]);
        $this->assertSame(['kegiatan' => 1, 'terdaftar' => 3, 'batal' => 1, 'hadir' => 1], $model->totalRekap(false));
        $this->assertSame(['kegiatan' => 2, 'terdaftar' => 4, 'batal' => 1, 'hadir' => 1], $model->totalRekap(true));

        $this->actingAs($this->buatAkun('pemantau'));
        $this->get('rekap')->assertSee('Hitung Aku');
        $this->get('rekap')->assertDontSee('Masih Draft');
    }

    // AC-P28.2, AC-P28.4, AC-P28.5
    public function testIsiLaporan(): void
    {
        $selesai = $this->buatKegiatanSelesai();
        $belum   = $this->buatKegiatan();
        $data    = ['narasumber' => [['nama' => 'Rina <b>', 'jabatan_info' => 'Dosen']], 'jumlahFoto' => 30, 'poster' => null, 'foto' => array_fill(0, 12, ['gambar' => 'data:image/jpeg;base64,x', 'keterangan' => 'Sesi <i>satu</i>'])];

        foreach ([$selesai => false, $belum => true] as $id => $draf) {
            $item = model(KegiatanModel::class)->rekap(true)->find($id);
            $isi  = view('pdf/laporan', ['item' => ['deskripsi' => 'Isi deskripsi', 'catatan_acara' => 'Isi catatan'] + $item] + $data);

            $this->assertSame($draf, str_contains($isi, 'DRAF'));

            foreach (['Kegiatan Uji', 'Isi deskripsi', 'Isi catatan', 'Rina &lt;b&gt;', 'Dosen', 'Kuota', 'Terdaftar', 'Batal', 'Hadir', '12 dari 30 foto', 'Gambar 12. Sesi &lt;i&gt;satu', 'Acara selesai'] as $teks) {
                $this->assertStringContainsString($teks, $isi);
            }
        }

        $this->actingAs($this->buatAkun('pemantau'));
        $this->assertStringStartsWith('%PDF-', $this->get("kegiatan/{$selesai}/laporan")->response()->getBody());
        $this->seeInDatabase('log_aktivitas', ['aksi' => 'unduh laporan', 'target' => 'kegiatan ' . $selesai]);
    }

    public function testLaporanTanpaIsiTetapJadi(): void
    {
        $id = $this->buatKegiatan(['status' => 'draft']);
        // Kegiatan lama bisa belum punya tanggal, dan kuota boleh 0.
        $this->db->table('kegiatan')->where('id', $id)->update(['kuota' => 0, 'lokasi' => null, 'deskripsi' => null, 'tanggal_mulai' => null, 'tanggal_selesai' => null, 'batas_daftar' => null, 'poster_kartu' => 'hilang.webp']);
        $this->actingAs($this->buatAkun('admin'));
        $this->assertStringStartsWith('%PDF-', $this->get("kegiatan/{$id}/laporan")->response()->getBody());
    }

    // AC-P28.3
    public function testLaporanPalingBanyakDuaBelasFoto(): void
    {
        $id     = $this->buatKegiatanSelesai();
        $gambar = imagecreatetruecolor(20, 20);

        for ($i = 0; $i < 14; $i++) {
            imagefill($gambar, 0, 0, imagecolorallocate($gambar, $i * 10, 0, 0));
            imagejpeg($gambar, config('Portal')->folderDokumentasi . "f{$i}.jpg");
            $this->db->table('dokumentasi')->insert(['kegiatan_id' => $id, 'berkas' => 'x', 'thumbnail' => "f{$i}.jpg", 'created_at' => $this->jam(0)]);
        }

        $this->actingAs($this->buatAkun('admin'));
        $this->assertSame(12, substr_count($this->get("kegiatan/{$id}/laporan")->response()->getBody(), '/Subtype /Image'));
    }

    // AC-P30.3
    public function testRiwayatMahasiswa(): void
    {
        $siswa = $this->buatAkun('mahasiswa');
        $admin = $this->buatAkun('admin');
        $this->daftarkan($siswa->id, $this->buatKegiatan(['judul' => 'Pernah Ikut']), 'batal');
        $this->actingAs($admin);
        $this->get("mahasiswa/{$siswa->id}")->assertSee('Pernah Ikut');

        try {
            $this->get("mahasiswa/{$admin->id}");
            $this->fail('Akun staf tidak punya riwayat.');
        } catch (PageNotFoundException) {
            auth()->logout();
        }

        $this->actingAs($this->buatAkun('pemantau'));
        $this->get("mahasiswa/{$siswa->id}")->assertStatus(403);
    }
}
