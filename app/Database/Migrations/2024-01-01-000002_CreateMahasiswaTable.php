<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMahasiswaTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama'                => ['type' => 'VARCHAR', 'constraint' => 200],
            'nim'                 => ['type' => 'VARCHAR', 'constraint' => 20, 'unique' => true],
            'ipk'                 => ['type' => 'DECIMAL', 'constraint' => '3,2', 'default' => '0.00'],
            'penghasilan_orangtua'=> ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'jumlah_tanggungan'   => ['type' => 'INT', 'constraint' => 3, 'default' => 0],
            'prestasi'            => ['type' => 'INT', 'constraint' => 2, 'default' => 1,
                                      'comment' => '1=Tidak Ada, 2=Kab/Kota, 3=Provinsi, 4=Nasional, 5=Internasional'],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('mahasiswa');
    }

    public function down(): void
    {
        $this->forge->dropTable('mahasiswa');
    }
}
