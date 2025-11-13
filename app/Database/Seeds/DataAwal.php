<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DataAwal extends Seeder
{
    public function run()
    {
        // 1. Isi Data User (Admin)
        $dataUser = [
            [
                'nama_lengkap' => 'Administrator Utama',
                'username'     => 'admin',
                'password'     => password_hash('admin123', PASSWORD_DEFAULT), // Password dienkripsi
                'role'         => 'admin',
                'created_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'nama_lengkap' => 'Budi Petugas Gudang',
                'username'     => 'petugas',
                'password'     => password_hash('petugas123', PASSWORD_DEFAULT),
                'role'         => 'petugas',
                'created_at'   => date('Y-m-d H:i:s'),
            ]
        ];

        // Masukkan ke tabel users
        $this->db->table('users')->insertBatch($dataUser);

        // 2. Isi Data Kategori
        $dataKategori = [
            ['nama_kategori' => 'Elektronik'],
            ['nama_kategori' => 'Furniture Kantor'],
            ['nama_kategori' => 'Alat Tulis Kantor (ATK)'],
            ['nama_kategori' => 'Kebersihan'],
        ];

        $this->db->table('kategori')->insertBatch($dataKategori);

        // 3. Isi Data Satuan
        $dataSatuan = [
            ['nama_satuan' => 'Pcs'],
            ['nama_satuan' => 'Unit'],
            ['nama_satuan' => 'Box'],
            ['nama_satuan' => 'Rim'],
            ['nama_satuan' => 'Kg'],
        ];

        $this->db->table('satuan')->insertBatch($dataSatuan);
    }
}