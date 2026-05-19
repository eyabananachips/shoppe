<?php

namespace App\Models;

use CodeIgniter\Model;

class AddressModel extends Model
{
    protected $table      = 'user_addresses';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id', 
        'label', 
        'delivery_name', 
        'delivery_phone', 
        'street', 
        'city_prov', 
        'is_default'
    ];
}