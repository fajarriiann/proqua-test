<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRegenciesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'CHAR',
                'constraint' => 4,
            ],
            'province_id' => [
                'type' => 'CHAR',
                'constraint' => 2,
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('province_id', 'provinces', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('regencies');
    }

    public function down()
    {
        $this->forge->dropTable('regencies');
    }
}
