<?php

namespace App\Libraries;

use Dompdf\Dompdf;
use Dompdf\Options;

/**
 * Mengubah view menjadi PDF. Gambar dimasukkan sebagai data URI, jadi PDF tidak bisa membaca berkas atau alamat lain.
 */
class PembuatPdf
{
    public static function buat(string $view, array $data, string $arah = 'portrait'): string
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

        return $pdf->output();
    }
}
