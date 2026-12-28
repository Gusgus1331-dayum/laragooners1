<?php

namespace App\Models;

use CodeIgniter\Model;

class LogAktivitasModel extends Model
{
    protected $table         = 'log_aktivitas';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'aksi', 'target', 'ip', 'waktu'];
}
