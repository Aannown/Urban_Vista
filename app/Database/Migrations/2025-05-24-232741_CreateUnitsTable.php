<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUnitsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'auto_increment' => true],
            'unit_type'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'building_name'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'location'        => ['type' => 'TEXT'],
            'price'           => ['type' => 'DECIMAL', 'constraint' => '15,2'],
            'monthly_rent'    => ['type' => 'DECIMAL', 'constraint' => '15,2'],
            'unit_description'=> ['type' => 'TEXT'],

            // Nearby Landmarks (5)
            'nearby_1'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'nearby_2'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'nearby_3'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'nearby_4'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'nearby_5'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],

            // Amenities (6)
            'amenity_1'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'amenity_2'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'amenity_3'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'amenity_4'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'amenity_5'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'amenity_6'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],

            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('units');
    }

    public function down()
    {
        $this->forge->dropTable('units');
    }
}
