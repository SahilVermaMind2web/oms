<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerModel extends Model
{
    protected $table = 'customers_details';
    protected $allowedFields = ['id', 'first_name', 'last_name', 'age', 'gender', 'e_mail', 'phone_number', 'first_line_address', 'second_line_address', 'city', 'state', 'is_deleted'];
    public function getTotalClients()
    {
        return $this->countAllResults();
    }
}
