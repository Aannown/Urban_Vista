<?php

namespace App\Models;

use CodeIgniter\Model;

class AutomatedSupportChatModel extends Model
{
    protected $table      = 'automated_support_chats';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'sender',
        'message',
    ];

    protected $useTimestamps = true;
}
