<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\TransaksiModel;
use App\Models\KategoriModel;

class Home extends BaseController
{
    protected $barangModel;
    protected $transaksiModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
        $this->transaksiModel = new TransaksiModel();
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        // Cek Role (Redirect Petugas ke Dashboard Khusus)
        if (session()->get('role') == 'petugas') {
            return view('dashboard_petugas');
        }

        $db = \Config\Database::connect();

        // 1. DATA KARTU ATAS (RINGKASAN)
        $totalBarang = $this->barangModel->countAll();
        $stokKritis  = $this->barangModel->where('stok <=', 10)->countAllResults(); // Batas kritis stok 10
        
        // Hitung Masuk Hari Ini
        $masukHariIni = $this->transaksiModel
            ->where('jenis_transaksi', 'masuk')
            ->where('tanggal', date('Y-m-d'))
            ->selectSum('jumlah')
            ->first()['jumlah'] ?? 0;

        // Hitung Keluar Hari Ini
        $keluarHariIni = $this->transaksiModel
            ->where('jenis_transaksi', 'keluar')
            ->where('tanggal', date('Y-m-d'))
            ->selectSum('jumlah')
            ->first()['jumlah'] ?? 0;

        // 2. DATA GRAFIK MINGGUAN (7 Hari Terakhir)
        $chartLabels = [];
        $chartMasuk  = [];
        $chartKeluar = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = date('Y-m-d', strtotime("-$i days"));
            $chartLabels[] = date('d M', strtotime($tanggal)); // Label tgl (13 Nov)

            // Data Masuk per tanggal
            $jmlMasuk = $this->transaksiModel
                ->where('jenis_transaksi', 'masuk')
                ->where('tanggal', $tanggal)
                ->selectSum('jumlah')
                ->first()['jumlah'] ?? 0;
            $chartMasuk[] = $jmlMasuk;

            // Data Keluar per tanggal
            $jmlKeluar = $this->transaksiModel
                ->where('jenis_transaksi', 'keluar')
                ->where('tanggal', $tanggal)
                ->selectSum('jumlah')
                ->first()['jumlah'] ?? 0;
            $chartKeluar[] = $jmlKeluar;
        }

        // 3. DATA GRAFIK KATEGORI (Pie Chart)
        // Query Manual agar lebih cepat grouping-nya
        $queryKategori = $db->query("
            SELECT k.nama_kategori, COUNT(b.id) as total 
            FROM kategori k
            LEFT JOIN barang b ON b.kategori_id = k.id
            GROUP BY k.id
        ")->getResultArray();

        $pieLabels = [];
        $pieData   = [];
        foreach($queryKategori as $row) {
            $pieLabels[] = $row['nama_kategori'];
            $pieData[]   = $row['total'];
        }

        // 4. TABEL AKTIVITAS TERBARU (Limit 5)
        $recentActivity = $this->transaksiModel
            ->select('transaksi.*, barang.nama_barang, users.nama_lengkap')
            ->join('barang', 'barang.id = transaksi.barang_id')
            ->join('users', 'users.id = transaksi.user_id')
            ->orderBy('transaksi.id', 'DESC')
            ->limit(5)
            ->findAll();

        $data = [
            'title'          => 'Dashboard',
            'totalBarang'    => $totalBarang,
            'stokKritis'     => $stokKritis,
            'masukHariIni'   => $masukHariIni,
            'keluarHariIni'  => $keluarHariIni,
            'chartLabels'    => $chartLabels,
            'chartMasuk'     => $chartMasuk,
            'chartKeluar'    => $chartKeluar,
            'pieLabels'      => $pieLabels,
            'pieData'        => $pieData,
            'recentActivity' => $recentActivity
        ];

        return view('dashboard', $data);
    }
}