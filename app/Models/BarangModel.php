<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table            = 'barang';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['kode_barang', 'nama_barang', 'kategori_id', 'satuan_id', 'harga', 'stok', 'gambar_qr', 'harga_beli'];

    // Fungsi khusus untuk mengambil data lengkap dengan nama Kategori dan Satuan
    public function getBarangLengkap()
    {
        return $this->table('barang')
            ->select('barang.*, kategori.nama_kategori, satuan.nama_satuan')
            ->join('kategori', 'kategori.id = barang.kategori_id')
            ->join('satuan', 'satuan.id = barang.satuan_id')
            ->orderBy('barang.id', 'DESC')
            ->findAll();
    }
}