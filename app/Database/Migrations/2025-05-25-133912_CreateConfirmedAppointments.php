<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateConfirmedAppointments extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'cr_id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'auto_increment' => true
            ],
            'agent_id' => [
                'type'       => 'INT',
                'constraint' => 11
            ],
            'client_name' => [
                'type'       => 'VARCHAR',
                'constraint' => '100'
            ],
            'contact' => [
                'type'       => 'VARCHAR',
                'constraint' => '20'
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => '100'
            ],
            'preferred_date' => [
                'type' => 'DATE'
            ],
            'preferred_time' => [
                'type' => 'VARCHAR',
                'constraint' => '20'
            ],
            'building_name' => [
                'type'       => 'VARCHAR',
                'constraint' => '100'
            ],
            'confirmation_code' => [
                'type'       => 'VARCHAR',
                'constraint' => '10'
            ],
            'schedule_status' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'default'    => 'pending'
            ],
            'created_at' => [
                'type'    => 'DATETIME',
                'null'    => true
            ],
            'updated_at' => [
                'type'    => 'DATETIME',
                'null'    => true
            ]
        ]);
        $this->forge->addKey('cr_id', true);
        $this->forge->createTable('confirmed_appointments');
    }

    public function down()
    {
        $this->forge->dropTable('confirmed_appointments');
    }
}
