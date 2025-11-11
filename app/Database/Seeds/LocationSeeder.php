<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run()
    {
        $provinces = [
            ['id' => '31', 'name' => 'DKI JAKARTA'],
            ['id' => '33', 'name' => 'JAWA TENGAH'],
        ];
        $this->db->table('provinces')->insertBatch($provinces);

        $regencies = [
            ['id' => '3171', 'province_id' => '31', 'name' => 'KOTA JAKARTA PUSAT'],
            ['id' => '3172', 'province_id' => '31', 'name' => 'KOTA JAKARTA UTARA'],
            ['id' => '3374', 'province_id' => '33', 'name' => 'KOTA SEMARANG'],
            ['id' => '3375', 'province_id' => '33', 'name' => 'KOTA SURAKARTA (SOLO)'],
        ];
        $this->db->table('regencies')->insertBatch($regencies);

        $districts = [
            ['id' => '3171010', 'regency_id' => '3171', 'name' => 'GAMBIR'],
            ['id' => '3171020', 'regency_id' => '3171', 'name' => 'SAWAH BESAR'],
            ['id' => '3374010', 'regency_id' => '3374', 'name' => 'SEMARANG TENGAH'],
            ['id' => '3374020', 'regency_id' => '3374', 'name' => 'SEMARANG UTARA'],
            ['id' => '3375010', 'regency_id' => '3375', 'name' => 'LAWEYAN'],
            ['id' => '3375020', 'regency_id' => '3375', 'name' => 'SERENGAN'],
        ];
        $this->db->table('districts')->insertBatch($districts);
    }
}
