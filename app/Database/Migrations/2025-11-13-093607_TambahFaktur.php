<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TambahFaktur extends Migration
{
    public function up()
    {
        $fields = [
            'no_faktur' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'after'      => 'id' // Letakkan setelah kolom ID
            ]
        ];
        $this->forge->addColumn('transaksi', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('transaksi', 'no_faktur');
    }
}