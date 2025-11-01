<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';         // Table name
    protected $primaryKey = 'id';            // Primary key

    protected $allowedFields = ['name', 'email', 'password', 'role']; // Fields you can insert/update

    protected $useTimestamps = true;         // Automatically manage created_at and updated_at
    protected $createdField  = 'created_at'; // Column name for creation time
    protected $updatedField  = '';           // You can set 'updated_at' if needed

    protected $returnType = 'array';         // Return data as arrays
}