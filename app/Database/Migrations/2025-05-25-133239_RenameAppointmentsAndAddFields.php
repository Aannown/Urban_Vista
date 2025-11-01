<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RenameAppointmentsAndAddFields extends Migration
{
    public function up()
    {
        // Rename table
        $this->forge->renameTable('appointments', 'appointment_reservations');

        // Add new fields to appointment_reservations
        $this->forge->addColumn('appointment_reservations', [
            'confirmation_code' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
                'null'       => true,
                'after'      => 'agent_id',
            ],
            'building_name' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
                'after'      => 'confirmation_code',
            ],
            'confirmation_status' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'default'    => 'pending',
                'null'       => false,
            ]
        ]);
    }

    public function down()
    {
        // Remove added columns
        $this->forge->dropColumn('appointment_reservations', ['confirmation_code', 'building_name', 'confirmation_status']);

        // Rename table back to original
        $this->forge->renameTable('appointment_reservations', 'appointments');
    }
}
