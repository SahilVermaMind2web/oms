<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerModel extends Model
{
    public function getTotalClients()
    {
        return $this->db->table('customers_details')->countAllResults();
    }
}
