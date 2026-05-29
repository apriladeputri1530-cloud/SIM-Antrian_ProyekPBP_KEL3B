<?php

namespace App\Controllers\masyarakat;

use App\Controllers\BaseController;
use App\Models\AntrianModel;

class StatusAntrian extends BaseController
{
    public function index($nomor = null)
    {
        $antrianModel = new AntrianModel();

        // ambil data antrian + masyarakat + layanan
        $antrian = $antrianModel
            ->select('antrian.*, masyarakat.nama, masyarakat.no_hp, layanan.nama_layanan')
            ->join('masyarakat', 'masyarakat.id_masyarakat = antrian.id_masyarakat')
            ->join('layanan', 'layanan.id_layanan = antrian.id_layanan')
            ->where('nomor_antrian', $nomor)
            ->first();

        // jika data tidak ditemukan
        if (!$antrian) {
            return redirect()->to('/');
        }

        $data = [
            'nomor'   => $antrian['nomor_antrian'],
            'nama'    => $antrian['nama'],
            'telepon' => $antrian['no_hp'],
            'layanan' => $antrian['nama_layanan'],
            'status'  => $antrian['status']
        ];

        return view('masyarakat/status_antrian', $data);
    }
}