<?php

namespace App\Controllers\masyarakat;

use App\Controllers\BaseController;
use App\Models\LayananModel;
use App\Models\MasyarakatModel;
use App\Models\AntrianModel;

class AmbilAntrian extends BaseController
{
    public function index()
    {
        $layananModel = new LayananModel();

        $data['layanan'] = $layananModel->findAll();

        return view('masyarakat/ambil_antrian', $data);
    }

    public function simpan()
    {
        $masyarakatModel = new MasyarakatModel();
        $antrianModel = new AntrianModel();

        $nama = $this->request->getPost('nama');
        $no_hp = $this->request->getPost('no_hp');
        $layanan = $this->request->getPost('layanan');

        // simpan masyarakat
        $masyarakatModel->insert([
            'nama' => $nama,
            'no_hp' => $no_hp
        ]);

        $id_masyarakat = $masyarakatModel->insertID();

        // nomor antrian otomatis
        $tanggal = date('Y-m-d');

        $last = $antrianModel
            ->like('nomor_antrian', 'A-')
            ->orderBy('id_antrian', 'DESC')
            ->first();

        if($last){

            $lastNumber = (int) substr($last['nomor_antrian'], 2);

            $newNumber = $lastNumber + 1;

        } else {

            $newNumber = 1;
        }

        $nomor = 'A-' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

        // simpan antrian
        $antrianModel->insert([
            'nomor_antrian' => $nomor,
            'tanggal' => $tanggal,
            'status' => 'menunggu',
            'id_layanan' => $layanan,
            'id_masyarakat' => $id_masyarakat
        ]);

        return redirect()->to('/status-antrian/' . $nomor);
    }
}