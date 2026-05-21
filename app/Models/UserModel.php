<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    // Tells the code which table to look at
    protected $table = 'users';
    
    // Tells the code which column is the unique ID
    protected $primaryKey = 'id';

    // IMPORTANT: These are the only columns we are allowed to "fill"
    protected $allowedFields = ['email', 'password', 'role'];
}