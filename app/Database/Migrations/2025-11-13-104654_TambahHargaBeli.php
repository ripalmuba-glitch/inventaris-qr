<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TambahHargaBeli extends Migration
{
    public function up()
    {
        $fields = [
            'harga_beli' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0,
                'after'      => 'satuan_id' // Letakkan sebelum harga jual
            ]
        ];
        $this->forge->addColumn('barang', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('barang', 'harga_beli');
    }
}