<?php

namespace App\Libraries;

use Dompdf\Dompdf;
use Dompdf\Options;

/**
 * Mengubah view menjadi PDF. Gambar dimasukkan sebagai data URI, jadi PDF tidak bisa membaca berkas atau alamat lain.
 */
class PembuatPdf
{
    public static function buat(string $view, array $data, string $arah = 'portrait', bool $nomorHalaman = false): string
    {
        $pdf = new Dompdf(new Options([
            'isRemoteEnabled'  => false,
            'allowedProtocols' => ['data://' => ['rules' => []]],
            'chroot'           => [WRITEPATH . 'cache'],
            'fontCache'        => WRITEPATH . 'cache',
            'tempDir'          => WRITEPATH . 'cache',
            'defaultFont'      => 'DejaVu Sans',
        ]));
        $pdf->loadHtml(view($view, $data, ['debug' => false]), 'UTF-8');
        $pdf->setPaper('A4', $arah);
        $pdf->render();

        if ($nomorHalaman) {
            // Jumlah halaman baru diketahui setelah semuanya tersusun, jadi tidak bisa ditulis di view.
            $kanvas = $pdf->getCanvas();
            $kanvas->page_text($kanvas->get_width() - 122, $kanvas->get_height() - 41, 'Halaman {PAGE_NUM} dari {PAGE_COUNT}', $pdf->getFontMetrics()->getFont('Helvetica'), 8.5, [.3, .33, .38]);
        }

        return $pdf->output();
    }
}
