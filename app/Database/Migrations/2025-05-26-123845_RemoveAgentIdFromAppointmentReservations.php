<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemoveAgentIdFromAppointmentReservations extends Migration
{
    public function up()
    {
        // Drop the foreign key constraint using correct name
        $this->db->query('ALTER TABLE `appointment_reservations` DROP FOREIGN KEY `appointments_agent_id_foreign`;');

        // Now drop the column
        $this->forge->dropColumn('appointment_reservations', 'agent_id');
    }

    public function down()
    {
        // Re-add the column
        $this->forge->addColumn('appointment_reservations', [
            'agent_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
        ]);

        // Recreate the foreign key constraint
        $this->db->query('ALTER TABLE `appointment_reservations` ADD CONSTRAINT `appointments_agent_id_foreign` FOREIGN KEY (`agent_id`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;');
    }
}
