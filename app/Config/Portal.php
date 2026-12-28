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

    /** Hanya berisi satu foto kampus. Halaman memakai berkas yang ada di sini, jadi tidak perlu tabel. */
    public string $folderKampus = FCPATH . 'uploads/kampus/';

    /**
     * Di luar folder publik. Foto hanya bisa dibuka lewat controller Dokumentasi setelah login.
     */
    public string $folderDokumentasi = WRITEPATH . 'uploads/dokumentasi/';

    /** Di luar folder publik. Hanya dibuka lewat controller FotoProfil. */
    public string $folderProfil = WRITEPATH . 'uploads/profil/';
}
