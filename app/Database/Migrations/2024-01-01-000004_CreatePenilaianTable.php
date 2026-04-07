<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePenilaianTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'mahasiswa_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'kriteria_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'nilai'        => ['type' => 'DECIMAL', 'constraint' => '15,4', 'default' => '0.0000'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['mahasiswa_id', 'kriteria_id']);
        $this->forge->addForeignKey('mahasiswa_id', 'mahasiswa', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('kriteria_id', 'kriteria', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('penilaian');
    }

    public function down(): void
    {
        $this->forge->dropTable('penilaian');
    }
}
