<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAutomatedSupportChats extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'sender'     => [ // 'user' or 'system'
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'message'    => [
                'type' => 'TEXT',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('automated_support_chats');
    }

    public function down()
    {
        $this->forge->dropTable('automated_support_chats');
    }
}
