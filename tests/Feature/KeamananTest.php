<?php

namespace Tests\Feature;

use App\Libraries\LoginThrottle;
use App\Models\SertifikatModel;
use CodeIgniter\Debug\ExceptionHandler;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use RuntimeException;
use Tests\Support\Traits\BuatAkun;
use Tests\Support\Traits\BuatKegiatan;

/**
 * Perbaikan dari pemeriksaan keamanan v2.0, ditambah halaman baru yang ikut di versi itu.
 *
 * @internal
 */
final class KeamananTest extends CIUnitTestCase
{
    use BuatAkun;
    use BuatKegiatan;
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace;

    public function testSetiapHalamanMembawaHeaderPengaman(): void
    {
        $hasil = $this->get('login');
        $hasil->assertHeader('X-Content-Type-Options', 'nosniff');
        $hasil->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $csp = $hasil->response()->getHeaderLine('Content-Security-Policy');

        $this->assertStringContainsString("frame-ancestors 'none'", $csp);
        $this->assertStringContainsString("object-src 'none'", $csp);
        $this->assertStringNotContainsString('script-src', $csp);
        $this->assertDoesNotMatchRegularExpression("/default-src[^;]*unsafe/", $csp);
    }

    // CSP menolak skrip di dalam halaman, jadi halaman tidak boleh bergantung padanya.
    public function testHalamanTidakMemakaiSkripSisipan(): void
    {
        $this->buatKegiatan();
        $this->actingAs($this->buatAkun('admin'));

        foreach (['dashboard', 'kegiatan', 'kegiatan/tambah', 'profil', 'profil/keamanan', 'kegiatan/statistik', 'foto-kampus'] as $url) {
            $isi = $this->get($url)->response()->getBody();
            $this->assertDoesNotMatchRegularExpression('/<script(?![^>]*\ssrc=)/', $isi, $url);
            $this->assertDoesNotMatchRegularExpression('/\son(click|load|error|change|submit|input)=/', $isi, $url);
        }
    }

    // Toolbar menyimpan isi POST dan sesi semua orang, termasuk kata sandi.
    public function testToolbarTidakAktif(): void
    {
        $filter = config('Filters');
        $this->assertNotContains('toolbar', $filter->required['after']);
        $this->assertNotContains('toolbar', $filter->globals['after']);
    }

    public function testHalamanGalatTidakMembocorkanEnv(): void
    {
        $rahasia = bin2hex(random_bytes(12)); // acak, karena halaman galat ikut menampilkan potongan kode tes ini
        $_SERVER['database.default.password'] = $rahasia;
        $_ENV['database.default.password']    = $rahasia;

        try {
            http_response_code(500); // di CLI belum ada status, padahal halaman galat membacanya
            ob_start();
            $penangan = new ExceptionHandler(config('Exceptions'));
            self::getPrivateMethodInvoker($penangan, 'render')(new RuntimeException('uji'), 500, APPPATH . 'Views/errors/html/error_exception.php');
            $isi = (string) ob_get_clean();
        } finally {
            unset($_SERVER['database.default.password'], $_ENV['database.default.password']);
        }

        $this->assertStringContainsString('RuntimeException', $isi);
        $this->assertStringNotContainsString($rahasia, $isi);
    }

    public function testGantiKataSandiMengeluarkanPerangkatLain(): void
    {
        $user = $this->buatAkun('admin');
        $this->actingAs($user);
        $this->get('dashboard')->assertOK();
        $perangkatLain = $_SESSION;

        $this->kirim('profil/password', ['lama' => 'Rahasia123', 'password' => 'SandiBaru77', 'konfirmasi' => 'SandiBaru77'])->assertSessionHas('success');
        $this->get('dashboard')->assertOK();

        $this->setUpBuatAkun();
        $this->withSession($perangkatLain)->get('dashboard')->assertRedirectTo(site_url('login'));
        $this->assertFalse(auth()->loggedIn());
    }

    public function testMenebakKataSandiDariProfilDibatasi(): void
    {
        $user = $this->buatAkun('mahasiswa');
        $this->actingAs($user);

        for ($i = 0; $i < 5; $i++) {
            $this->kirim('profil/password', ['lama' => "Salah{$i}xyz", 'password' => 'SandiBaru77', 'konfirmasi' => 'SandiBaru77'])->assertSessionHas('errors');
        }
        $this->assertTrue((new LoginThrottle())->loginDitolak($user->email, service('request')->getIPAddress()));

        // Terkunci: kata sandi yang benar pun ditolak dulu.
        $this->kirim('profil/password', ['lama' => 'Rahasia123', 'password' => 'SandiBaru77', 'konfirmasi' => 'SandiBaru77'])->assertSessionHas('errors');
        $this->kirim('profil/email', ['sandi' => 'Rahasia123', 'email' => 'baru@uji.test'])->assertSessionHas('errors');
        $this->seeInDatabase('auth_identities', ['user_id' => $user->id, 'secret' => $user->email]);
    }

    public function testHalamanProfilTerpisahDanSesuaiRole(): void
    {
        foreach (['profil', 'profil/keamanan', 'profil/ubah-data'] as $url) {
            $this->get($url)->assertRedirectTo(site_url('login'));
        }

        foreach (['mahasiswa' => 200, 'pengunjung' => 200, 'admin' => 403, 'pemantau' => 403, 'superadmin' => 403] as $role => $status) {
            $this->setUpBuatAkun();
            $this->actingAs($this->buatAkun($role));
            $this->assertStringNotContainsString('name="lama"', $this->get('profil')->response()->getBody());
            $this->assertStringContainsString('name="lama"', $this->get('profil/keamanan')->response()->getBody());
            $this->assertSame($status, $this->get('profil/ubah-data')->response()->getStatusCode(), $role);
        }
    }

    public function testKegiatanTanpaSertifikatTidakMemberiSertifikat(): void
    {
        $siswa = $this->buatAkun('mahasiswa');
        $id    = $this->buatKegiatanSelesai(['bersertifikat' => 0]);
        $satu  = $this->daftarkan($siswa->id, $id);
        $this->db->table('pendaftaran')->where('id', $satu)->update(['hadir' => 1]);
        $this->actingAs($siswa);

        $this->assertNull(model(SertifikatModel::class)->ambil($satu, $siswa->id));
        $this->assertStringNotContainsString("sertifikat/{$satu}", $this->get('kegiatan-saya', ['bagian' => 'riwayat'])->response()->getBody());
        $this->assertStringNotContainsString("sertifikat/{$satu}", $this->get("kegiatan/{$id}")->response()->getBody());

        $this->expectException(PageNotFoundException::class);
        $this->get("sertifikat/{$satu}");
    }

    public function testFormMenyimpanPilihanSertifikat(): void
    {
        $this->actingAs($this->buatAkun('admin'));

        foreach (['1', '0'] as $pilihan) {
            $this->kirim('kegiatan/simpan', $this->isiForm(['judul' => "Pilih {$pilihan}", 'bersertifikat' => $pilihan]));
            $this->seeInDatabase('kegiatan', ['judul' => "Pilih {$pilihan}", 'bersertifikat' => $pilihan]);
        }
        $this->kirim('kegiatan/simpan', $this->isiForm(['judul' => 'Pilih aneh', 'bersertifikat' => '9']))->assertSessionHas('errors');
        $this->dontSeeInDatabase('kegiatan', ['judul' => 'Pilih aneh']);
    }

    public function testHalamanMasukMenampilkanKegiatanYangMasihDibuka(): void
    {
        $this->buatKegiatan(['judul' => 'Masih <b>Dibuka</b>']);
        $this->buatKegiatan(['judul' => 'Masih Draft', 'status' => 'draft']);
        $this->buatKegiatan(['judul' => 'Sudah Tutup', 'batas_daftar' => $this->jam(-1)]);

        foreach (['login', 'daftar'] as $url) {
            $isi = $this->get($url)->response()->getBody();
            $this->assertStringContainsString('Masih &lt;b&gt;Dibuka', $isi);
            $this->assertStringNotContainsString('Masih Draft', $isi);
            $this->assertStringNotContainsString('Sudah Tutup', $isi);
        }
    }

    public function testTeksPanjangDipotongTanpaKehilanganIsiDanTetapAman(): void
    {
        helper('portal');
        $this->assertStringNotContainsString('<details', teks_panjang('Pendek <script>'));
        $this->assertStringNotContainsString('<script>', teks_panjang('Pendek <script>'));

        $teks = trim(str_repeat('kata<i> ', 200));
        $isi  = teks_panjang($teks);
        $this->assertStringContainsString('Baca selengkapnya', $isi);
        $this->assertStringNotContainsString('<i>', $isi);
        $this->assertSame(200, substr_count($isi, 'kata&lt;i&gt;'));
    }
}
