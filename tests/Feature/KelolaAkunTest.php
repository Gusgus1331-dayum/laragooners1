<?php

namespace Tests\Feature;

use App\Models\KegiatanModel;
use App\Models\PengajuanDataModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\I18n\Time;
use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Shield\Models\RememberModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\Traits\BuatAkun;
use Tests\Support\Traits\BuatKegiatan;

/**
 * FR-P08, FR-P09, FR-P10, dan FR-P22.
 *
 * @internal
 */
final class KelolaAkunTest extends CIUnitTestCase
{
    use BuatAkun;
    use BuatKegiatan;
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace;

    private function masukSebagai(string $role): User
    {
        $user = $this->buatAkun($role);
        $this->actingAs($user);

        return $user;
    }

    private function cobaMasuk(string $email, string $sandi): bool
    {
        auth()->logout();
        $this->kirim('login', ['email' => $email, 'password' => $sandi]);

        return auth()->loggedIn();
    }

    // AC-P08.2, AC-P08.6
    public function testAkunStafBaruWajibGantiKataSandi(): void
    {
        foreach (['admin', 'pemantau'] as $role) {
            $this->setUpBuatAkun();
            $sandi = 'Sementara1';
            $super = $this->buatAkun('superadmin', "super-{$role}@uji.test");
            $this->actingAs($super);
            $this->kirim('akun-staf', ['nama' => 'Staf Baru', 'email' => "BARU-{$role}@uji.test", 'role' => $role, 'password' => $sandi, 'konfirmasi' => $sandi])->assertSessionHas('success');
            $this->assertStringNotContainsString($sandi, serialize($_SESSION));

            $this->assertTrue($this->cobaMasuk("baru-{$role}@uji.test", $sandi));
            $this->assertSame($role, peran());
            $this->get('dashboard')->assertRedirectTo(site_url('profil/keamanan'));
            $this->get('kegiatan')->assertRedirectTo(site_url('profil/keamanan'));
            $this->get('profil/keamanan')->assertSee('Ganti kata sandi dulu');

            $this->kirim('profil/password', ['lama' => $sandi, 'password' => $sandi, 'konfirmasi' => $sandi])->assertSessionHas('errors');
            $this->get('dashboard')->assertRedirectTo(site_url('profil/keamanan'));

            $this->kirim('profil/password', ['lama' => $sandi, 'password' => 'SandiBaru77', 'konfirmasi' => 'SandiBaru77'])->assertSessionHas('success');
            $this->get('dashboard')->assertOK();
        }
    }

    public function testAkunStafDitolakJikaIsianSalah(): void
    {
        $this->masukSebagai('superadmin');

        foreach ([['role' => 'superadmin'], ['role' => 'mahasiswa'], ['email' => 'superadmin@uji.test'], ['email' => 'bukan-email'], ['nama' => ' '], ['password' => ''], ['password' => 'pendek1', 'konfirmasi' => 'pendek1'], ['password' => 'hanyahuruf', 'konfirmasi' => 'hanyahuruf'], ['konfirmasi' => 'Berbeda123']] as $ubah) {
            $this->kirim('akun-staf', $ubah + ['nama' => 'Staf', 'email' => 'staf@uji.test', 'role' => 'admin', 'password' => 'Rahasia123', 'konfirmasi' => 'Rahasia123'])->assertSessionHas('errors');
            $this->assertStringNotContainsString('Rahasia123', serialize($_SESSION));
        }
        $this->seeNumRecords(1, 'akun', []);
    }

    // AC-P08.3
    public function testAkunNonaktifTidakBisaMasukSampaiDiaktifkan(): void
    {
        $admin = $this->buatAkun('admin');
        $super = $this->masukSebagai('superadmin');

        $this->kirim("akun-staf/{$admin->id}/status")->assertSessionHas('success');
        $this->assertFalse($this->cobaMasuk('admin@uji.test', 'Rahasia123'));

        $this->actingAs($super);
        $this->kirim("akun-staf/{$admin->id}/status")->assertSessionHas('success');
        $this->assertTrue($this->cobaMasuk('admin@uji.test', 'Rahasia123'));
    }

    // AC-P08.4, AC-P08.5
    public function testSuperadminTerakhirDanDiriSendiriDilindungi(): void
    {
        $lain  = $this->buatAkun('superadmin', 'lain@uji.test');
        $super = $this->masukSebagai('superadmin');
        $model = model(UserModel::class);

        $this->kirim("akun-staf/{$super->id}/status")->assertSessionHas('error');
        $this->seeInDatabase('akun', ['id' => $super->id, 'active' => 1]);

        $this->kirim("akun-staf/{$lain->id}/status")->assertSessionHas('success');
        $this->seeInDatabase('akun', ['id' => $lain->id, 'active' => 0]);

        // Superadmin lain yang sesinya masih terbuka tidak bisa menonaktifkan yang terakhir.
        $this->assertNotNull($model->ubahAktif($super->id, false, $lain->id));
        $this->seeInDatabase('akun', ['id' => $super->id, 'active' => 1]);
    }

    // AC-P09.1, AC-P09.2
    public function testResetKataSandiMahasiswa(): void
    {
        $siswa = $this->buatAkun('mahasiswa');
        model(RememberModel::class)->rememberUser($siswa, 'pilih', 'hash', Time::now()->addDays(7)->toDateTimeString());
        $admin = $this->masukSebagai('admin');

        $this->kirim("mahasiswa/{$siswa->id}/reset-password")->assertRedirectTo(site_url('mahasiswa'));
        $sandi = session('sandi')['sandi'];

        $this->assertMatchesRegularExpression('/^(?=.*[A-Za-z])(?=.*[0-9]).{12}$/', $sandi);
        $this->seeInDatabase('auth_identities', ['user_id' => $siswa->id, 'force_reset' => 1]);
        $this->seeInDatabase('log_aktivitas', ['user_id' => $admin->id, 'aksi' => 'reset kata sandi', 'target' => 'akun ' . $siswa->id]);
        $this->seeNumRecords(0, 'auth_remember_tokens', ['user_id' => $siswa->id]);

        $this->assertFalse($this->cobaMasuk('mahasiswa@uji.test', 'Rahasia123'));
        $this->assertTrue($this->cobaMasuk('mahasiswa@uji.test', $sandi));
        $this->get('kegiatan-saya')->assertRedirectTo(site_url('profil/keamanan'));
    }

    public function testAdminTidakBisaMenyentuhStafLewatRuteMahasiswa(): void
    {
        $super = $this->buatAkun('superadmin');
        $this->masukSebagai('admin');

        foreach (['reset-password', 'status'] as $aksi) {
            try {
                $this->kirim("mahasiswa/{$super->id}/{$aksi}");
                $this->fail('Akun staf seharusnya tidak ditemukan.');
            } catch (PageNotFoundException) {
                $this->seeInDatabase('akun', ['id' => $super->id, 'active' => 1]);
            }
        }
        $this->seeInDatabase('auth_identities', ['user_id' => $super->id, 'force_reset' => 0]);
    }

    public function testCariPesertaTidakMenampilkanStaf(): void
    {
        $siswa = $this->buatAkun('mahasiswa');
        $this->db->table('akun')->where('id', $siswa->id)->update(['nim' => 'C2024000001', 'nama' => '<i>Rina</i>']);
        $this->masukSebagai('admin');

        $isi = $this->get('mahasiswa', ['cari' => '2024'])->response()->getBody();
        $this->assertStringContainsString('&lt;i&gt;Rina', $isi);
        $this->assertStringNotContainsString('admin@uji.test', $isi);
        $this->get('mahasiswa', ['cari' => '%'])->assertSee('Peserta tidak ditemukan');
    }

    // AC-P10.1
    public function testGantiKataSandiButuhYangLama(): void
    {
        $this->masukSebagai('mahasiswa');

        $this->kirim('profil/password', ['lama' => 'Salah12345', 'password' => 'SandiBaru77', 'konfirmasi' => 'SandiBaru77'])->assertSessionHas('errors');
        $this->assertTrue($this->cobaMasuk('mahasiswa@uji.test', 'Rahasia123'));

        $this->kirim('profil/password', ['lama' => 'Rahasia123', 'password' => 'SandiBaru77', 'konfirmasi' => 'SandiBaru77'])->assertSessionHas('success');
        $this->assertFalse($this->cobaMasuk('mahasiswa@uji.test', 'Rahasia123'));
        $this->assertTrue($this->cobaMasuk('mahasiswa@uji.test', 'SandiBaru77'));
    }

    // AC-P10.2
    public function testProfilPesertaTidakMengubahDataTerkunci(): void
    {
        $user = $this->masukSebagai('mahasiswa');
        $this->db->table('akun')->where('id', $user->id)->update(['nim' => 'C2024000001', 'prodi' => 'TI']);

        $this->kirim('profil', ['telepon' => 'abc'])->assertSessionHas('errors');
        $this->kirim('profil', ['nama' => 'Nama Baru', 'prodi' => 'MI', 'telepon' => '0812-3456 7890', 'asal' => 'X', 'nim' => 'X9999999999', 'email' => 'x@uji.test', 'active' => 0, 'id' => 99])->assertSessionHas('success');

        $this->seeInDatabase('akun', ['id' => $user->id, 'nama' => 'Mahasiswa Uji', 'nim' => 'C2024000001', 'prodi' => 'TI', 'telepon' => '081234567890', 'asal' => null, 'active' => 1]);
        $this->seeInDatabase('auth_identities', ['user_id' => $user->id, 'secret' => 'mahasiswa@uji.test']);
    }

    public function testProfilPengunjungBerisiAsalTanpaProdi(): void
    {
        $user = $this->masukSebagai('pengunjung');

        foreach ([['asal' => ''], ['asal' => 'SMA Uji', 'telepon' => 'abc'], ['asal' => 'SMA Uji', 'telepon' => '123']] as $salah) {
            $this->kirim('profil', $salah)->assertSessionHas('errors');
        }

        $this->kirim('profil', ['nama' => 'Tamu', 'asal' => 'SMA Uji', 'telepon' => '', 'prodi' => 'TI'])->assertSessionHas('success');
        $this->seeInDatabase('akun', ['id' => $user->id, 'nama' => 'Pengunjung Uji', 'asal' => 'SMA Uji', 'telepon' => null, 'prodi' => null]);
        $this->assertStringNotContainsString('name="prodi"', $this->get('profil')->response()->getBody());
    }

    public function testStafTetapBisaMengubahNamanya(): void
    {
        $user = $this->masukSebagai('admin');
        $this->kirim('profil', ['nama' => 'Admin Baru'])->assertSessionHas('success');
        $this->seeInDatabase('akun', ['id' => $user->id, 'nama' => 'Admin Baru']);
    }

    public function testGantiEmailButuhKataSandi(): void
    {
        $this->buatAkun('pengunjung', 'lain@uji.test');
        $user = $this->masukSebagai('mahasiswa');

        foreach ([['baru@uji.test', 'Salah12345'], ['lain@uji.test', 'Rahasia123'], ['bukan-email', 'Rahasia123']] as [$email, $sandi]) {
            $this->kirim('profil/email', ['email' => $email, 'sandi' => $sandi])->assertSessionHas('errors');
        }
        $this->seeInDatabase('auth_identities', ['user_id' => $user->id, 'secret' => 'mahasiswa@uji.test']);

        $this->kirim('profil/email', ['email' => ' Baru@Uji.test ', 'sandi' => 'Rahasia123'])->assertSessionHas('success');
        $this->seeInDatabase('log_aktivitas', ['user_id' => $user->id, 'aksi' => 'ganti email']);
        $this->assertFalse($this->cobaMasuk('mahasiswa@uji.test', 'Rahasia123'));
        $this->assertTrue($this->cobaMasuk('baru@uji.test', 'Rahasia123'));
    }

    private function ajuan(int $userId): array
    {
        return $this->db->table('pengajuan_data')->where('user_id', $userId)->get()->getRowArray() ?? [];
    }

    public function testUbahDataBaruBerlakuSetelahDisetujui(): void
    {
        $siswa = $this->masukSebagai('mahasiswa');
        $this->db->table('akun')->where('id', $siswa->id)->update(['nim' => 'C2024000001', 'prodi' => 'TI']);
        $lama = ['nama' => 'Mahasiswa Uji', 'nim' => 'C2024000001', 'prodi' => 'TI', 'alasan' => 'Salah ketik'];
        $baru = ['nama' => '<b>Budi</b>', 'nim' => 'c2024000009', 'prodi' => 'SI'] + $lama;

        foreach ([$lama, ['alasan' => ''] + $baru, ['nim' => '12'] + $baru, ['prodi' => 'XX'] + $baru, ['nama' => ' '] + $baru] as $salah) {
            $this->kirim('profil/pengajuan', $salah)->assertSessionHas('errors');
        }
        $this->seeNumRecords(0, 'pengajuan_data', []);

        $this->kirim('profil/pengajuan', $baru + ['status' => 'disetujui', 'user_id' => 99])->assertSessionHas('success');
        $id = $this->ajuan($siswa->id)['id'];
        $this->seeInDatabase('akun', ['id' => $siswa->id, 'nama' => 'Mahasiswa Uji', 'nim' => 'C2024000001', 'prodi' => 'TI']);

        // Isi yang sedang diperiksa admin tidak bisa ditimpa, dan peserta tidak bisa menyetujui sendiri.
        $this->kirim('profil/pengajuan', ['nama' => 'Lain'] + $baru)->assertSessionHas('errors');
        $this->kirim("pengajuan-data/{$id}/setujui")->assertStatus(403);
        $this->seeInDatabase('pengajuan_data', ['id' => $id, 'status' => 'menunggu', 'nama' => '<b>Budi</b>', 'nim' => 'C2024000009']);
        auth()->logout();

        $admin = $this->masukSebagai('admin');
        foreach (['dashboard', 'mahasiswa'] as $url) {
            $this->assertStringContainsString(site_url("mahasiswa/{$siswa->id}"), $this->get($url)->response()->getBody());
        }
        $isi = $this->get("mahasiswa/{$siswa->id}")->response()->getBody();
        $this->assertStringContainsString('&lt;b&gt;Budi', $isi);
        $this->assertStringNotContainsString('<b>Budi', $isi);

        $this->kirim("pengajuan-data/{$id}/setujui")->assertSessionHas('success');
        $this->seeInDatabase('akun', ['id' => $siswa->id, 'nama' => '<b>Budi</b>', 'nim' => 'C2024000009', 'prodi' => 'SI', 'active' => 1]);
        $this->seeInDatabase('log_aktivitas', ['user_id' => $admin->id, 'aksi' => 'setujui ubah data', 'target' => 'akun ' . $siswa->id]);
        $this->kirim("pengajuan-data/{$id}/tolak", ['catatan' => 'x'])->assertSessionHas('error');
        $this->assertTrue($this->cobaMasuk('C2024000009', 'Rahasia123'));
    }

    public function testUbahDataDitolakAtauDibatalkanTidakMengubahAkun(): void
    {
        $tamu = $this->masukSebagai('pengunjung');
        $isi  = ['nama' => 'Tamu Baru', 'nim' => 'C2024000001', 'prodi' => 'TI', 'alasan' => 'Salah ketik'];
        $this->kirim('profil/pengajuan', $isi)->assertSessionHas('success');
        $satu = $this->ajuan($tamu->id);
        $this->assertSame([null, null], [$satu['nim'], $satu['prodi']]);

        // Pengajuan baru mendapat nomor lain, jadi persetujuan untuk nomor lama tidak berlaku.
        $this->kirim('profil/pengajuan/batal')->assertSessionHas('success');
        $this->kirim('profil/pengajuan', ['nama' => 'Tamu Kedua'] + $isi)->assertSessionHas('success');
        $dua = $this->ajuan($tamu->id);
        $this->assertNotSame($satu['id'], $dua['id']);
        $this->assertNotNull(model(PengajuanDataModel::class)->setujui((int) $satu['id']));
        auth()->logout();

        $this->masukSebagai('admin');
        $this->kirim("pengajuan-data/{$dua['id']}/tolak", ['catatan' => ' '])->assertSessionHas('errors');
        $this->kirim("pengajuan-data/{$dua['id']}/tolak", ['catatan' => 'Nama tidak cocok'])->assertSessionHas('success');
        $this->kirim("pengajuan-data/{$dua['id']}/setujui")->assertSessionHas('error');
        $this->seeInDatabase('akun', ['id' => $tamu->id, 'nama' => 'Pengunjung Uji', 'nim' => null]);
        auth()->logout();

        $this->actingAs($tamu);
        $this->get('profil')->assertSee('Nama tidak cocok');
        $this->kirim('profil/pengajuan', $isi)->assertSessionHas('success');
        $this->seeNumRecords(1, 'pengajuan_data', ['user_id' => $tamu->id]);
    }

    public function testNimYangSudahDipakaiTidakBisaDiajukanAtauDisetujui(): void
    {
        $lain  = $this->buatAkun('mahasiswa', 'lain@uji.test')->id;
        $siswa = $this->masukSebagai('mahasiswa');
        $isi   = ['nama' => 'Mahasiswa Uji', 'nim' => 'C2024000002', 'prodi' => 'TI', 'alasan' => 'Belum diisi'];

        $this->db->table('akun')->where('id', $lain)->update(['nim' => 'C2024000002']);
        $this->kirim('profil/pengajuan', $isi)->assertSessionHas('errors');

        // NIM baru dipakai akun lain setelah pengajuan dikirim.
        $this->kirim('profil/pengajuan', ['nim' => 'C2024000003'] + $isi)->assertSessionHas('success');
        $this->db->table('akun')->where('id', $lain)->update(['nim' => 'C2024000003']);
        auth()->logout();
        $this->masukSebagai('admin');
        $this->kirim('pengajuan-data/' . $this->ajuan($siswa->id)['id'] . '/setujui')->assertSessionHas('error');
        $this->seeInDatabase('akun', ['id' => $siswa->id, 'nim' => null]);
        $this->seeInDatabase('pengajuan_data', ['user_id' => $siswa->id, 'status' => 'menunggu']);
    }

    public function testAdminMengelolaPengunjungDanMencariLewatEmail(): void
    {
        $tamu = $this->buatAkun('pengunjung', 'tamu@luar.test');
        $this->masukSebagai('admin');

        $this->get('mahasiswa', ['cari' => 'tamu@luar'])->assertSee('Pengunjung Uji');
        $this->get("mahasiswa/{$tamu->id}")->assertSee('Pengunjung luar');
        $this->kirim("mahasiswa/{$tamu->id}/status")->assertSessionHas('success');
        $this->seeInDatabase('akun', ['id' => $tamu->id, 'active' => 0]);
    }

    // AC-P22.1
    public function testAngkaDashboardSamaDenganIsiTabel(): void
    {
        $siswa = $this->buatAkun('mahasiswa')->id;
        $lewat = ['batas_daftar' => $this->jam(-9), 'tanggal_mulai' => $this->jam(-8), 'tanggal_selesai' => $this->jam(-7)];
        $this->daftarkan($siswa, $this->buatKegiatan());
        $this->daftarkan($siswa, $this->buatKegiatan(), 'batal');
        $this->buatKegiatan(['status' => 'draft']);
        $this->daftarkan($siswa, $this->buatKegiatan($lewat));
        $sudah = $this->daftarkan($siswa, $this->buatKegiatan($lewat));
        $this->db->table('pendaftaran')->where('id', $sudah)->update(['hadir' => 0]);

        $this->assertSame(
            ['berjalan' => 2, 'draft' => 1, 'selesai' => 2, 'pendaftar' => 3, 'perlu_hadir' => 1],
            model(KegiatanModel::class)->ringkasan(),
        );

        $this->masukSebagai('pemantau');
        $this->get('dashboard')->assertDontSee('Masih draft');
        auth()->logout();
        $this->masukSebagai('admin');
        $this->get('dashboard')->assertSee('Masih draft');
    }

    // FR-P22
    public function testPerluDikerjakanHanyaUntukAdmin(): void
    {
        $lalu  = ['batas_daftar' => $this->jam(-30), 'tanggal_mulai' => $this->jam(-20), 'tanggal_selesai' => $this->jam(-10)];
        $hadir = $this->buatKegiatan(['judul' => 'Belum Ditandai'] + $lalu);
        $this->buatKegiatan(['judul' => 'Tanpa Peserta'] + $lalu);
        $polos = $this->buatKegiatan(['judul' => 'Tanpa Poster']);
        $this->db->table('kegiatan')->where('id', $this->buatKegiatan(['judul' => 'Sudah Berposter']))->update(['poster_flyer' => 'a.webp']);
        $draft = [];
        foreach ([1, 2, 3, 4] as $nomor) {
            $draft[] = $this->buatKegiatan(['judul' => "Draft {$nomor}", 'status' => 'draft']);
        }
        // Kegiatan lama yang belum dilengkapi tidak punya tanggal.
        $this->db->table('kegiatan')->where('id', $draft[0])->update(['tanggal_mulai' => null]);
        $siswa  = $this->buatAkun('mahasiswa')->id;
        $daftar = ['kegiatan_id' => $hadir, 'user_id' => $siswa, 'status' => 'terdaftar'];
        $this->db->table('pendaftaran')->insert($daftar + ['waktu_daftar' => $this->jam(-40)]);

        $perlu = model(KegiatanModel::class)->perluDikerjakan();
        $id    = static fn (string $jenis): array => array_map(intval(...), array_column($perlu[$jenis]['kegiatan'], 'id'));
        $this->assertSame([1, 1, 4], array_column($perlu, 'total'));
        $this->assertSame([[$hadir], [$polos], array_slice($draft, 0, 3)], [$id('hadir'), $id('poster'), $id('draft')]);

        $this->db->table('pendaftaran')->where($daftar)->update(['hadir' => 0]);
        $this->assertSame(0, model(KegiatanModel::class)->perluDikerjakan()['hadir']['total']);

        $this->masukSebagai('admin');
        $hasil = $this->get('dashboard');
        $hasil->assertSee('Perlu dikerjakan');
        $hasil->assertSee('Lihat semua draft');
        $hasil->assertSee('Belum ada tanggal');
        $this->assertStringContainsString(site_url("kegiatan/{$polos}/poster"), $hasil->response()->getBody());
        auth()->logout();
        $this->masukSebagai('pemantau');
        $this->get('dashboard')->assertDontSee('Perlu dikerjakan');
    }

    public function testHalamanPertamaSesuaiRole(): void
    {
        foreach (['mahasiswa' => 'kegiatan', 'admin' => 'dashboard', 'superadmin' => 'dashboard', 'pemantau' => 'dashboard'] as $role => $tujuan) {
            $this->setUpBuatAkun();
            $this->buatAkun($role);
            $this->kirim('login', ['email' => "{$role}@uji.test", 'password' => 'Rahasia123'])->assertRedirectTo(site_url($tujuan));
        }
    }
}
