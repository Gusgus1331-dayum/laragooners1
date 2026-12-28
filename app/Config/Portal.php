<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Portal extends BaseConfig
{
    /**
     * Folder poster, harus bisa dibuka browser. Tes memakai folder sementara.
     */
    public string $folderPoster = FCPATH . 'uploads/poster/';
}
