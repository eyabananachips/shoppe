<?php

namespace App\Models;

use CodeIgniter\Model;

class SellerApplicationModel extends Model
{
    protected $table      = 'seller_applications';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

   protected $allowedFields = [
    'full_name', 'shop_name', 'email', 'phone', 'category', 'status',
    'birthday', 'gender', 'id_type', 'id_front', 'id_back',
    'selfie_with_id', 'gcash_number', 'gcash_qr', 'shop_description'
];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}