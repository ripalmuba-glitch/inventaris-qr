<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;

class LaporanKeuangan extends BaseController
{
    protected $transaksiModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
    }

    public function index()
    {
        $tglAwal  = $this->request->getGet('tgl_awal') ?? date('Y-m-01');
        $tglAkhir = $this->request->getGet('tgl_akhir') ?? date('Y-m-d');

        $dataTransaksi = $this->transaksiModel->getProfit($tglAwal, $tglAkhir);

        // Hitung Total Ringkasan
        $totalOmset = 0;
        $totalProfit = 0;
        foreach ($dataTransaksi as $d) {
            $totalOmset  += ($d['harga_jual'] * $d['terjual']);
            $totalProfit += $d['total_profit'];
        }

        $data = [
            'title'       => 'Laporan Laba Rugi',
            'laporan'     => $dataTransaksi,
            'tglAwal'     => $tglAwal,
            'tglAkhir'    => $tglAkhir,
            'totalOmset'  => $totalOmset,
            'totalProfit' => $totalProfit
        ];

        return view('laporan/keuangan', $data);
    }
}