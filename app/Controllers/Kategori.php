<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KategoriModel;

class Kategori extends BaseController
{
    protected $kategoriModel;

    public function __construct()
    {
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Data Kategori',
            'kategori' => $this->kategoriModel->findAll() // Ambil semua data
        ];

        return view('kategori/index', $data);
    }

    public function store()
    {
        // Ambil data dari form
        $nama = $this->request->getPost('nama_kategori');

        // Simpan ke database
        $this->kategoriModel->save([
            'nama_kategori' => $nama
        ]);

        session()->setFlashdata('pesan', 'Data kategori berhasil ditambahkan.');
        return redirect()->to('/kategori');
    }

    public function update()
    {
        // Ambil ID dan Nama baru
        $id = $this->request->getPost('id');
        $nama = $this->request->getPost('nama_kategori');

        // Update database
        $this->kategoriModel->save([
            'id' => $id,
            'nama_kategori' => $nama
        ]);

        session()->setFlashdata('pesan', 'Data kategori berhasil diubah.');
        return redirect()->to('/kategori');
    }

    public function delete($id)
    {
        // Hapus data berdasarkan ID
        $this->kategoriModel->delete($id);
        
        session()->setFlashdata('pesan', 'Data kategori berhasil dihapus.');
        return redirect()->to('/kategori');
    }
}