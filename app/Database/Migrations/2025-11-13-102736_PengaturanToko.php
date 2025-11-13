<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PengaturanToko extends Migration
{
    public function up()
    {
        // 1. Buat Tabel
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_toko' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'alamat' => [
                'type'       => 'TEXT',
            ],
            'no_telp' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('pengaturan');

        // 2. Isi Data Default (PENTING: Agar tidak error saat pertama kali dibuka)
        $this->db->table('pengaturan')->insert([
            'nama_toko' => 'INVENTARIS JAYA',
            'alamat'    => 'Jl. Teknologi No. 123, Jakarta',
            'no_telp'   => '0812-3456-7890'
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('pengaturan');
    }
}