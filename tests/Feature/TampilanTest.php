<?php

namespace Tests\Feature;

use App\Libraries\PengolahGambar;
use App\Models\KegiatanModel;
use CodeIgniter\I18n\Time;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\Traits\BuatAkun;
use Tests\Support\Traits\BuatKegiatan;
use Tests\Support\Traits\UnggahGambar;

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
    use UnggahGambar;

    protected $namespace;

    public function testTokenWarnaSesuaiDesain(): void
    {
        $css = file_get_contents(FCPATH . 'assets/portal.css');

        foreach (['--latar: #E3E6EB', '--muka: #F3F5F8', '--tinta: #1C212B', '--redup: #4C5361'] as $token) {
            $this->assertStringContainsString($token, $css);
        }

        // Putih murni hanya boleh untuk cetak.
        $this->assertSame(1, preg_match_all('/#fff(fff)?\b/i', $css));
        $this->assertStringNotContainsString('gradient', $css);
    }

    public function testWarnaKategoriSelaluSama(): void
    {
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

    public function testTempatPosterHanyaJikaTanpaPoster(): void
    {
        $id = $this->buatKegiatan();
        $this->get('kegiatan/' . $id)->assertSeeElement('.slot');

        file_put_contents(config('Portal')->folderPoster . 'a.webp', 'x');
        $this->db->table('kegiatan')->where('id', $id)->update(['poster_flyer' => 'a.webp']);
        $hasil = $this->get('kegiatan/' . $id);
        $hasil->assertDontSeeElement('.slot');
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

    public function testFotoKampusDiunggahDigantiDanDihapus(): void
    {
        $this->assertStringNotContainsString('foto-kampus', $this->get('login')->response()->getBody());
        $this->actingAs($this->buatAkun('admin'));
        $this->get('foto-kampus')->assertOK();

        $this->unggahFoto($this->gambar('satu.jpg', 3000, 1500))->assertRedirectTo(site_url('foto-kampus'));
        $satu = berkas_foto_kampus();
        $this->assertSame([2560, 1280], array_slice(getimagesize(config('Portal')->folderKampus . $satu[0]), 0, 2));

        $this->unggahFoto($this->gambar('dua.jpg', 800, 600));
        $dua = berkas_foto_kampus();
        $this->assertCount(1, $dua);
        $this->assertNotSame($satu, $dua);

        file_put_contents($this->sementara . '/palsu.jpg', '<?php echo 1;');
        $this->unggahFoto($this->sementara . '/palsu.jpg')->assertSessionHas('errors');
        $this->assertSame($dua, berkas_foto_kampus());
        $this->assertStringContainsString($dua[0], $this->get('foto-kampus')->response()->getBody());
        $this->assertStringNotContainsString($dua[0], $this->get('dashboard')->response()->getBody());

        $this->kirim('foto-kampus/hapus');
        $this->assertSame([], berkas_foto_kampus());
        $this->seeNumRecords(2, 'log_aktivitas', ['aksi' => 'ganti foto kampus']);
    }

    public function testBatasUnggahFotoKampus(): void
    {
        $this->actingAs($this->buatAkun('admin'));
        $maks = PengolahGambar::maksKampus();
        $this->assertLessThanOrEqual(5, $maks);

        $berkas = $this->gambar('pas.jpg', 100, 100);
        file_put_contents($berkas, str_repeat('x', $maks * 1024 * 1024 - filesize($berkas)), FILE_APPEND);
        clearstatcache();
        $this->unggahFoto($berkas)->assertRedirectTo(site_url('foto-kampus'));
        $ada = berkas_foto_kampus();
        $this->assertCount(1, $ada);

        file_put_contents($berkas, str_repeat('x', 2048), FILE_APPEND);
        clearstatcache();
        $this->unggahFoto($berkas)->assertSessionHas('errors', ['foto' => "Foto maksimal {$maks} MB."]);
        $this->assertSame($ada, berkas_foto_kampus());
    }

    private function unggahFoto(string $berkas)
    {
        service('superglobals')->setFilesArray(['foto' => ['name' => basename($berkas), 'type' => 'image/jpeg', 'tmp_name' => $berkas, 'error' => UPLOAD_ERR_OK, 'size' => filesize($berkas)]]);

        return $this->kirim('foto-kampus');
    }

    public function testStatistikMenghitungKegiatanDanHadirPerBulan(): void
    {
        $bulan = static fn (string $tanggal): array => ['tanggal_mulai' => $tanggal . ' 09:00:00', 'tanggal_selesai' => $tanggal . ' 12:00:00', 'batas_daftar' => $tanggal . ' 08:00:00'];
        $satu  = $this->buatKegiatan(['judul' => 'Acara Satu'] + $bulan('2026-11-30'));
        $dua   = $this->buatKegiatan($bulan('2026-11-01'));
        $this->buatKegiatan(['status' => 'draft'] + $bulan('2026-11-15'));
        $this->buatKegiatan($bulan('2027-01-01'));
        $this->buatKegiatan($bulan('2027-02-01'));
        $a = $this->buatAkun('mahasiswa')->id;
        $b = $this->buatAkun('pengunjung')->id;

        foreach ([[$a, $satu, 1], [$b, $satu, 1], [$a, $dua, 1], [$b, $dua, 0]] as [$user, $id, $hadir]) {
            $this->db->table('pendaftaran')->where('id', $this->daftarkan($user, $id))->update(['hadir' => $hadir]);
        }

        $this->assertSame([
            ['awal' => '2026-11-01', 'kegiatan' => 2, 'hadir' => 3],
            ['awal' => '2026-12-01', 'kegiatan' => 0, 'hadir' => 0],
            ['awal' => '2027-01-01', 'kegiatan' => 1, 'hadir' => 0],
        ], model(KegiatanModel::class)->perBulan(Time::parse('2026-11-20'), 3));
    }

    // AC-P33.1: tamu hanya melihat angka.
    public function testStatistikPublikTanpaDataPribadi(): void
    {
        $this->get('kegiatan/statistik')->assertOK();

        $id = $this->buatKegiatanSelesai(['judul' => 'Acara Satu']);
        $this->buatKegiatanSelesai(['status' => 'draft', 'kategori_id' => $this->idKategori('Kategori Rahasia')]);
        $this->db->table('pendaftaran')->where('id', $this->daftarkan($this->buatAkun('mahasiswa')->id, $id))->update(['hadir' => 1]);

        $isi = $this->get('kegiatan/statistik')->response()->getBody();
        $this->assertStringContainsString(': 1 peserta hadir', $isi);

        foreach (['Kategori Rahasia', 'Mahasiswa Uji', 'mahasiswa@uji.test'] as $rahasia) {
            $this->assertStringNotContainsString($rahasia, $isi);
        }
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
