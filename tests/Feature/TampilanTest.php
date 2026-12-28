<?php

namespace Tests\Feature;

use App\Models\KegiatanModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\Traits\BuatAkun;
use Tests\Support\Traits\BuatKegiatan;

/**
 * FR-P34 dengan desain D (v1.5): token, gambar dari judul, dan pemisahan tampilan mahasiswa dan staf.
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

    public function testTokenWarnaSesuaiDesain(): void
    {
        $css = file_get_contents(FCPATH . 'assets/portal.css');

        foreach (['--latar: #EEF0F3', '--muka: #F9FAFB', '--tinta: #15181F', '--redup: #565D6B'] as $token) {
            $this->assertStringContainsString($token, $css);
        }

        // Putih murni hanya boleh untuk cetak.
        $this->assertSame(1, preg_match_all('/#fff(fff)?\b/i', $css));
        $this->assertStringNotContainsString('gradient', $css);
    }

    public function testWarnaKategoriSamaDenganGambarnya(): void
    {
        $css  = file_get_contents(FCPATH . 'assets/portal.css');
        $seni = file_get_contents(FCPATH . 'assets/seni.js');

        preg_match_all('/^\.warna-[\w-]+ +\{ --pekat: (#\w{6})/m', $css, $warna);
        $this->assertCount(8, $warna[1]);

        foreach ($warna[1] as $hex) {
            $this->assertStringContainsStringIgnoringCase($hex, $seni);
        }

        // Nomor palet kategori buatan admin dihitung dari hash() di seni.js.
        $this->assertSame('warna-seminar', warna_kategori(' Seminar '));
        $this->assertSame('warna-lain-3', warna_kategori('Bakti Sosial'));
        $this->assertSame('warna-lain-2', warna_kategori('Olahraga'));
        $this->assertSame('warna-lain-1', warna_kategori('café 😀'));
    }

    public function testTamuMelihatJalurTanpaTombolStaf(): void
    {
        $this->buatKegiatan();
        $hasil = $this->get('kegiatan');

        $hasil->assertOK();
        $hasil->assertSee('Kegiatan Uji');
        $this->assertStringContainsString('class="jalur', $hasil->response()->getBody());
        $this->assertStringNotContainsString('class="sidebar', $hasil->response()->getBody());
        $hasil->assertDontSee('Hapus');
    }

    public function testAdminMelihatTabelDanSidebar(): void
    {
        $this->buatKegiatan();
        $hasil = $this->actingAs($this->buatAkun('admin'))->get('kegiatan');

        $hasil->assertOK();
        $this->assertStringContainsString('class="sidebar', $hasil->response()->getBody());
        $hasil->assertSeeElement('table');
        $this->assertStringNotContainsString('class="jalur', $hasil->response()->getBody());
    }

    public function testGambarDariJudulHanyaJikaTanpaPoster(): void
    {
        $id = $this->buatKegiatan();
        $this->get('kegiatan/' . $id)->assertSeeElement('canvas.seni');

        file_put_contents(config('Portal')->folderPoster . 'a.webp', 'x');
        $this->db->table('kegiatan')->where('id', $id)->update(['poster_flyer' => 'a.webp']);
        $hasil = $this->get('kegiatan/' . $id);
        $hasil->assertDontSeeElement('canvas.seni');
        $this->assertStringContainsString('uploads/poster/a.webp', $hasil->response()->getBody());
    }

    public function testKegiatanTerdekatYangDibukaTampilBesarTanpaSaringan(): void
    {
        $this->buatKegiatan(['judul' => 'Sudah Ditutup', 'tanggal_mulai' => $this->jam(24), 'batas_daftar' => $this->jam(-1)]);
        $this->buatKegiatan(['judul' => 'Sudah Penuh', 'kuota' => 0, 'tanggal_mulai' => $this->jam(48)]);
        $this->buatKegiatan(['judul' => 'Lebih Jauh', 'tanggal_mulai' => $this->jam(200)]);
        $this->buatKegiatan(['judul' => 'Masih Dibuka']);

        $this->assertStringContainsString('<h1 id="judul-utama">Masih Dibuka</h1>', $this->get('kegiatan')->response()->getBody());

        foreach ([['cari' => 'Masih'], ['urut' => 'judul'], ['page' => '2']] as $saringan) {
            $this->assertStringNotContainsString('judul-utama', $this->get('kegiatan', $saringan)->response()->getBody());
        }
    }

    // AC-P33.1
    public function testKotakStatistikMenghitungHadirPerHari(): void
    {
        $lalu = ['batas_daftar' => $this->jam(-60), 'tanggal_mulai' => $this->jam(-49), 'tanggal_selesai' => $this->jam(-48)];
        $satu = $this->buatKegiatan(['judul' => 'Acara Satu'] + $lalu);
        $dua  = $this->buatKegiatan(['judul' => 'Acara Dua'] + $lalu);
        $this->buatKegiatan(['judul' => 'Acara Rahasia', 'status' => 'draft'] + $lalu);
        $this->buatKegiatan(['judul' => 'Acara Nanti']);
        $user = $this->buatAkun('mahasiswa')->id;
        $this->daftarkan($user, $satu);
        $this->daftarkan($user, $dua);
        $this->db->table('pendaftaran')->where('kegiatan_id', $satu)->update(['hadir' => 1]);

        $hari = model(KegiatanModel::class)->perHari(substr($this->jam(-72), 0, 10), substr($this->jam(240), 0, 10));
        $this->assertSame([
            substr($lalu['tanggal_mulai'], 0, 10) => ['judul' => ['Acara Satu', 'Acara Dua'], 'hadir' => 1, 'akan' => false],
            substr($this->jam(168), 0, 10)        => ['judul' => ['Acara Nanti'], 'hadir' => 0, 'akan' => true],
        ], $hari);

        $isi = $this->get('kegiatan/statistik')->response()->getBody();
        $this->assertSame(210, preg_match_all('/<i class="[^"]*" title=/', $isi));
        $this->assertStringContainsString('Acara Satu, Acara Dua</td>', $isi);
        $this->assertStringNotContainsString('Acara Rahasia', $isi);
        $this->assertStringNotContainsString('Mahasiswa Uji', $isi);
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
