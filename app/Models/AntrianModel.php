<?php

namespace App\Models;

use CodeIgniter\Model;

class AntrianModel extends Model
{
    protected $table = 'antrian';
    protected $primaryKey = 'id_antrian';

    protected $allowedFields = [
        'nomor_antrian',
        'tanggal',
        'status',
        'id_layanan',
        'id_masyarakat'
    ];

    protected $returnType = 'array';
}