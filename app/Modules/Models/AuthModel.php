<?php
namespace App\Modules\Models;

use CodeIgniter\Model;

class AuthModel extends Model
{
    public function __construct()
    {
       $this->db= \Config\Database::connect();
    }
    
}
