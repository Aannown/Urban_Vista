<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterIsReadToReadStatusInInquiries extends Migration
{
    public function up()
    {
        // Modify the 'is_read' column to 'read_status' with string values 'read' or 'unread'
        $fields = [
            'is_read' => [
                'name' => 'read_status', // Rename 'is_read' to 'read_status'
                'type' => 'VARCHAR',     // Use VARCHAR to store text values
                'constraint' => 10,      // Set a max length of 10 characters (enough for 'read'/'unread')
                'default' => 'unread',   // Default value is 'unread'
            ]
        ];

        // Apply the change
        $this->forge->modifyColumn('inquiries', $fields);
    }

    public function down()
    {
        // Revert back the changes if rolling back migration
        $fields = [
            'read_status' => [
                'name' => 'is_read',   // Revert 'read_status' to 'is_read'
                'type' => 'Varchar',   // Revert to BOOLEAN type
                'default' => 'unread',        // default value is 0 (unread)
            ]
        ];

        // Apply the rollback change
        $this->forge->modifyColumn('inquiries', $fields);
    }
}
