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
     */
    public static function buat(array $judul, array $baris): string
    {
        $berkas = fopen('php://temp', 'r+');

        foreach ([$judul, ...$baris] as $satu) {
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
        $nilai = (string) $nilai;

        return preg_match('/^\s*[=+\-@]|^[\t\r]/', $nilai) === 1 ? "'" . $nilai : $nilai;
    }
}
