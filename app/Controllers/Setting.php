<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PengaturanModel;

class Setting extends BaseController
{
    protected $pengaturanModel;

    public function __construct()
    {
        $this->pengaturanModel = new PengaturanModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Pengaturan Toko',
            'toko'  => $this->pengaturanModel->first() // Ambil data baris pertama
        ];
        return view('setting/index', $data);
    }

    public function update()
    {
        // Kita selalu update ID 1 karena hanya ada 1 baris pengaturan
        $this->pengaturanModel->save([
            'id'        => 1,
            'nama_toko' => $this->request->getPost('nama_toko'),
            'alamat'    => $this->request->getPost('alamat'),
            'no_telp'   => $this->request->getPost('no_telp'),
        ]);

        session()->setFlashdata('pesan', 'Profil toko berhasil diperbarui!');
        return redirect()->to('/setting');
    }
}