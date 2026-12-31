<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerModel extends Model
{
    protected $table = 'customers_details';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'first_name',
        'last_name',
        'age',
        'gender',
        'e_mail',
        'phone_number',
        'first_line_address',
        'second_line_address',
        'city',
        'state',
        'is_deleted'
    ];

    // Get total number of clients
    public function getTotalClients($checks = [])
    {
        // Check whether checks is an array
        if (!is_array($checks)) {
            return 0;
        }

        // Check deleted customers
        if (isset($checks['is_deleted']) && in_array($checks['is_deleted'], [0, 1, '0', '1'])) {
            $this->where('is_deleted', $checks['is_deleted']);
        }

        // Check city
        if (isset($checks['city']) && !empty(trim($checks['city']))) {
            $this->where('city', trim($checks['city']));
        }

        // Check state
        if (isset($checks['state']) && !empty(trim($checks['state']))) {
            $this->where('state', trim($checks['state']));
        }

        return $this->countAllResults();
    }
}
