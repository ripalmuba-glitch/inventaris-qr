<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;
use App\Models\BarangModel;

class Transaksi extends BaseController
{
    protected $transaksiModel;
    protected $barangModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->barangModel = new BarangModel();
    }

    // --- HALAMAN BARANG MASUK ---
    public function masuk()
    {
        $data = [
            'title'     => 'Barang Masuk',
            'jenis'     => 'Masuk',
            'riwayat'   => $this->transaksiModel->getRiwayat('masuk')
        ];
        return view('transaksi/form_transaksi', $data);
    }

    // --- HALAMAN BARANG KELUAR ---
    public function keluar()
    {
        $data = [
            'title'     => 'Barang Keluar',
            'jenis'     => 'Keluar',
            'riwayat'   => $this->transaksiModel->getRiwayat('keluar')
        ];
        return view('transaksi/form_transaksi', $data);
    }

    // --- API UNTUK SCANNER (Dipanggil via AJAX) ---
    public function getBarangByKode()
    {
        if ($this->request->isAJAX()) {
            $kode = $this->request->getPost('kode_barang');
            
            // Cari barang berdasarkan kode unik
            $barang = $this->barangModel->where('kode_barang', $kode)->first();

            if ($barang) {
                return $this->response->setJSON(['success' => true, 'data' => $barang]);
            } else {
                return $this->response->setJSON(['success' => false, 'message' => 'Barang tidak ditemukan!']);
            }
        }
    }

    // --- PROSES SIMPAN TRANSAKSI ---
    public function simpan()
    {
        $jenis      = $this->request->getPost('jenis_transaksi');
        $idBarang   = $this->request->getPost('barang_id');
        $jumlah     = $this->request->getPost('jumlah');
        $ket        = $this->request->getPost('keterangan');

        // 1. Cek Barang Dulu
        $barang = $this->barangModel->find($idBarang);
        if (!$barang) {
            return redirect()->back()->with('error', 'Barang tidak valid.');
        }

        // 2. Logika Update Stok
        $stokBaru = 0;
        if ($jenis == 'Masuk') {
            $stokBaru = $barang['stok'] + $jumlah;
        } else {
            // Kalau keluar, cek stok cukup gak?
            if ($barang['stok'] < $jumlah) {
                return redirect()->back()->with('error', 'Stok tidak mencukupi! Sisa: ' . $barang['stok']);
            }
            $stokBaru = $barang['stok'] - $jumlah;
        }

        // 3. Mulai Database Transaction (Biar aman)
        $db = \Config\Database::connect();
        $db->transStart();

        // A. Simpan ke Tabel Transaksi
        $this->transaksiModel->save([
            'user_id'         => session()->get('id_user'),
            'barang_id'       => $idBarang,
            'jenis_transaksi' => strtolower($jenis),
            'jumlah'          => $jumlah,
            'tanggal'         => date('Y-m-d'),
            'keterangan'      => $ket
        ]);

        // B. Update Stok di Tabel Barang
        $this->barangModel->save([
            'id'   => $idBarang,
            'stok' => $stokBaru
        ]);

        $db->transComplete();

        if ($db->transStatus() === FALSE) {
            return redirect()->back()->with('error', 'Transaksi Gagal.');
        }

        return redirect()->to('/transaksi/' . strtolower($jenis))->with('pesan', 'Transaksi Berhasil!');
    }
}