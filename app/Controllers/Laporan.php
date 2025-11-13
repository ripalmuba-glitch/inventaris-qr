<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class Laporan extends BaseController
{
    protected $transaksiModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Laporan Transaksi'
        ];
        return view('laporan/index', $data);
    }

    // --- FUNGSI BARU: UNTUK PREVIEW AJAX ---
    public function tampil_data()
    {
        if ($this->request->isAJAX()) {
            $tglAwal  = $this->request->getPost('tgl_awal');
            $tglAkhir = $this->request->getPost('tgl_akhir');

            // Ambil data dari Model
            $data = $this->transaksiModel->getLaporanPeriode($tglAwal, $tglAkhir);

            // Kirim sebagai JSON agar bisa dibaca Javascript
            return $this->response->setJSON([
                'success' => true,
                'data'    => $data
            ]);
        }
    }

    public function cetak()
    {
        $tglAwal  = $this->request->getPost('tgl_awal');
        $tglAkhir = $this->request->getPost('tgl_akhir');

        $dataLaporan = $this->transaksiModel->getLaporanPeriode($tglAwal, $tglAkhir);

        $data = [
            'laporan'   => $dataLaporan,
            'tglAwal'   => $tglAwal,
            'tglAkhir'  => $tglAkhir
        ];

        $html = view('laporan/cetak_pdf', $data);

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("Laporan-Gudang-" . date('d-m-Y') . ".pdf", array("Attachment" => false));
    }
}