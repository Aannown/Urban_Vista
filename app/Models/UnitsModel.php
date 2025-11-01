<?php

namespace App\Models;

use CodeIgniter\Model;

class UnitsModel extends Model
{
     protected $table = 'units';
   protected $allowedFields = [
    'unit_type', 'building_name', 'slug', 'location', 'price', 'monthly_rent',
    'unit_description',
    'nearby_1', 'nearby_2', 'nearby_3', 'nearby_4', 'nearby_5',
    'amenity_1', 'amenity_2', 'amenity_3', 'amenity_4', 'amenity_5', 'amenity_6',
];
  protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    // Validation
}
