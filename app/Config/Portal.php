<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Portal extends BaseConfig
{
    /**
     * Folder poster, harus bisa dibuka browser. Tes memakai folder sementara.
     */
    public string $folderPoster = FCPATH . 'uploads/poster/';

    public string $folderNarasumber = FCPATH . 'uploads/narasumber/';

    /**
     * Di luar folder publik. Foto hanya bisa dibuka lewat controller Dokumentasi setelah login.
     */
    public string $folderDokumentasi = WRITEPATH . 'uploads/dokumentasi/';
}
