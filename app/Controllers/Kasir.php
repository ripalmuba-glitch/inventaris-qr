<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BarangModel;
use App\Models\TransaksiModel;
use App\Models\PengaturanModel; // Load Model Pengaturan

class Kasir extends BaseController
{
    protected $barangModel;
    protected $transaksiModel;
    protected $pengaturanModel;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
        $this->transaksiModel = new TransaksiModel();
        $this->pengaturanModel = new PengaturanModel();
    }

    public function index()
    {
        // Generate No Faktur: INV-YYMMDD-RANDOM
        $faktur = 'INV-' . date('ymd') . '-' . rand(1000, 9999);

        $data = [
            'title'     => 'Kasir / Transaksi',
            'no_faktur' => $faktur
        ];
        return view('kasir/index', $data);
    }

    // API: Cari Barang untuk Keranjang
    public function cari_barang()
    {
        if ($this->request->isAJAX()) {
            $kode = $this->request->getPost('kode');
            $barang = $this->barangModel->where('kode_barang', $kode)->first();

            if ($barang) {
                return $this->response->setJSON(['success' => true, 'data' => $barang]);
            } else {
                return $this->response->setJSON(['success' => false, 'message' => 'Barang tidak ditemukan']);
            }
        }
    }

    // PROSES CHECKOUT
    public function proses_bayar()
    {
        if ($this->request->isAJAX()) {
            $json = $this->request->getJSON(); // Terima JSON dari JS
            
            $noFaktur = $json->no_faktur;
            $jenis    = $json->jenis_transaksi;
            $items    = $json->items;
            $user_id  = session()->get('id_user');
            
            // Mulai Transaksi Database
            $db = \Config\Database::connect();
            $db->transStart();

            foreach ($items as $item) {
                // 1. Cek Stok Database
                $barangDb = $this->barangModel->find($item->id);
                
                if($jenis == 'keluar' && $barangDb['stok'] < $item->qty) {
                    $db->transRollback(); 
                    return $this->response->setJSON(['success' => false, 'message' => 'Stok ' . $barangDb['nama_barang'] . ' tidak cukup!']);
                }

                // 2. Simpan Transaksi
                $this->transaksiModel->save([
                    'no_faktur'       => $noFaktur,
                    'user_id'         => $user_id,
                    'barang_id'       => $item->id,
                    'jenis_transaksi' => $jenis,
                    'jumlah'          => $item->qty,
                    'tanggal'         => date('Y-m-d'),
                    'keterangan'      => 'Kasir POS'
                ]);

                // 3. Update Stok Barang
                $stokBaru = ($jenis == 'masuk') ? ($barangDb['stok'] + $item->qty) : ($barangDb['stok'] - $item->qty);
                
                $this->barangModel->save([
                    'id'   => $item->id,
                    'stok' => $stokBaru
                ]);
            }

            $db->transComplete();

            if ($db->transStatus() === FALSE) {
                return $this->response->setJSON(['success' => false, 'message' => 'Gagal menyimpan transaksi.']);
            }

            return $this->response->setJSON(['success' => true, 'no_faktur' => $noFaktur]);
        }
    }

    // CETAK STRUK (LENGKAP)
    public function cetak_struk($noFaktur)
    {
        // Ambil parameter uang bayar dari URL
        $bayar = $this->request->getGet('bayar'); 
        if(!$bayar) $bayar = 0;

        // 1. Ambil Detail Transaksi
        $transaksi = $this->transaksiModel
            ->select('transaksi.jumlah, barang.nama_barang, barang.harga')
            ->join('barang', 'barang.id = transaksi.barang_id')
            ->where('transaksi.no_faktur', $noFaktur)
            ->findAll();

        if(empty($transaksi)) {
            return "Data transaksi tidak ditemukan (Pastikan allowedFields di Model sudah benar).";
        }

        // 2. Hitung Total
        $totalBayar = 0;
        foreach($transaksi as $t) {
            $totalBayar += ($t['harga'] * $t['jumlah']);
        }

        // 3. Hitung Kembalian
        $kembali = $bayar - $totalBayar;

        // 4. Ambil Data Toko dari Database
        $toko = $this->pengaturanModel->first();

        $data = [
            'toko'      => $toko,        // Data Profil Toko
            'transaksi' => $transaksi,   // List Barang
            'faktur'    => $noFaktur,
            'kasir'     => session()->get('nama'),
            'tanggal'   => date('d-m-Y H:i'),
            'bayar'     => $bayar,       // Uang Konsumen
            'total'     => $totalBayar,  // Total Belanja
            'kembali'   => $kembali      // Uang Kembali
        ];

        return view('kasir/struk', $data);
    }
}