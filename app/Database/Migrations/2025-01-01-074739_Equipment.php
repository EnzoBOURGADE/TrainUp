<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Equipment extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 20,
                'unsigned' => true,
                'null' => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => false,
                'unique' => true,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
                'unique' => true,
            ],
            'id_equipment_category' => [
                'type' => 'INT',
                'unsigned' => true,
                'constraint' => 20,
                'null' => false,
            ]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('id_equipment_category', 'equipment_category', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('equipment');
    }

    public function down()
    {
        $this->forge->dropTable('equipment');
    }
}
