<?php

namespace App\Models;

use CodeIgniter\Model;

class AppointmentReservationModel extends Model
{
    protected $table            = 'appointment_reservations';
    protected $primaryKey       = 'id';

    protected $allowedFields    = [
        'client_name',
        'contact',
        'email',
        'preferred_date',
        'preferred_time',
        'confirmation_code',
        'confirmation_status',
        'building_name',
        'created_at',
        'updated_at',
        'agent_id',
    ];

    protected $useTimestamps = false;
}
