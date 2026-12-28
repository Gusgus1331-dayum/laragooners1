<?php

namespace Tests\Feature;

use App\Libraries\PengolahPoster;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\Traits\BuatAkun;
use Tests\Support\Traits\BuatKegiatan;

/**
 * FR-P15, AC-P13.4, dan NFR-P04.
 *
 * @internal
 */
final class PosterTest extends CIUnitTestCase
{
    use BuatAkun;
    use BuatKegiatan;
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace;

    private string $sementara;
    private int $id;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sementara = sys_get_temp_dir() . '/unggah-uji-' . bin2hex(random_bytes(4));
        mkdir($this->sementara);
        $this->id = $this->buatKegiatan();
    }

    protected function tearDown(): void
    {
        service('superglobals')->setFilesArray([]);
        array_map(unlink(...), glob($this->sementara . '/*'));
        rmdir($this->sementara);
        parent::tearDown();
    }

    private function gambar(string $nama, int $lebar = 1600, int $tinggi = 2000): string
    {
        $gambar = imagecreatetruecolor($lebar, $tinggi);
        imagefilledrectangle($gambar, 0, 0, intdiv($lebar, 2), $tinggi, 0xB83B5E);
        $berkas = $this->sementara . '/' . $nama;

        match (pathinfo($nama, PATHINFO_EXTENSION)) {
            'png'   => imagepng($gambar, $berkas),
            'webp'  => imagewebp($gambar, $berkas),
            default => imagejpeg($gambar, $berkas),
        };

        return $berkas;
    }

    private function unggah(string $berkas, ?string $namaAsli = null, int $galat = UPLOAD_ERR_OK)
    {
        service('superglobals')->setFilesArray(['poster' => [
            'name'     => $namaAsli ?? basename($berkas),
            'type'     => 'image/jpeg',
            'tmp_name' => $berkas,
            'error'    => $galat,
            'size'     => is_file($berkas) ? filesize($berkas) : 0,
        ]]);

        return $this->kirim("kegiatan/{$this->id}/poster");
    }

    private function poster(): array
    {
        return $this->db->table('kegiatan')->select('poster_kartu, poster_flyer')->where('id', $this->id)->get()->getRowArray();
    }

    // AC-P15.2, AC-P15.3, AC-P15.5
    public function testPosterDiperkecilDanDigambarUlang(): void
    {
        $this->actingAs($this->buatAkun('admin'));
        $sumber = $this->gambar('asli.jpg');
        file_put_contents($sumber, '<?php echo "disisipkan"; ?>', FILE_APPEND);

        $this->unggah($sumber)->assertRedirectTo(site_url('kegiatan/' . $this->id));
        $poster = $this->poster();

        foreach (['poster_kartu' => 400, 'poster_flyer' => 1200] as $kolom => $lebar) {
            $this->assertMatchesRegularExpression('/^[a-f0-9]{32}\.webp$/', $poster[$kolom]);
            $info = getimagesize(config('Portal')->folderPoster . $poster[$kolom]);
            $this->assertSame([$lebar, (int) ($lebar * 1.25), IMAGETYPE_WEBP], [$info[0], $info[1], $info[2]]);
            $this->assertStringNotContainsString('disisipkan', file_get_contents(config('Portal')->folderPoster . $poster[$kolom]));
        }

        auth()->logout();
        $this->assertStringContainsString($poster['poster_kartu'], $this->get('kegiatan')->response()->getBody());
    }

    public function testGambarKecilTidakDiperbesar(): void
    {
        $this->actingAs($this->buatAkun('admin'));

        foreach (['kecil.png', 'kecil.webp'] as $nama) {
            $this->unggah($this->gambar($nama, 300, 400));
            $this->assertSame(300, getimagesize(config('Portal')->folderPoster . $this->poster()['poster_flyer'])[0]);
        }
    }

    // AC-P15.1
    public function testBerkasTidakSahDitolak(): void
    {
        $this->actingAs($this->buatAkun('admin'));
        $teks = $this->sementara . '/skrip.jpg';
        file_put_contents($teks, '<?php phpinfo();');
        $gif = $this->sementara . '/a.gif';
        imagegif(imagecreatetruecolor(10, 10), $gif);
        $besar = $this->gambar('besar.jpg', 100, 100);
        file_put_contents($besar, str_repeat('x', 2 * 1024 * 1024), FILE_APPEND);
        $bagus = $this->gambar('bagus.jpg', 100, 100);

        foreach ([
            [$teks], [$gif], [$gif, 'a.jpg'], [$besar], [$bagus, 'bagus.php'],
            [$this->gambar('lebar.jpg', 5001, 10)],
            ['', '', UPLOAD_ERR_NO_FILE], ['', 'x.jpg', UPLOAD_ERR_INI_SIZE],
        ] as $kasus) {
            $this->unggah(...$kasus)->assertSessionHas('errors');
        }

        $this->assertSame([], $this->berkasPoster());
        $this->assertNull($this->poster()['poster_flyer']);
    }

    // AC-P15.4
    public function testBerkasLamaDihapusHanyaSetelahBerhasil(): void
    {
        $this->actingAs($this->buatAkun('admin'));
        $this->unggah($this->gambar('satu.jpg'));
        $lama = $this->poster();

        // Lolos pemeriksaan awal, tetapi isinya terpotong sehingga gagal dibuka.
        $rusak = $this->gambar('rusak.png');
        file_put_contents($rusak, substr(file_get_contents($rusak), 0, 60));
        $this->unggah($rusak)->assertSessionHas('errors');
        $this->assertSame($lama, $this->poster());
        $this->assertCount(2, $this->berkasPoster());

        $this->unggah($this->gambar('dua.jpg'))->assertSessionHas('success');
        $this->assertNotSame($lama, $this->poster());
        $this->assertEqualsCanonicalizing(array_values($this->poster()), array_map(basename(...), $this->berkasPoster()));
    }

    // AC-P13.4
    public function testHapusKegiatanIkutMenghapusPoster(): void
    {
        $this->actingAs($this->buatAkun('admin'));
        $this->unggah($this->gambar('satu.jpg'));
        $this->assertCount(2, $this->berkasPoster());

        $this->kirim("kegiatan/{$this->id}/hapus");
        $this->assertSame([], $this->berkasPoster());
    }

    public function testHapusTidakBisaKeluarFolder(): void
    {
        $berkas = $this->sementara . '/aman.txt';
        file_put_contents($berkas, 'x');

        (new PengolahPoster())->hapus(['../' . basename($this->sementara) . '/aman.txt', '..', '', null]);
        $this->assertFileExists($berkas);
    }
}
