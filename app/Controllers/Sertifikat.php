<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\PembuatPdf;
use App\Models\SertifikatModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Sertifikat extends BaseController
{
    public function unduh(int $pendaftaranId)
    {
        // Milik orang lain dan yang belum tersedia sama-sama 404, supaya ID tidak bisa ditebak-tebak (AC-P27.3).
        $data = model(SertifikatModel::class)->ambil($pendaftaranId, auth()->id())
            ?? throw PageNotFoundException::forPageNotFound('Sertifikat tidak ditemukan.');

        $pdf = PembuatPdf::buat('pdf/sertifikat', ['data' => $data], 'landscape');
        AuditLogger::catat('unduh sertifikat', $data['nomor']);

        return $this->kirimPdf('sertifikat-' . strtr($data['nomor'], '/', '-') . '.pdf', $pdf);
    }
}
