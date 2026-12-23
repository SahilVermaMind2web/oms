<?php

namespace App\Controllers;

use App\Models\AccountModels;

class SignUpController extends BaseController
{

    // Counts the user role
    public function signUp()
    {
        $db = \Config\Database::connect();

        $adminCount = $db->table('account_details')
            ->where('user_role', 1)
            ->countAllResults();

        return view('signUp', ['adminExists' => $adminCount > 0]);
    }

    // get the name from the sign up page
    public function submit()
    {
        $name = $this->request->getPost('name');
        $lastname = $this->request->getPost('lname');
        $fullname = $name . " " . $lastname;
        $email = $this->request->getPost('email');
        $username = $this->request->getPost('uname');
        $password = $this->request->getPost('password');
        $cPassword = $this->request->getPost('cpassword');
        $role = $this->request->getPost('role');

        // Check passwords
        if ($password != $cPassword) {
            echo "Passwords do not match!";
            return;
        }

        // Check Admin
        if ($role == 1) {
            $db = \Config\Database::connect();

            $adminCount = $db->table('account_details')
                ->where('user_role', 1)
                ->countAllResults();

            if ($adminCount > 0) {
                echo "Admin already exists!";
                return;
            }
        }

        // Hash password
        $password = hash('sha256', $password);

        // Store data
        $data = [
            'first_name' => $name,
            'last_name' => $lastname,
            'full_name'  => $fullname,
            'username' => $username,
            'e_mail' => $email,
            'password' => $password,
            'user_role' => $role
        ];

        // Insert data
        $model = new AccountModels();
        $result = $model->insertAccount($data);

        if ($result) {
            return redirect()->to('login');
        } else {
            echo "Signup failed!";
        }
    }
}
