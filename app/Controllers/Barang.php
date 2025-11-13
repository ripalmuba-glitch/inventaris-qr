<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BarangModel;
use App\Models\KategoriModel;
use App\Models\SatuanModel;

// --- IMPORT LIBRARY QR CODE ---
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel; // Enum PHP 8.1+
use Endroid\QrCode\Label\LabelAlignment; // Enum PHP 8.1+
use Endroid\QrCode\Label\Font\OpenSans;  // <--- KITA GANTI KE OPENSANS (PASTI ADA)
use Endroid\QrCode\Writer\PngWriter;

class Barang extends BaseController
{
    protected $barangModel;
    protected $kategoriModel;
    protected $satuanModel;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
        $this->kategoriModel = new KategoriModel();
        $this->satuanModel = new SatuanModel();
    }

    public function index()
    {
        $data = [
            'title'    => 'Data Barang',
            'barang'   => $this->barangModel->getBarangLengkap(),
            'kategori' => $this->kategoriModel->findAll(),
            'satuan'   => $this->satuanModel->findAll()
        ];

        return view('barang/index', $data);
    }

    public function store()
    {
        // 1. Generate Kode Barang Unik (Format: BRG-Timestamp-Acak)
        $kodeBarang = 'BRG-' . date('dmY') . '-' . rand(100, 999);
        $namaBarang = $this->request->getPost('nama_barang');

        // 2. PROSES GENERATE QR CODE
        // Menggunakan OpenSans agar tidak error "Class Not Found"
        $builder = new Builder(
            writer: new PngWriter(),
            writerOptions: [],
            validateResult: false,
            data: $kodeBarang,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 300,
            margin: 10,
            labelText: $kodeBarang,
            labelFont: new OpenSans(20), // <--- SUDAH DIGANTI KE OPENSANS
            labelAlignment: LabelAlignment::Center
        );

        $result = $builder->build();

        // 3. Simpan Gambar QR ke Folder public/uploads/qr/
        $namaFileQR = $kodeBarang . '.png';
        $pathPenyimpanan = FCPATH . 'uploads/qr/' . $namaFileQR;
        
        // Pastikan folder ada sebelum menyimpan (untuk jaga-jaga)
        if (!is_dir(FCPATH . 'uploads/qr/')) {
            mkdir(FCPATH . 'uploads/qr/', 0777, true);
        }

        // Simpan file fisik
        $result->saveToFile($pathPenyimpanan);

        // 4. Simpan Data ke Database
        $this->barangModel->save([
            'kode_barang' => $kodeBarang,
            'nama_barang' => $namaBarang,
            'kategori_id' => $this->request->getPost('kategori_id'),
            'satuan_id'   => $this->request->getPost('satuan_id'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok'),
            'gambar_qr'   => $namaFileQR 
        ]);

        session()->setFlashdata('pesan', 'Barang berhasil ditambahkan & QR Code dibuat.');
        return redirect()->to('/barang');
    }

    public function update()
    {
        // Untuk update, kita tidak mengubah Kode Barang & QR Code agar konsisten
        $this->barangModel->save([
            'id'          => $this->request->getPost('id'),
            'nama_barang' => $this->request->getPost('nama_barang'),
            'kategori_id' => $this->request->getPost('kategori_id'),
            'satuan_id'   => $this->request->getPost('satuan_id'),
            'harga_beli'  => $this->request->getPost('harga_beli'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok'),
        ]);

        session()->setFlashdata('pesan', 'Data barang berhasil diperbarui.');
        return redirect()->to('/barang');
    }

    public function delete($id)
    {
        $barang = $this->barangModel->find($id);

        if ($barang) {
            // Hapus file gambar fisik di folder
            $pathGambar = FCPATH . 'uploads/qr/' . $barang['gambar_qr'];
            if (file_exists($pathGambar)) {
                unlink($pathGambar);
            }

            // Hapus data di database
            $this->barangModel->delete($id);
            session()->setFlashdata('pesan', 'Barang & File QR berhasil dihapus.');
        } else {
            session()->setFlashdata('error', 'Data tidak ditemukan.');
        }

        return redirect()->to('/barang');
    }

    public function cetakLabel($id)
    {
        $data = [
            'barang' => $this->barangModel->find($id)
        ];
        return view('barang/label', $data);
    }
}