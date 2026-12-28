<?php

namespace App\Database\Seeds;

use App\Libraries\PengolahPoster;
use App\Models\KategoriModel;
use App\Models\KegiatanModel;
use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class KegiatanSeeder extends Seeder
{
    /**
     * Menambah kegiatan contoh dengan tanggal di sekitar hari ini. Judul yang sudah ada dilewati.
     */
    public function run()
    {
        // [judul, kategori, kuota, mulai berapa hari lagi, lokasi, status, poster]
        $contoh = [
            ['Seminar Karier Teknologi', 'Seminar', 100, 13, 'Aula Utama', 'terbit', 'p1-seminar'],
            ['Lomba Desain Poster Digital', 'Lomba', 40, 15, 'Lab Multimedia', 'terbit', 'p2-lomba'],
            ['Workshop Dasar Basis Data', 'Pelatihan', 2, 17, 'Lab Komputer 2', 'terbit', 'p3-workshop'],
            ['Pelatihan Kepemimpinan Mahasiswa', 'Pelatihan', 60, 1, 'Ruang Seminar', 'terbit', 'p4-pelatihan'],
            ['Diskusi Panel Kewirausahaan', 'Seminar', 50, 23, 'Ruang Rapat', 'terbit', ''],
            ['Lomba Pemrograman Web', 'Lomba', 30, 27, 'Lab Komputer 1', 'terbit', 'p2-lomba'],
            ['Kelas Presentasi untuk Pemula', 'Pelatihan', 25, 30, 'Ruang 204', 'terbit', 'p4-pelatihan'],
            ['Seminar Keamanan Data Pribadi', 'Seminar', 80, 34, 'Aula Utama', 'terbit', 'p1-seminar'],
            ['Kunjungan Industri Perangkat Lunak', 'Kunjungan', 35, -22, 'Berangkat dari kampus', 'terbit', 'p5-kunjungan'],
            ['Malam Keakraban Mahasiswa Baru', 'Kunjungan', 120, 40, '', 'draft', ''],
        ];

        $kegiatan = model(KegiatanModel::class);
        $kategori = model(KategoriModel::class);

        foreach ($contoh as [$judul, $namaKategori, $kuota, $hari, $lokasi, $status, $poster]) {
            if ($kegiatan->where('judul', $judul)->countAllResults() > 0) {
                continue;
            }

            $mulai = Time::now()->addDays($hari)->setTime(9, 0, 0);
            $kegiatan->insert([
                'judul'           => $judul,
                'kategori_id'     => $kategori->where('nama', $namaKategori)->first()['id'] ?? $kategori->insert(['nama' => $namaKategori]),
                'kuota'           => $kuota,
                'deskripsi'       => "Contoh kegiatan untuk mencoba portal.\n\nPeserta diminta datang 15 menit lebih awal dan membawa kartu mahasiswa.",
                'lokasi'          => $lokasi,
                'tanggal_mulai'   => $mulai->toDateTimeString(),
                'tanggal_selesai' => $mulai->addHours(3)->toDateTimeString(),
                'batas_daftar'    => $mulai->subDays(2)->toDateTimeString(),
                'status'          => $status,
            ] + ($poster ? (new PengolahPoster())->buat(__DIR__ . "/poster/{$poster}.webp") : []));
        }
    }
}
