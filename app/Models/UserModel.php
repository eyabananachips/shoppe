<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'user_id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'username', 
        'full_name',
        'email',
        'phone',
        'gender', 
        'password_hash', 
        'role', 
        'is_verified_seller',
        'avatar',
        'birth_date',
        'is_email_verified',
        'verification_token'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}