<?php

namespace App\Libraries;

use App\Models\LogAktivitasModel;

/**
 * Pencatat aktivitas (NFR-P11). Jangan pernah mengirim password atau isi sensitif ke sini.
 */
class AuditLogger
{
    public static function catat(string $aksi, string $target = '', ?int $userId = null): void
    {
        model(LogAktivitasModel::class)->insert([
            'user_id' => $userId ?? auth()->id(),
            'aksi'    => $aksi,
            'target'  => $target,
            'ip'      => service('request')->getIPAddress(),
            'waktu'   => date('Y-m-d H:i:s'),
        ]);
    }
}
