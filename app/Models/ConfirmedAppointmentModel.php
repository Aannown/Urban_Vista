<?php

namespace App\Models;

use CodeIgniter\Model;

class ConfirmedAppointmentModel extends Model
{
    protected $table = 'confirmed_appointments';
    protected $primaryKey = 'cr_id';

    protected $allowedFields = [
        'agent_id',
        'client_name',
        'contact',
        'email',
        'preferred_date',
        'preferred_time',
        'building_name',
        'confirmation_code',
        'schedule_status',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
