<?php

namespace App\Libraries;

use GdImage;
use RuntimeException;

/**
 * Membuat ukuran kecil dari satu gambar unggahan (FR-P15, FR-P23, FR-P24).
 * Gambar selalu digambar ulang, jadi data yang tertanam di berkas asli tidak ikut tersimpan.
 */
class PengolahGambar
{
    public const PESAN = [
        'uploaded' => 'Pilih foto dulu. Ukurannya maksimal 2 MB.',
        'max_size' => 'Foto maksimal 2 MB.',
        'is_image' => 'Foto harus JPG, PNG, atau WebP.',
        'mime_in'  => 'Foto harus JPG, PNG, atau WebP.',
        'ext_in'   => 'Foto harus JPG, PNG, atau WebP.',
        'max_dims' => 'Foto maksimal 5000 x 5000 piksel.',
    ];

    /** Aturan validasi untuk satu kolom unggahan. Batas 5000 px menjaga memori, karena berkas kecil bisa sangat besar saat dibuka. */
    public static function aturan(string $kolom, int $maksMb = 2): string
    {
        return "max_size[{$kolom}," . $maksMb * 1024 . "]|is_image[{$kolom}]|mime_in[{$kolom},image/jpeg,image/png,image/webp]"
            . "|ext_in[{$kolom},jpg,jpeg,png,webp]|max_dims[{$kolom},5000,5000]";
    }

    /**
     * Batas unggah foto kampus dalam MB: 5, atau lebih kecil jika php.ini membatasinya.
     */
    public static function maksKampus(): int
    {
        $server = array_filter(array_map(static fn (string $k): int => ini_parse_quantity(ini_get($k)), ['upload_max_filesize', 'post_max_size']));

        return max(1, intdiv(min(5 * 1024 * 1024, ...array_values($server)), 1024 * 1024));
    }

    /**
     * @param array<string, array{int, int}> $ukuran kolom => [lebar maksimal, target ukuran berkas]
     */
    private function __construct(private readonly string $folder, private readonly array $ukuran)
    {
        if (! is_dir($folder)) {
            mkdir($folder, 0775, true);
        }
    }

    public static function poster(): self
    {
        return new self(config('Portal')->folderPoster, ['poster_kartu' => [400, 50 * 1024], 'poster_flyer' => [1200, 250 * 1024]]);
    }

    public static function narasumber(): self
    {
        return new self(config('Portal')->folderNarasumber, ['foto' => [240, 30 * 1024]]);
    }

    public static function profil(): self
    {
        return new self(config('Portal')->folderProfil, ['foto' => [800, 120 * 1024]]);
    }

    public static function kampus(): self
    {
        return new self(config('Portal')->folderKampus, ['foto' => [2560, 1024 * 1024]]);
    }

    public static function dokumentasi(): self
    {
        return new self(config('Portal')->folderDokumentasi, ['thumbnail' => [400, 50 * 1024], 'berkas' => [1600, 400 * 1024]]);
    }

    /**
     * @return array<string, string> kolom => nama berkas baru.
     */
    public function buat(string $sumber): array
    {
        $batas = ini_parse_quantity(ini_get('memory_limit'));

        // Foto 5000 x 5000 px butuh sekitar 100 MB saat dibuka, dan dua kali lipat saat diputar.
        if ($batas > 0 && $batas < 256 * 1024 * 1024) {
            ini_set('memory_limit', '256M');
        }

        $isi    = file_get_contents($sumber);
        $gambar = $isi === false ? false : @imagecreatefromstring($isi);

        if ($gambar === false) {
            throw new RuntimeException('Gambar tidak bisa dibaca.');
        }

        $gambar = $this->tegakkan($gambar, $sumber);
        $nama   = [];

        try {
            foreach ($this->ukuran as $kolom => [$lebar, $target]) {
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
     * Lokasi berkas, atau null jika tidak ada atau berada di luar folder, apa pun nama yang diterima.
     */
    public function lokasi(string $nama): ?string
    {
        $lokasi = realpath($this->folder . $nama);

        return $lokasi !== false && is_file($lokasi) && dirname($lokasi) === realpath($this->folder) ? $lokasi : null;
    }

    /**
     * Isi gambar sebagai data URI JPEG untuk PDF, karena tidak semua pembuat PDF membaca WebP.
     */
    public function dataJpeg(string $nama): ?string
    {
        $lokasi = $this->lokasi($nama);
        $gambar = $lokasi === null ? false : @imagecreatefromstring(file_get_contents($lokasi));

        if ($gambar === false) {
            return null;
        }

        ob_start();
        imagejpeg($gambar, null, 80);

        return 'data:image/jpeg;base64,' . base64_encode(ob_get_clean());
    }

    public function hapus(array $nama): void
    {
        foreach (array_filter($nama) as $berkas) {
            $lokasi = $this->lokasi($berkas);

            if ($lokasi !== null) {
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

        // Bagian transparan diisi warna --muka.
        imagefill($hasil, 0, 0, imagecolorallocate($hasil, 0xF3, 0xF5, 0xF8));
        imagecopyresampled($hasil, $gambar, 0, 0, 0, 0, $lebar, $tinggi, imagesx($gambar), imagesy($gambar));

        return $hasil;
    }

    private function tulis(GdImage $gambar, string $tujuan, int $target): void
    {
        foreach ([80, 65, 50, 35] as $mutu) {
            $berhasil = str_ends_with($tujuan, '.webp') ? imagewebp($gambar, $tujuan, $mutu) : imagejpeg($gambar, $tujuan, $mutu);

            if (! $berhasil) {
                throw new RuntimeException('Gambar tidak bisa ditulis ke folder ' . $this->folder);
            }

            clearstatcache(true, $tujuan);

            if (filesize($tujuan) <= $target) {
                return;
            }
        }
    }
}
