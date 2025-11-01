<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAgentIdToAppointmentReservations extends Migration
{
    public function up()
    {
        // Add the agent_id column
        $this->forge->addColumn('appointment_reservations', [
            'agent_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
                'after'      => 'building_name', // Change as needed
            ],
        ]);

        // Add foreign key constraint (optional)
        $this->db->query('
            ALTER TABLE appointment_reservations
            ADD CONSTRAINT fk_agent_id
            FOREIGN KEY (agent_id) REFERENCES users(id)
            ON DELETE SET NULL ON UPDATE CASCADE
        ');
    }

    public function down()
    {
        // Drop foreign key first, then column
        $this->db->query('ALTER TABLE appointment_reservations DROP FOREIGN KEY fk_agent_id');
        $this->forge->dropColumn('appointment_reservations', 'agent_id');
    }
}
