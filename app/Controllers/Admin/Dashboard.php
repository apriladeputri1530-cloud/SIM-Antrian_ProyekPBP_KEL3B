<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\AntrianModel;
use App\Models\LayananModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $antrianModel = new AntrianModel();
        $layananModel = new LayananModel();

        $data = [
            'total_antrian' => $antrianModel->countAll(),
            'total_layanan' => $layananModel->countAll(),
            'antrian' => $antrianModel->findAll()
        ];

        return view('admin/dashboard', $data);
    }
}