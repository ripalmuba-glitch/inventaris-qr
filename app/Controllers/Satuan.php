<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SatuanModel;

class Satuan extends BaseController
{
    protected $satuanModel;

    public function __construct()
    {
        $this->satuanModel = new SatuanModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Data Satuan',
            'satuan' => $this->satuanModel->findAll()
        ];

        return view('satuan/index', $data);
    }

    public function store()
    {
        $this->satuanModel->save([
            'nama_satuan' => $this->request->getPost('nama_satuan')
        ]);

        session()->setFlashdata('pesan', 'Data satuan berhasil ditambahkan.');
        return redirect()->to('/satuan');
    }

    public function update()
    {
        $id = $this->request->getPost('id');
        $this->satuanModel->save([
            'id' => $id,
            'nama_satuan' => $this->request->getPost('nama_satuan')
        ]);

        session()->setFlashdata('pesan', 'Data satuan berhasil diubah.');
        return redirect()->to('/satuan');
    }

    public function delete($id)
    {
        $this->satuanModel->delete($id);
        session()->setFlashdata('pesan', 'Data satuan berhasil dihapus.');
        return redirect()->to('/satuan');
    }
}