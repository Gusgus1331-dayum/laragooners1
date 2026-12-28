<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use RuntimeException;

/**
 * Laptop yang tabel kegiatannya sudah ditambah kolom manual tetap bisa naik ke versi baru tanpa kehilangan isi.
 *
 * @internal
 */
final class MigrasiKolomManualTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $namespace;

    private const URUTAN = ['125000_AmankanKolomManual', '130000_LengkapiKegiatan', '140000_UbahFotoJadiPoster', '150000_CreateFavorit', '160000_SalinKolomManual', '170000_CreateSertifikat', '180000_CreateIsiAcara'];

    private function jalankan(string $arah, array $urutan): void
    {
        foreach ($urutan as $berkas) {
            require_once APPPATH . "Database/Migrations/2026-12-28-{$berkas}.php";
            $kelas = 'App\Database\Migrations\\' . substr($berkas, 7);
            (new $kelas())->{$arah}();
        }
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->jalankan('down', array_reverse(self::URUTAN));
    }

    protected function tearDown(): void
    {
        $this->db->resetDataCache();

        // Tes yang menghentikan migrasi meninggalkan tabel tiruan.
        if (! $this->db->fieldExists('kategori_id', 'kegiatan')) {
            $this->db->query('DROP TABLE pendaftaran');
            $this->db->resetDataCache();
            $this->jalankan('up', self::URUTAN);
        }
        parent::tearDown();
    }

    public function testIsiKolomManualTidakHilang(): void
    {
        $this->db->query("ALTER TABLE kegiatan ADD lokasi VARCHAR(255) NOT NULL, ADD status ENUM('aktif','batal') NOT NULL DEFAULT 'aktif'");
        $this->db->table('kegiatan')->insert(['judul' => 'Lama', 'kategori' => 'Seminar', 'kuota' => 10, 'lokasi' => 'Aula Utama']);

        $this->jalankan('up', self::URUTAN);

        $baris = $this->db->table('kegiatan')->get()->getRowArray();
        $this->assertSame(['Aula Utama', 'Aula Utama', 'draft', 'aktif'], [$baris['lokasi'], $baris['lokasi_lama'], $baris['status'], $baris['status_lama']]);

        // Kegiatan baru bisa disimpan tanpa menyentuh kolom lama.
        $this->assertTrue($this->db->table('kegiatan')->insert(['judul' => 'Baru', 'kategori_id' => $baris['kategori_id'], 'kuota' => 5]));
    }

    public function testTabelPendaftaranManualMenghentikanMigrasiSebelumMengubahApaPun(): void
    {
        $this->db->query('CREATE TABLE pendaftaran (id INT)');
        $this->db->query('ALTER TABLE kegiatan ADD lokasi VARCHAR(50) NULL');

        try {
            $this->jalankan('up', ['125000_AmankanKolomManual']);
            $this->fail('Migrasi seharusnya berhenti.');
        } catch (RuntimeException) {
            $this->db->resetDataCache();
            $this->assertTrue($this->db->fieldExists('lokasi', 'kegiatan'));
            $this->assertFalse($this->db->fieldExists('lokasi_lama', 'kegiatan'));
        }
    }
}
