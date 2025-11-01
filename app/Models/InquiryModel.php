<?php

namespace App\Models;

use CodeIgniter\Model;

class InquiryModel extends Model
{
    protected $table = 'inquiries';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'name',
        'email',
        'message',
        'read_status'
    ];

    protected $useTimestamps = true; // Automatically manages created_at and updated_at

    // Optionally define default values
    protected $useSoftDeletes = false;
}