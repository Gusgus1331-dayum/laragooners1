<?php

namespace Tests\Feature;

use App\Database\Seeds\KegiatanSeeder;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\Traits\BuatAkun;
use Tests\Support\Traits\BuatKegiatan;

/**
 * FR-P34: AC-P34.1, AC-P34.2, dan pemisahan tampilan mahasiswa dan staf.
 *
 * @internal
 */
final class TampilanTest extends CIUnitTestCase
{
    use BuatAkun;
    use BuatKegiatan;
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace;
    protected $seed      = KegiatanSeeder::class;

    public function testTokenWarnaSesuaiPrd(): void
    {
        $css = file_get_contents(FCPATH . 'assets/portal.css');

        foreach (['--cream:       #EDE4D3', '--cream-card:  #F3EBDC', '--navy:        #1B2A49', '--rose:        #B83B5E'] as $token) {
            $this->assertStringContainsString($token, $css);
        }

        // Putih murni hanya boleh untuk cetak.
        $this->assertSame(1, preg_match_all('/#fff(fff)?\b/i', $css));
        $this->assertStringNotContainsString('gradient', $css);
    }

    public function testTamuMelihatRakTanpaTombolStaf(): void
    {
        $hasil = $this->get('kegiatan');

        $hasil->assertOK();
        $hasil->assertSee('Seminar Karier Teknologi');
        $this->assertStringContainsString('class="rak', $hasil->response()->getBody());
        $this->assertStringNotContainsString('class="sidebar', $hasil->response()->getBody());
        $hasil->assertDontSee('Hapus');
    }

    public function testAdminMelihatTabelDanSidebar(): void
    {
        $hasil = $this->actingAs($this->buatAkun('admin'))->get('kegiatan');

        $hasil->assertOK();
        $this->assertStringContainsString('class="sidebar', $hasil->response()->getBody());
        $hasil->assertSeeElement('table');
        $this->assertStringNotContainsString('class="rak', $hasil->response()->getBody());
    }

    public function testJudulKegiatanDiEscape(): void
    {
        $id = $this->buatKegiatan([
            'judul'         => '<script>alert(1)</script>',
            'deskripsi'     => '<script>alert(1)</script>',
            'lokasi'        => '"><b>x',
            'kategori_id'   => $this->idKategori('"><b>x'),
            'tanggal_mulai' => $this->jam(1),
            'batas_daftar'  => $this->jam(0),
        ]);

        foreach (['kegiatan', 'kegiatan/' . $id] as $url) {
            $isi = $this->get($url)->response()->getBody();
            $this->assertStringNotContainsString('<script>alert(1)', $isi);
            $this->assertStringNotContainsString('"><b>x', $isi);
        }
    }
}
