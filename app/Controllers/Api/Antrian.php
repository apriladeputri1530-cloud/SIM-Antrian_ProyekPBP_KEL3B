<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\AntrianModel;

class Antrian extends BaseController
{
    public function index()
    {
        $model = new AntrianModel();

        $data = $model->findAll();

        return $this->response->setJSON($data);
    }

    public function create()
    {
        $model = new AntrianModel();

        $data = [
            'nomor_antrian' => 'A-001',
            'tanggal' => date('Y-m-d'),
            'status' => 'menunggu',
            'id_layanan' => 1,
            'id_masyarakat' => 1
        ];

        $model->insert($data);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Antrian berhasil ditambahkan'
        ]);
    }
}