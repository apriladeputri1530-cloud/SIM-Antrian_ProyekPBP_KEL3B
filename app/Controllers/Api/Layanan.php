<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\LayananModel;

class Layanan extends BaseController
{
    public function index()
    {
        $model = new LayananModel();

        return $this->response->setJSON(
            $model->findAll()
        );
    }
}