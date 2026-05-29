<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\LayananModel;

class Layanan extends BaseController
{
    public function index()
    {
        $model = new LayananModel();

        $data['layanan'] = $model->findAll();

        return view('admin/layanan', $data);
    }

    public function tambah()
    {
        $model = new LayananModel();

        $model->insert([
            'nama_layanan' => $this->request->getPost('nama_layanan'),
            'deskripsi' => $this->request->getPost('deskripsi')
        ]);

        return redirect()->to('/admin/layanan');
    }

    public function hapus($id)
    {
        $model = new LayananModel();

        $model->delete($id);

        return redirect()->to('/admin/layanan');
    }
}