<?php

namespace Config;

use CodeIgniter\Settings\Config\Settings as BaseSettings;

class Settings extends BaseSettings
{
    // Pengaturan hanya dari file Config, jadi tidak perlu membaca tabel di setiap halaman.
    public $handlers = ['array'];
}
