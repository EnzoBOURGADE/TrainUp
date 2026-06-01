<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EquipmentCategorySeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name' => 'Poids libres'
            ],
            [
                'name' => 'Machine'
            ],
            [
                'name' => 'Cardio'
            ],
            [
                'name' => 'Poids du corps'
            ],
        ];

        $this->db->table('equipment_category')->insertBatch($data);
    }
}
