<?php

namespace Tests\Feature;

use App\Models\DokumentasiModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\Traits\BuatAkun;
use Tests\Support\Traits\BuatKegiatan;
use Tests\Support\Traits\UnggahGambar;

/**
 * FR-P23, FR-P24, FR-P25.
 *
 * @internal
 */
final class IsiAcaraTest extends CIUnitTestCase
{
    use BuatAkun;
    use BuatKegiatan;
    use DatabaseTestTrait;
    use FeatureTestTrait;
    use UnggahGambar;

    protected $namespace;

    private int $id;

    protected function setUp(): void
    {
        parent::setUp();
        $this->id = $this->buatKegiatan();
        $this->actingAs($this->buatAkun('admin'));
    }

    private function pasangFoto(string $berkas): void
    {
        service('superglobals')->setFilesArray(['foto' => [
            'name' => basename($berkas), 'type' => 'image/jpeg', 'tmp_name' => $berkas, 'error' => UPLOAD_ERR_OK, 'size' => filesize($berkas),
        ]]);
    }

    /**
     * @param list<string> $berkas
     */
    private function unggahGaleri(array $berkas)
    {
        service('superglobals')->setFilesArray(['foto' => [
            'name'     => array_map(basename(...), $berkas),
            'type'     => array_fill(0, count($berkas), 'image/jpeg'),
            'tmp_name' => $berkas,
            'error'    => array_fill(0, count($berkas), UPLOAD_ERR_OK),
            'size'     => array_map(filesize(...), $berkas),
        ]]);

        return $this->kirim("kegiatan/{$this->id}/dokumentasi", ['keterangan' => '<i>Pembukaan</i>']);
    }

    private function jumlahBerkas(string $folder): int
    {
        return count(glob(config('Portal')->{$folder} . '*'));
    }

    // AC-P23.1, AC-P23.2, AC-P23.3
    public function testNarasumber(): void
    {
        $url = "kegiatan/{$this->id}/narasumber";
        $this->kirim($url, ['nama' => ' '])->assertSessionHas('errors');
        $this->kirim($url, ['nama' => 'Tanpa Foto', 'jabatan_info' => '<b>Dosen</b>'])->assertSessionHas('success');

        $this->pasangFoto($this->gambar('orang.jpg', 1000, 1000));
        $this->kirim($url, ['nama' => 'Dengan Foto'])->assertSessionHas('success');
        $orang = $this->db->table('narasumber')->where('nama', 'Dengan Foto')->get()->getRowArray();
        $this->assertSame(240, getimagesize(config('Portal')->folderNarasumber . $orang['foto'])[0]);

        // Berkas yang bukan gambar ditolak, dan narasumbernya tidak tersimpan.
        file_put_contents($palsu = $this->sementara . '/palsu.jpg', '<?php echo 1;');
        $this->pasangFoto($palsu);
        $this->kirim($url, ['nama' => 'Palsu'])->assertSessionHas('errors');
        $this->seeNumRecords(2, 'narasumber', []);
        service('superglobals')->setFilesArray([]);

        auth()->logout();
        $isi = $this->get("kegiatan/{$this->id}")->response()->getBody();
        $this->assertStringContainsString('Dengan Foto', $isi);
        $this->assertStringContainsString('&lt;b&gt;Dosen', $isi);
        $this->assertStringNotContainsString('Dokumentasi', $isi);

        $this->actingAs($this->buatAkun('superadmin'));
        $this->kirim("narasumber/{$orang['id']}/hapus")->assertSessionHas('success');
        $this->assertSame(0, $this->jumlahBerkas('folderNarasumber'));
        $this->seeNumRecords(1, 'narasumber', []);
    }

    // AC-P24.1, AC-P24.2
    public function testFotoDokumentasiHanyaLewatLogin(): void
    {
        $this->unggahGaleri([$this->gambar('a.jpg'), $this->gambar('b.png')])->assertSessionHas('success');
        $foto = $this->db->table('dokumentasi')->get()->getResultArray();
        $this->assertCount(2, $foto);
        $this->assertStringStartsWith(realpath(WRITEPATH), (new \Config\Portal())->folderDokumentasi);
        $this->assertSame(400, getimagesize(config('Portal')->folderDokumentasi . $foto[0]['thumbnail'])[0]);
        $url = "dokumentasi/{$foto[0]['id']}/thumb";
        auth()->logout();

        $this->get($url)->assertRedirectTo(site_url('login'));
        $this->get("kegiatan/{$this->id}/dokumentasi")->assertRedirectTo(site_url('login'));

        $this->actingAs($this->buatAkun('mahasiswa'));
        $hasil = $this->get($url);
        $this->assertStringStartsWith('image/', $hasil->response()->getHeaderLine('Content-Type'));
        $this->assertSame(file_get_contents(config('Portal')->folderDokumentasi . $foto[0]['thumbnail']), $hasil->response()->getBody());
        $isi = $this->get("kegiatan/{$this->id}/dokumentasi")->response()->getBody();
        $this->assertStringContainsString('&lt;i&gt;Pembukaan', $isi);
        $this->assertStringNotContainsString('hapus', $isi);

        // Foto dari kegiatan yang disembunyikan ikut tertutup.
        $this->db->table('kegiatan')->where('id', $this->id)->update(['status' => 'draft']);
        $this->expectException(PageNotFoundException::class);
        $this->get($url);
    }

    // AC-P24.3
    public function testFotoKe31Ditolak(): void
    {
        $baris = ['kegiatan_id' => $this->id, 'berkas' => 'x', 'thumbnail' => 'y', 'created_at' => $this->jam(0)];
        $this->db->table('dokumentasi')->insertBatch(array_fill(0, DokumentasiModel::MAKS - 1, $baris));

        $this->unggahGaleri([$this->gambar('a.jpg', 50, 50), $this->gambar('b.jpg', 50, 50)])->assertSessionHas('error');
        $this->seeNumRecords(29, 'dokumentasi', []);
        $this->assertSame(0, $this->jumlahBerkas('folderDokumentasi'));

        $this->unggahGaleri([$this->gambar('c.jpg', 50, 50)])->assertSessionHas('success');
        $this->unggahGaleri([$this->gambar('d.jpg', 50, 50)])->assertSessionHas('error');
        $this->seeNumRecords(30, 'dokumentasi', []);
        $this->assertSame(2, $this->jumlahBerkas('folderDokumentasi'));
    }

    // AC-P24.4
    public function testTidakBisaMembacaDiLuarFolder(): void
    {
        file_put_contents(dirname(config('Portal')->folderDokumentasi) . '/rahasia.txt', 'rahasia');
        $this->db->table('dokumentasi')->insert(['kegiatan_id' => $this->id, 'berkas' => '../rahasia.txt', 'thumbnail' => '../rahasia.txt', 'created_at' => $this->jam(0)]);
        $id = $this->db->insertID();

        foreach (["dokumentasi/{$id}/full", 'dokumentasi/..%2Frahasia.txt/full', 'dokumentasi/../rahasia.txt/thumb', "dokumentasi/{$id}/../full"] as $url) {
            try {
                $isi = (string) $this->get($url)->response()->getBody();
                $this->assertStringNotContainsString('rahasia', $isi);
            } catch (PageNotFoundException|\CodeIgniter\HTTP\Exceptions\BadRequestException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function testMenghapusKegiatanIkutMembersihkanFoto(): void
    {
        $this->unggahGaleri([$this->gambar('a.jpg', 50, 50)]);
        $this->pasangFoto($this->gambar('orang.jpg', 50, 50));
        $this->kirim("kegiatan/{$this->id}/narasumber", ['nama' => 'Ani']);
        $this->assertSame([2, 1], [$this->jumlahBerkas('folderDokumentasi'), $this->jumlahBerkas('folderNarasumber')]);

        $this->kirim("kegiatan/{$this->id}/hapus")->assertSessionHas('success');
        $this->assertSame([0, 0], [$this->jumlahBerkas('folderDokumentasi'), $this->jumlahBerkas('folderNarasumber')]);
        $this->seeNumRecords(0, 'dokumentasi', []);
    }

    // AC-P25.1
    public function testCatatanAcara(): void
    {
        $this->kirim("kegiatan/{$this->id}/catatan", ['catatan_acara' => "Baris satu\n<script>alert(1)</script>"])->assertSessionHas('success');
        $this->kirim("kegiatan/{$this->id}/catatan", ['catatan_acara' => str_repeat('a', 10001)])->assertSessionHas('errors');
        auth()->logout();
        $this->get("kegiatan/{$this->id}")->assertDontSee('Baris satu');

        $this->actingAs($this->buatAkun('mahasiswa'));
        $isi = $this->get("kegiatan/{$this->id}")->response()->getBody();
        $this->assertStringContainsString("Baris satu<br />\n&lt;script&gt;alert(1)", $isi);
    }
}
