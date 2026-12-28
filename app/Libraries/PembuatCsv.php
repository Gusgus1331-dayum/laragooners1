<?php

namespace App\Libraries;

/**
 * CSV yang aman dibuka di Excel (FR-P30).
 */
class PembuatCsv
{
    // Excel dengan pengaturan wilayah Indonesia memisahkan kolom dengan titik koma.
    private const PEMISAH = ';';

    /**
     * @param list<string>       $judul
     * @param list<list<mixed>>  $baris
     * @param list<string>       $kop   Keterangan di atas tabel, satu baris per isi.
     */
    public static function buat(array $judul, array $baris, array $kop = []): string
    {
        $berkas = fopen('php://temp', 'r+');

        $atas = $kop === [] ? [] : [...array_map(static fn (string $isi): array => [$isi], $kop), []];

        foreach ([...$atas, $judul, ...$baris] as $satu) {
            fputcsv($berkas, array_map(self::amankan(...), $satu), self::PEMISAH, '"', '', "\r\n");
        }

        rewind($berkas);

        // BOM membuat Excel membaca berkas ini sebagai UTF-8.
        return "\xEF\xBB\xBF" . stream_get_contents($berkas);
    }

    /**
     * Sel yang diawali tanda rumus bisa dijalankan Excel, jadi diberi tanda petik di depannya (AC-P30.1).
     */
    private static function amankan(mixed $nilai): string
    {
        // Tanda "-" untuk data kosong akan tampil sebagai '- karena pengaman di bawah.
        $nilai = $nilai === '-' ? '' : (string) $nilai;

        // NIM yang mirip angka diubah Excel menjadi 2,02E+11 atau kehilangan nol di depan, jadi dikirim sebagai teks.
        if (preg_match('/\A(\d{10,}|0\d+|\d+E\d+)\z/i', $nilai) === 1) {
            return '="' . $nilai . '"';
        }

        return preg_match('/^\s*[=+\-@]|^[\t\r]/', $nilai) === 1 ? "'" . $nilai : $nilai;
    }
}
