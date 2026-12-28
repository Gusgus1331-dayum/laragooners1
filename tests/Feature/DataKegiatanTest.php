<?php

namespace Tests\Feature;

use App\Database\Migrations\LengkapiKegiatan;
use App\Database\Migrations\UbahFotoJadiPoster;
use App\Models\KegiatanModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Database;
use Tests\Support\Traits\BuatAkun;
use Tests\Support\Traits\BuatKegiatan;

/**
 * FR-P11 sampai FR-P14, FR-P33, dan AC-P35.4 bagian kategori.
 *
 * @internal
 */
final class DataKegiatanTest extends CIUnitTestCase
{
    use BuatAkun;
    use BuatKegiatan;
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace;

    // AC-P11.1 sampai AC-P11.3
    public function testIsianTidakSahDitolak(): void
    {
        $this->actingAs($this->buatAkun('admin'));

        $salah = [
            ['judul' => ''], ['judul' => 'abcd'], ['kategori_id' => ''], ['kategori_id' => '9999'],
            ['kuota' => ''], ['kuota' => '-1'], ['kuota' => '1001'], ['kuota' => '2.5'],
            ['tanggal_mulai' => ''], ['tanggal_selesai' => '2027-02-30T09:00'], ['batas_daftar' => 'besok'],
            ['tanggal_selesai' => '2027-02-10T08:59'],
            ['batas_daftar' => '2027-02-10T09:01'],
            ['buka_daftar' => 'besok'], ['buka_daftar' => '2027-02-09T00:00'], ['buka_daftar' => '2027-02-08T23:59'],
            ['status' => 'selesai'],
            ['judul' => ['larik']],
        ];

        foreach ($salah as $isian) {
            $this->kirim('kegiatan/simpan', $this->isiForm($isian))->assertSessionHas('errors');
        }

        $this->seeNumRecords(0, 'kegiatan', []);

        // Tepat di batas masih sah.
        foreach (['0', '1000'] as $kuota) {
            $this->kirim('kegiatan/simpan', $this->isiForm([
                'kuota' => $kuota, 'batas_daftar' => '2027-02-10T09:00', 'tanggal_selesai' => '2027-02-10T09:00',
            ]));
            $this->seeInDatabase('kegiatan', ['kuota' => $kuota, 'batas_daftar' => '2027-02-10 09:00:00']);
        }
    }

    public function testKegiatanUntukUmumHarusDipilih(): void
    {
        $this->actingAs($this->buatAkun('admin'));
        $this->kirim('kegiatan/simpan', $this->isiForm());
        $this->kirim('kegiatan/simpan', $this->isiForm(['untuk_umum' => '1']));
        $this->kirim('kegiatan/simpan', $this->isiForm(['untuk_umum' => '2']))->assertSessionHas('errors');
        $this->kirim('kegiatan/simpan', $this->isiForm(['untuk_umum' => '']))->assertSessionHas('errors');
        $this->seeNumRecords(1, 'kegiatan', ['untuk_umum' => 0]);
        $this->seeNumRecords(1, 'kegiatan', ['untuk_umum' => 1]);
    }

    public function testBukaDaftarDisimpanDanBolehKosong(): void
    {
        $this->actingAs($this->buatAkun('admin'));
        $this->kirim('kegiatan/simpan', $this->isiForm(['buka_daftar' => '2027-02-08T23:58']))->assertSessionHas('success');
        $this->seeInDatabase('kegiatan', ['buka_daftar' => '2027-02-08 23:58:00']);
        $id = $this->db->table('kegiatan')->get()->getRow()->id;

        $this->kirim("kegiatan/{$id}/update", $this->isiForm(['buka_daftar' => '']))->assertSessionHas('success');
        $this->seeInDatabase('kegiatan', ['id' => $id, 'buka_daftar' => null]);
    }

    // AC-P12.2: hitungan PHP dan saringan SQL harus sama di setiap kombinasi.
    public function testStatusTurunan(): void
    {
        $a = $this->buatAkun('mahasiswa', 'a@uji.test');

        // [harapan, status, batas, mulai, selesai (jam dari sekarang), kuota, buka (boleh kosong)]. Setiap kegiatan punya 1 pendaftar.
        $kasus = [
            ['dibuka', 'terbit', 1, 2, 3, 2],
            ['penuh', 'terbit', 1, 2, 3, 1],
            ['dibuka', 'terbit', 1, 2, 3, 2, -1],
            ['penuh', 'terbit', 1, 2, 3, 1, -1],
            ['segera', 'terbit', 2, 3, 4, 2, 1],
            ['segera', 'terbit', 2, 3, 4, 1, 1],
            ['draft', 'draft', 2, 3, 4, 2, 1],
            ['ditutup', 'terbit', -1, 2, 3, 2],
            ['ditutup', 'terbit', -1, 2, 3, 1],
            ['ditutup', 'terbit', -2, -1, 3, 2],
            ['selesai', 'terbit', -3, -2, -1, 2],
            ['selesai', 'terbit', -3, -2, -1, 1],
            ['draft', 'draft', 1, 2, 3, 2],
            ['draft', 'draft', -3, -2, -1, 1],
        ];
        $harapan = [];

        foreach ($kasus as $satu) {
            [$hasil, $status, $batas, $mulai, $selesai, $kuota] = $satu;
            $id = $this->buatKegiatan([
                'status' => $status, 'kuota' => $kuota, 'batas_daftar' => $this->jam($batas),
                'tanggal_mulai' => $this->jam($mulai), 'tanggal_selesai' => $this->jam($selesai),
                'buka_daftar' => isset($satu[6]) ? $this->jam($satu[6]) : null,
            ]);
            $this->daftarkan($a->id, $id);
            $harapan[$hasil][] = $id;
            $this->assertSame($hasil, model(KegiatanModel::class)->lengkap(true)->find($id)['status_turunan']);
        }

        foreach ($harapan as $status => $id) {
            $baris = model(KegiatanModel::class)->lengkap(true)->berstatus($status)->orderBy('kegiatan.id')->findAll();
            $this->assertSame($id, array_map(intval(...), array_column($baris, 'id')), $status);
        }
    }

    public function testPendaftarBatalTidakMengisiKursi(): void
    {
        $id = $this->buatKegiatan(['kuota' => 1]);
        $this->daftarkan($this->buatAkun()->id, $id, 'batal');

        $this->assertSame('dibuka', model(KegiatanModel::class)->lengkap(false)->find($id)['status_turunan']);
    }

    // AC-P12.1 dan keputusan: pemantau tidak melihat draft.
    public function testDraftHanyaTerlihatPengelola(): void
    {
        $id = $this->buatKegiatan(['judul' => 'Rahasia Panitia', 'status' => 'draft']);

        foreach ([null, 'mahasiswa', 'pemantau'] as $role) {
            if ($role !== null) {
                $this->actingAs($this->buatAkun($role));
            }

            $this->get('kegiatan')->assertDontSee('Rahasia Panitia');

            try {
                $this->get("kegiatan/{$id}");
                $this->fail('Draft seharusnya tidak ditemukan.');
            } catch (PageNotFoundException) {
                $this->addToAssertionCount(1);
            }
            auth()->logout();
        }

        $this->actingAs($this->buatAkun('admin'));
        $this->get('kegiatan')->assertSee('Rahasia Panitia');
        $this->get("kegiatan/{$id}")->assertOK();
        $this->get("kegiatan/{$id}/edit")->assertOK();
    }

    // AC-P13.2
    public function testKuotaTidakBolehDiBawahJumlahPendaftar(): void
    {
        $id = $this->buatKegiatan();
        $this->daftarkan($this->buatAkun('mahasiswa', 'a@uji.test')->id, $id);
        $this->daftarkan($this->buatAkun('mahasiswa', 'b@uji.test')->id, $id);
        $this->daftarkan($this->buatAkun('mahasiswa', 'c@uji.test')->id, $id, 'batal');
        $this->actingAs($this->buatAkun('admin'));

        $this->kirim("kegiatan/{$id}/update", $this->isiForm(['kuota' => '1']))->assertSessionHas('errors');
        $this->seeInDatabase('kegiatan', ['id' => $id, 'kuota' => 10, 'judul' => 'Kegiatan Uji']);

        $this->kirim("kegiatan/{$id}/update", $this->isiForm(['kuota' => '2']));
        $this->seeInDatabase('kegiatan', ['id' => $id, 'kuota' => 2, 'judul' => 'Kegiatan dari Form']);
    }

    // AC-P13.3
    public function testKegiatanBerpendaftarTidakBisaDihapus(): void
    {
        $id     = $this->buatKegiatan();
        $kosong = $this->buatKegiatan();
        $this->daftarkan($this->buatAkun()->id, $id, 'batal');
        $this->actingAs($this->buatAkun('admin'));

        $this->kirim("kegiatan/{$id}/hapus")->assertSessionHas('error');
        $this->seeInDatabase('kegiatan', ['id' => $id]);

        $this->kirim("kegiatan/{$kosong}/hapus")->assertSessionHas('success');
        $this->dontSeeInDatabase('kegiatan', ['id' => $kosong]);
    }

    // AC-P14.1 sampai AC-P14.3
    public function testKelolaKategori(): void
    {
        $this->actingAs($this->buatAkun('admin'));
        $this->kirim('kategori', ['nama' => 'Seminar']);
        $this->kirim('kategori', ['nama' => ' seminar '])->assertSessionHas('errors');
        $this->kirim('kategori', ['nama' => 'ab'])->assertSessionHas('errors');
        $this->kirim('kategori', ['nama' => '<b>Lomba</b>']);
        $this->seeNumRecords(2, 'kategori', []);

        $seminar = $this->idKategori('Seminar');
        $lomba   = $this->idKategori('<b>Lomba</b>');
        $this->assertStringNotContainsString('<b>Lomba', $this->get('kegiatan/tambah')->response()->getBody());

        $this->kirim("kategori/{$lomba}/update", ['nama' => 'Seminar'])->assertSessionHas('errors');
        $this->kirim("kategori/{$lomba}/update", ['nama' => 'Lomba'])->assertSessionHas('success');
        $this->kirim("kategori/{$lomba}/update", ['nama' => 'Lomba'])->assertSessionHas('success');

        $this->buatKegiatan(['kategori_id' => $seminar]);
        $this->kirim("kategori/{$seminar}/hapus")->assertSessionHas('error');
        $this->kirim("kategori/{$lomba}/hapus")->assertSessionHas('success');
        $this->seeNumRecords(1, 'kategori', ['id' => $seminar]);
    }

    // AC-P33.1
    public function testStatistikHanyaMenghitungYangTerbit(): void
    {
        $this->buatKegiatan();
        $this->buatKegiatan(['status' => 'draft', 'kategori_id' => $this->idKategori('Kategori Rahasia')]);

        $this->assertEquals([['kategori' => 'Uji', 'total' => 1]], model(KegiatanModel::class)->ringkasanKategori());
        $this->get('kegiatan/statistik')->assertDontSee('Kategori Rahasia');
    }

    // AC-P35.4
    public function testKategoriLamaDipindahkanTanpaKehilanganBaris(): void
    {
        (new UbahFotoJadiPoster(Database::forge('tests')))->down();
        $migrasi = new LengkapiKegiatan(Database::forge('tests'));
        $migrasi->down();
        $this->db->resetDataCache();
        $this->db->table('kegiatan')->insertBatch([
            ['id' => 4, 'judul' => 'Satu', 'kategori' => 'Teknologi', 'kuota' => 1, 'foto' => 'a.png'],
            ['id' => 5, 'judul' => 'Dua', 'kategori' => ' teknologi ', 'kuota' => 2, 'foto' => null],
            ['id' => 9, 'judul' => 'Tiga', 'kategori' => '', 'kuota' => 3, 'foto' => null],
        ]);
        $migrasi->up();
        (new UbahFotoJadiPoster(Database::forge('tests')))->up();

        $baris = $this->db->table('kegiatan')->select('kegiatan.id, kategori.nama, status, poster_flyer')
            ->join('kategori', 'kategori.id = kategori_id')->orderBy('kegiatan.id')->get()->getResultArray();

        $this->assertEquals([[4, 'draft', 'a.png'], [5, 'draft', null], [9, 'draft', null]], array_map(static fn ($b) => [$b['id'], $b['status'], $b['poster_flyer']], $baris));
        $this->assertSame($baris[0]['nama'], $baris[1]['nama']);
        $this->assertSame('Lainnya', $baris[2]['nama']);
        $this->seeNumRecords(2, 'kategori', []);

        // Halaman tetap terbuka walau kegiatan lama belum punya tanggal.
        $this->actingAs($this->buatAkun('admin'));
        $this->get('kegiatan')->assertOK();
        $this->get('kegiatan/4')->assertOK();
        $this->get('kegiatan/4/edit')->assertOK();
    }
}
