<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSlugToUnits extends Migration
{
    public function up()
    {
        $fields = [
            'slug' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'unique' => true,
                'null' => false,
            ],
        ];
        $this->forge->addColumn('units', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('units', 'slug');
    }
}
