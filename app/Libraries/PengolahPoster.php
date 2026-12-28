<?php

namespace App\Libraries;

use GdImage;
use RuntimeException;

/**
 * Membuat dua ukuran poster dari satu gambar (FR-P15).
 * Gambar selalu digambar ulang, jadi data yang tertanam di berkas asli tidak ikut tersimpan.
 */
class PengolahPoster
{
    // kolom => [lebar maksimal, target ukuran berkas]
    private const UKURAN = [
        'poster_kartu' => [400, 50 * 1024],
        'poster_flyer' => [1200, 250 * 1024],
    ];

    private readonly string $folder;

    public function __construct()
    {
        $this->folder = config('Portal')->folderPoster;
    }

    /**
     * @return array{poster_kartu: string, poster_flyer: string} Nama berkas baru.
     */
    public function buat(string $sumber): array
    {
        $isi    = file_get_contents($sumber);
        $gambar = $isi === false ? false : @imagecreatefromstring($isi);

        if ($gambar === false) {
            throw new RuntimeException('Gambar tidak bisa dibaca.');
        }

        $gambar = $this->tegakkan($gambar, $sumber);
        $nama   = [];

        try {
            foreach (self::UKURAN as $kolom => [$lebar, $target]) {
                $nama[$kolom] = bin2hex(random_bytes(16)) . (function_exists('imagewebp') ? '.webp' : '.jpg');
                $this->tulis($this->perkecil($gambar, $lebar), $this->folder . $nama[$kolom], $target);
            }
        } catch (\Throwable $e) {
            $this->hapus($nama);

            throw $e;
        }

        return $nama;
    }

    /**
     * Hanya menghapus berkas di dalam folder poster, apa pun nama yang diterima.
     */
    public function hapus(array $nama): void
    {
        foreach (array_filter($nama) as $berkas) {
            $lokasi = realpath($this->folder . $berkas);

            if ($lokasi !== false && dirname($lokasi) === realpath($this->folder)) {
                unlink($lokasi);
            }
        }
    }

    /**
     * Foto HP sering tersimpan miring, dan arah tegaknya hanya ada di data EXIF yang akan hilang.
     */
    private function tegakkan(GdImage $gambar, string $sumber): GdImage
    {
        if (! function_exists('exif_read_data') || exif_imagetype($sumber) !== IMAGETYPE_JPEG) {
            return $gambar;
        }

        $putar = match (@exif_read_data($sumber)['Orientation'] ?? 1) {
            3       => 180,
            6       => 270,
            8       => 90,
            default => 0,
        };

        return $putar === 0 ? $gambar : imagerotate($gambar, $putar, 0);
    }

    private function perkecil(GdImage $gambar, int $lebarMaks): GdImage
    {
        $lebar  = min($lebarMaks, imagesx($gambar));
        $tinggi = max(1, (int) round(imagesy($gambar) * $lebar / imagesx($gambar)));
        $hasil  = imagecreatetruecolor($lebar, $tinggi);

        // Bagian transparan diisi warna --cream-card.
        imagefill($hasil, 0, 0, imagecolorallocate($hasil, 0xF3, 0xEB, 0xDC));
        imagecopyresampled($hasil, $gambar, 0, 0, 0, 0, $lebar, $tinggi, imagesx($gambar), imagesy($gambar));

        return $hasil;
    }

    private function tulis(GdImage $gambar, string $tujuan, int $target): void
    {
        foreach ([80, 65, 50, 35] as $mutu) {
            $berhasil = str_ends_with($tujuan, '.webp') ? imagewebp($gambar, $tujuan, $mutu) : imagejpeg($gambar, $tujuan, $mutu);

            if (! $berhasil) {
                throw new RuntimeException('Poster tidak bisa ditulis ke folder uploads/poster.');
            }

            clearstatcache(true, $tujuan);

            if (filesize($tujuan) <= $target) {
                return;
            }
        }
    }
}
