<?php

namespace Tests\Support\Traits;

trait UnggahGambar
{
    private string $sementara;

    protected function setUpUnggahGambar(): void
    {
        $this->sementara = sys_get_temp_dir() . '/unggah-uji-' . bin2hex(random_bytes(4));
        mkdir($this->sementara);
    }

    protected function tearDownUnggahGambar(): void
    {
        service('superglobals')->setFilesArray([]);
        array_map(unlink(...), glob($this->sementara . '/*'));
        rmdir($this->sementara);
    }

    private function gambar(string $nama, int $lebar = 1600, int $tinggi = 2000): string
    {
        $gambar = imagecreatetruecolor($lebar, $tinggi);
        imagefilledrectangle($gambar, 0, 0, intdiv($lebar, 2), $tinggi, 0xB83B5E);
        $berkas = $this->sementara . '/' . $nama;

        match (pathinfo($nama, PATHINFO_EXTENSION)) {
            'png'   => imagepng($gambar, $berkas),
            'webp'  => imagewebp($gambar, $berkas),
            default => imagejpeg($gambar, $berkas),
        };

        return $berkas;
    }
}
