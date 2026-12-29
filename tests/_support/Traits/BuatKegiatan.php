<?php

namespace Tests\Support\Traits;

use App\Models\KategoriModel;
use App\Models\KegiatanModel;
use CodeIgniter\I18n\Time;

trait BuatKegiatan
{
    private ?string $folderUji = null;

    /**
     * Dipanggil otomatis. Poster dari tes tidak boleh masuk ke folder asli.
     */
    protected function setUpBuatKegiatan(): void
    {
        $folder = sys_get_temp_dir() . '/portal-uji-' . bin2hex(random_bytes(6));

        foreach (['Poster', 'Narasumber', 'Dokumentasi', 'Kampus', 'Profil'] as $jenis) {
            config('Portal')->{'folder' . $jenis} = "{$folder}/{$jenis}/";
            mkdir("{$folder}/{$jenis}", 0777, true);
        }
        $this->folderUji = $folder;
    }

    protected function tearDownBuatKegiatan(): void
    {
        // Tes yang gagal sebelum persiapan selesai masih menunjuk folder unggahan asli, yang tidak boleh dihapus.
        if ($this->folderUji === null) {
            return;
        }

        helper('filesystem');
        delete_files($this->folderUji, true, false, true);
        rmdir($this->folderUji);
    }

    /**
     * @return list<string> Lokasi semua berkas di folder poster tes.
     */
    protected function berkasPoster(): array
    {
        return glob(config('Portal')->folderPoster . '*');
    }

    /**
     * Kegiatan terbit yang dibuka: mulai 7 hari lagi, ditutup 5 hari lagi.
     */
    protected function buatKegiatan(array $ganti = []): int
    {
        return model(KegiatanModel::class)->insert($ganti + [
            'judul'           => 'Kegiatan Uji',
            'kategori_id'     => $this->idKategori(),
            'kuota'           => 10,
            'tanggal_mulai'   => $this->jam(7 * 24),
            'tanggal_selesai' => $this->jam(8 * 24),
            'batas_daftar'    => $this->jam(5 * 24),
            'status'          => 'terbit',
        ]);
    }

    protected function idKategori(string $nama = 'Uji'): int
    {
        $model = model(KategoriModel::class);

        return (int) ($model->where('nama', $nama)->first()['id'] ?? $model->insert(['nama' => $nama]));
    }

    /**
     * Waktu sekian jam dari sekarang.
     */
    protected function jam(int $jam): string
    {
        return Time::now()->addHours($jam)->toDateTimeString();
    }

    protected function isiForm(array $ganti = []): array
    {
        return $ganti + [
            'judul'           => 'Kegiatan dari Form',
            'kategori_id'     => (string) $this->idKategori(),
            'kuota'           => '5',
            'deskripsi'       => 'Isi',
            'lokasi'          => 'Aula',
            'tanggal_mulai'   => '2027-02-10T09:00',
            'tanggal_selesai' => '2027-02-10T12:00',
            'batas_daftar'    => '2027-02-08T23:59',
            'status'          => 'terbit',
            'untuk_umum'      => '0',
            'bersertifikat'   => '1',
        ];
    }

    protected function daftarkan(int $userId, int $kegiatanId, string $status = 'terdaftar'): int
    {
        $this->db->table('pendaftaran')->insert([
            'user_id'      => $userId,
            'kegiatan_id'  => $kegiatanId,
            'status'       => $status,
            'waktu_daftar' => $this->jam(0),
        ]);

        return $this->db->insertID();
    }

    /**
     * Kegiatan bersertifikat yang selesai satu jam lalu.
     */
    protected function buatKegiatanSelesai(array $ganti = []): int
    {
        return $this->buatKegiatan($ganti + ['bersertifikat' => 1, 'batas_daftar' => $this->jam(-9), 'tanggal_mulai' => $this->jam(-8), 'tanggal_selesai' => $this->jam(-1)]);
    }
}
