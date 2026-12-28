<?php

namespace Tests\Feature;

use App\Database\Seeds\KegiatanSeeder;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Services;
use Tests\Support\Traits\BuatAkun;
use Tests\Support\Traits\BuatKegiatan;

/**
 * FR-P16 dan FR-P17.
 *
 * @internal
 */
final class DaftarPublikTest extends CIUnitTestCase
{
    use BuatAkun;
    use BuatKegiatan;
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace;

    /**
     * Judul kartu yang tampil, sesuai urutannya.
     */
    private function judul(array $query = []): array
    {
        Services::resetSingle('pager'); // Nomor halaman tersimpan antarpermintaan di tes.
        $isi = $this->get('kegiatan', $query)->response()->getBody();
        preg_match_all('#class="kartu-judul"><a [^>]*>(.*?)</a>#', $isi, $cocok);

        return array_map(html_entity_decode(...), $cocok[1]);
    }

    // AC-P16.1
    public function testEnamKartuPerHalaman(): void
    {
        for ($i = 1; $i <= 8; $i++) {
            $this->buatKegiatan(['judul' => "Kegiatan {$i}", 'tanggal_mulai' => $this->jam(170 + $i)]);
        }

        $this->assertCount(6, $this->judul());
        $this->assertSame(['Kegiatan 7', 'Kegiatan 8'], $this->judul(['page' => '2']));
    }

    public function testSelesaiDanDraftDisembunyikanSecaraBawaan(): void
    {
        $this->buatKegiatan(['judul' => 'Masih Jalan']);
        $this->buatKegiatan(['judul' => 'Sudah Lewat', 'batas_daftar' => $this->jam(-9), 'tanggal_mulai' => $this->jam(-8), 'tanggal_selesai' => $this->jam(-7)]);
        $this->buatKegiatan(['judul' => 'Masih Draft', 'status' => 'draft']);

        $this->assertSame(['Masih Jalan'], $this->judul());
        $this->assertSame(['Sudah Lewat'], $this->judul(['status' => 'selesai']));
        // Meminta draft atau nilai aneh kembali ke bawaan.
        $this->assertSame(['Masih Jalan'], $this->judul(['status' => 'draft']));
        $this->assertSame(['Masih Jalan'], $this->judul(['status' => "x' OR 1=1"]));
    }

    // AC-P16.3
    public function testCariAmanDariKarakterKhusus(): void
    {
        $this->buatKegiatan(['judul' => "Diskon 100% Jum'at_an"]);
        $this->buatKegiatan(['judul' => 'Seru! Sekali', 'tanggal_mulai' => $this->jam(199)]);
        $this->assertSame(['Seru! Sekali'], $this->judul(['cari' => '!']));
        $this->buatKegiatan(['judul' => 'Seminar Biasa', 'tanggal_mulai' => $this->jam(200)]);

        foreach (['%', '_', "'", '100% jum'] as $kata) {
            $this->assertSame(["Diskon 100% Jum'at_an"], $this->judul(['cari' => $kata]), $kata);
        }

        $this->assertCount(3, $this->judul(['cari' => ['larik']]));
        $this->assertSame([], $this->judul(['cari' => '" OR 1=1 --']));
    }

    public function testSaringKategoriDanUrutan(): void
    {
        $this->buatKegiatan(['judul' => 'Bbbbb', 'kategori_id' => $this->idKategori('Lomba')]);
        $this->buatKegiatan(['judul' => 'Aaaaa', 'tanggal_mulai' => $this->jam(200)]);

        $this->assertSame(['Bbbbb', 'Aaaaa'], $this->judul());
        $this->assertSame(['Aaaaa', 'Bbbbb'], $this->judul(['urut' => 'judul']));
        $this->assertSame(['Aaaaa', 'Bbbbb'], $this->judul(['urut' => 'terbaru']));
        $this->assertSame(['Bbbbb'], $this->judul(['kategori' => (string) $this->idKategori('Lomba')]));
    }

    public function testSaringTerbukaUntukUmum(): void
    {
        $lomba = (string) $this->idKategori('Lomba');
        $this->buatKegiatan(['judul' => 'Khusus Kampus']);
        $this->buatKegiatan(['judul' => 'Umum Lomba', 'untuk_umum' => 1, 'kategori_id' => $lomba, 'tanggal_mulai' => $this->jam(200)]);
        $this->buatKegiatan(['judul' => 'Umum Lain', 'untuk_umum' => 1, 'tanggal_mulai' => $this->jam(201)]);
        $this->buatKegiatan(['judul' => 'Umum Draft', 'untuk_umum' => 1, 'status' => 'draft']);

        foreach ([null, 'pengunjung', 'mahasiswa'] as $role) {
            if ($role !== null) {
                $this->actingAs($this->buatAkun($role));
            }
            $this->assertCount(3, $this->judul());
            $this->assertSame(['Umum Lomba', 'Umum Lain'], $this->judul(['umum' => '1']));
            $this->assertSame(['Umum Lomba'], $this->judul(['umum' => '1', 'kategori' => $lomba]));
            $this->assertCount(3, $this->judul(['umum' => 'x']));
        }

        // Pindah kategori tidak melepas saringan ini.
        $this->assertStringContainsString("kategori={$lomba}&favorit=&cari=&status=berjalan&urut=terdekat&umum=1", html_entity_decode($this->get('kegiatan', ['umum' => '1'])->response()->getBody()));
    }

    // AC-P16.5 dan anggaran flyer AP-12
    public function testAnggaranGambarPadaDataContoh(): void
    {
        $this->seed(KegiatanSeeder::class);
        preg_match_all('#uploads/poster/([a-f0-9]+\.webp)#', $this->get('kegiatan')->response()->getBody(), $cocok);
        $this->assertNotEmpty($cocok[1]);

        $ukuran = static fn (string $berkas): int => filesize(config('Portal')->folderPoster . $berkas);
        $this->assertLessThanOrEqual(300 * 1024, array_sum(array_map($ukuran, $cocok[1])));

        foreach ($this->db->table('kegiatan')->where('poster_flyer IS NOT NULL')->get()->getResultArray() as $item) {
            $this->assertLessThanOrEqual(250 * 1024, $ukuran($item['poster_flyer']));
        }
    }

    // AC-P17.3
    public function testTidakAdaIsiSetelahPenutupHtml(): void
    {
        $id = $this->buatKegiatan(['deskripsi' => "Baris satu\nBaris dua"]);

        foreach (['kegiatan', "kegiatan/{$id}"] as $url) {
            $isi = preg_replace('/<!--.*?-->/s', '', $this->get($url)->response()->getBody());
            $this->assertStringEndsWith('</html>', trim($isi));
        }
        $this->get("kegiatan/{$id}")->assertSee('Baris satu<br');
    }
}
