<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKriteriaTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kode_kriteria' => ['type' => 'VARCHAR', 'constraint' => 10, 'unique' => true],
            'nama_kriteria' => ['type' => 'VARCHAR', 'constraint' => 200],
            'bobot'         => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => '0.0000',
                                'comment' => 'Bobot dalam desimal (0.0000 - 1.0000)'],
            'tipe'          => ['type' => 'ENUM', 'constraint' => ['benefit', 'cost'], 'default' => 'benefit'],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('kriteria');
    }

    public function down(): void
    {
        $this->forge->dropTable('kriteria');
    }
}
