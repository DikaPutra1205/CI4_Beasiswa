<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateHasilTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'mahasiswa_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'nilai_preferensi' => ['type' => 'DECIMAL', 'constraint' => '10,6', 'default' => '0.000000'],
            'ranking'          => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('mahasiswa_id');
        $this->forge->addForeignKey('mahasiswa_id', 'mahasiswa', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('hasil');
    }

    public function down(): void
    {
        $this->forge->dropTable('hasil');
    }
}
