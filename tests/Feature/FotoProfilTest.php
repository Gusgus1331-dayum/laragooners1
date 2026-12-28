<?php

namespace Tests\Feature;

use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\Traits\BuatAkun;
use Tests\Support\Traits\BuatKegiatan;
use Tests\Support\Traits\UnggahGambar;

/**
 * Foto profil: FR-P01, FR-P09, FR-P10, NFR-P10.
 *
 * @internal
 */
final class FotoProfilTest extends CIUnitTestCase
{
    use BuatAkun;
    use BuatKegiatan;
    use DatabaseTestTrait;
    use FeatureTestTrait;
    use UnggahGambar;

    protected $namespace;

    private const DAFTAR = [
        'jenis' => 'pengunjung', 'nama' => 'Tamu Uji', 'asal' => 'SMA Uji', 'email' => 'tamu@uji.test', 'password' => 'Rahasia123', 'konfirmasi' => 'Rahasia123',
    ];

    private function pasang(string $berkas, int $galat = UPLOAD_ERR_OK): void
    {
        service('superglobals')->setFilesArray(['foto' => ['name' => basename($berkas), 'type' => 'image/jpeg', 'tmp_name' => $berkas, 'error' => $galat, 'size' => $galat === UPLOAD_ERR_OK ? filesize($berkas) : 0]]);
    }

    private function berkas(): array
    {
        return array_map(basename(...), glob(config('Portal')->folderProfil . '*'));
    }

    private function foto(int $id): ?string
    {
        return model(UserModel::class)->findById($id)->foto;
    }

    public function testSemuaRoleBisaMenggantiDanMenghapusFotonya(): void
    {
        foreach (['mahasiswa', 'pengunjung', 'admin', 'superadmin', 'pemantau'] as $role) {
            $id = $this->buatAkun($role)->id;
            $this->actingAs(model(UserModel::class)->findById($id));

            $this->pasang($this->gambar('satu.jpg', 1000, 1200));
            $this->kirim('profil/foto', ['id' => 99])->assertSessionHas('success');
            $satu = $this->foto($id);
            $this->assertSame([$satu], $this->berkas());
            $this->assertSame([400, 480], array_slice(getimagesize(config('Portal')->folderProfil . $satu), 0, 2));

            $this->pasang($this->gambar('dua.png', 300, 300));
            $this->kirim('profil/foto');
            $this->assertNotSame($satu, $this->foto($id));
            $this->assertSame([$this->foto($id)], $this->berkas());
            $this->assertStringContainsString("foto-profil/{$id}?v=", $this->get('profil')->response()->getBody());

            $this->kirim('profil/foto/hapus')->assertSessionHas('success');
            $this->assertNull($this->foto($id));
            $this->assertSame([], $this->berkas());
            auth()->logout();
        }
    }

    public function testFotoHanyaTerlihatPemilikDanPengelola(): void
    {
        $siswa = $this->buatAkun('mahasiswa');
        copy($this->gambar('a.jpg', 50, 50), config('Portal')->folderProfil . 'a.jpg');
        $this->db->table('akun')->where('id', $siswa->id)->update(['foto' => 'a.jpg']);
        $url = "foto-profil/{$siswa->id}";
        $this->get($url)->assertRedirectTo(site_url('login'));
        $this->kirim('profil/foto')->assertRedirectTo(site_url('login'));
        $this->kirim('profil/foto/hapus')->assertRedirectTo(site_url('login'));

        foreach ([$siswa, $this->buatAkun('admin'), $this->buatAkun('superadmin')] as $user) {
            $this->actingAs($user);
            $this->get($url)->assertHeader('Content-Type', 'image/jpeg');
            auth()->logout();
        }

        $this->actingAs($this->buatAkun('admin', 'admin2@uji.test'));
        foreach (['mahasiswa', "mahasiswa/{$siswa->id}"] as $halaman) {
            $this->assertStringContainsString($url . '?v=', $this->get($halaman)->response()->getBody());
        }
        auth()->logout();

        foreach ([$this->buatAkun('mahasiswa', 'lain@uji.test'), $this->buatAkun('pengunjung'), $this->buatAkun('pemantau')] as $user) {
            $this->actingAs($user);

            try {
                $this->get($url);
                $this->fail('Foto orang lain seharusnya tidak ditemukan.');
            } catch (PageNotFoundException) {
                auth()->logout();
            }
        }
    }

    public function testBerkasSalahDitolak(): void
    {
        $user = $this->buatAkun('mahasiswa');
        $this->actingAs($user);
        file_put_contents($this->sementara . '/palsu.jpg', '<?php echo 1;');

        $this->pasang($this->sementara . '/palsu.jpg');
        $this->kirim('profil/foto')->assertSessionHas('errors');
        $this->pasang('besar.jpg', UPLOAD_ERR_INI_SIZE);
        $this->kirim('profil/foto')->assertSessionHas('errors');
        auth()->logout();

        $this->pasang($this->sementara . '/palsu.jpg');
        $this->kirim('daftar', self::DAFTAR)->assertSessionHas('errors');
        $this->assertSame([], $this->berkas());
        $this->seeNumRecords(1, 'akun', []);
    }

    public function testDaftarAkunDenganAtauTanpaFoto(): void
    {
        $this->pasang('', UPLOAD_ERR_NO_FILE);
        $this->kirim('daftar', ['foto' => '../x.jpg'] + self::DAFTAR)->assertRedirectTo(site_url('login'));
        $this->seeInDatabase('akun', ['nama' => 'Tamu Uji', 'foto' => null]);

        $this->pasang($this->gambar('a.jpg', 600, 600));
        $this->kirim('daftar', ['email' => 'dua@uji.test', 'nama' => 'Dengan Foto'] + self::DAFTAR)->assertRedirectTo(site_url('login'));
        $this->seeInDatabase('akun', ['nama' => 'Dengan Foto', 'foto' => $this->berkas()[0]]);
    }
}
