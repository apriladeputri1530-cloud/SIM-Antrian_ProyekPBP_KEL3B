<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\AntrianModel;

class Antrian extends BaseController
{
    public function index()
    {
        $model = new AntrianModel();

        $data['antrian'] = $model
            ->select('antrian.*, masyarakat.nama, layanan.nama_layanan')
            ->join('masyarakat', 'masyarakat.id_masyarakat = antrian.id_masyarakat')
            ->join('layanan', 'layanan.id_layanan = antrian.id_layanan')
            ->findAll();

        return view('admin/antrian', $data);
    }

    public function panggil($id)
    {
        $model = new AntrianModel();

        $model->update($id, [
            'status' => 'dipanggil'
        ]);

        return redirect()->to('/admin/antrian');
    }

    public function selesai($id)
    {
        $model = new AntrianModel();

        $model->update($id, [
            'status' => 'selesai'
        ]);

        return redirect()->to('/admin/antrian');
    }

    public function hapus($id)
    {
    $antrianModel = new \App\Models\AntrianModel();

    $antrianModel->delete($id);

    return redirect()->back()->with('success', 'Antrian berhasil dihapus');
    }
}