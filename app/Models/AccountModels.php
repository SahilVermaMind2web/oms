<?php

namespace App\Models;

use CodeIgniter\Model;

class AccountModels extends Model
{
    protected $table = 'account_details';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'first_name',
        'last_name',
        'full_name',
        'username',
        'e_mail',
        'password',
        'user_role'
    ];

    public function insertAccount($data)
    {
        return $this->insert($data);
    }
}
