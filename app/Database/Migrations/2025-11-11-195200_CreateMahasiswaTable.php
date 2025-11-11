<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMahasiswaTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nis' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'unique'     => true,
            ],
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
            ],
            'tanggal_lahir' => [
                'type' => 'DATE',
            ],
            'province_id' => [
                'type' => 'CHAR',
                'constraint' => 2,
                'null' => true,
            ],
            'regency_id' => [
                'type' => 'CHAR',
                'constraint' => 4,
                'null' => true,
            ],
            'district_id' => [
                'type' => 'CHAR',
                'constraint' => 7,
                'null' => true,
            ],
            'alamat_detail' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('province_id', 'provinces', 'id', 'SET NULL', 'SET NULL');
        $this->forge->addForeignKey('regency_id', 'regencies', 'id', 'SET NULL', 'SET NULL');
        $this->forge->addForeignKey('district_id', 'districts', 'id', 'SET NULL', 'SET NULL');
        $this->forge->createTable('mahasiswa');
    }

    public function down()
    {
        $this->forge->dropTable('mahasiswa');
    }
}
