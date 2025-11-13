<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table            = 'transaksi';
    protected $primaryKey       = 'id';
    
    // Pastikan no_faktur ada disini
    protected $allowedFields    = [
        'no_faktur', 
        'user_id', 
        'barang_id', 
        'jenis_transaksi', 
        'jumlah', 
        'tanggal', 
        'keterangan'
    ];

    // Ambil Riwayat Transaksi (Masuk/Keluar)
    public function getRiwayat($jenis)
    {
        return $this->table('transaksi')
            ->select('transaksi.*, barang.nama_barang, barang.kode_barang, users.nama_lengkap')
            ->join('barang', 'barang.id = transaksi.barang_id')
            ->join('users', 'users.id = transaksi.user_id')
            ->where('jenis_transaksi', $jenis)
            ->orderBy('transaksi.id', 'DESC')
            ->findAll();
    }

    // Ambil Laporan Per Periode (Untuk PDF)
    public function getLaporanPeriode($tglAwal, $tglAkhir)
    {
        return $this->table('transaksi')
            ->select('transaksi.*, barang.nama_barang, barang.kode_barang, users.nama_lengkap')
            ->join('barang', 'barang.id = transaksi.barang_id')
            ->join('users', 'users.id = transaksi.user_id')
            ->where('transaksi.tanggal >=', $tglAwal)
            ->where('transaksi.tanggal <=', $tglAkhir)
            ->orderBy('transaksi.tanggal', 'ASC')
            ->findAll();
    }

    // HITUNG LABA RUGI (PROFIT)
    public function getProfit($tglAwal, $tglAkhir)
    {
        return $this->table('transaksi')
            ->select('
                transaksi.tanggal, 
                transaksi.no_faktur,
                barang.nama_barang,
                transaksi.jumlah as terjual,
                barang.harga_beli,
                barang.harga as harga_jual,
                (barang.harga - barang.harga_beli) as margin_satuan,
                ((barang.harga - barang.harga_beli) * transaksi.jumlah) as total_profit
            ')
            ->join('barang', 'barang.id = transaksi.barang_id')
            ->where('transaksi.jenis_transaksi', 'keluar') // Hanya hitung dari penjualan
            ->where('transaksi.tanggal >=', $tglAwal)
            ->where('transaksi.tanggal <=', $tglAkhir)
            ->orderBy('transaksi.tanggal', 'DESC')
            ->findAll();
    }
}