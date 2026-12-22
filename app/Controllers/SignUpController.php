<?php

namespace App\Controllers;

use App\Models\AccountModels;

class SignUpController extends BaseController
{
    public function signUp()
    {
        return view('signUp');
    }

    public function submit()
    {
        $name = $this->request->getPost('name');
        $lastname = $this->request->getPost('lname');
        $email = $this->request->getPost('email');
        $username = $this->request->getPost('uname');
        $password = $this->request->getPost('password');
        $cPassword = $this->request->getPost('cpassword');
        $role = $this->request->getPost('role');

        $hashedPassword = hash('sha256', $password);
        $hashedConfirmPassword = hash('sha256', $cPassword);

        if ($hashedPassword === $hashedConfirmPassword) {

            // Create Model object
            $model = new AccountModels();

            // Store data in array
            $data = [
                'first_name' => $name,
                'last_name'  => $lastname,
                'username' => $username,
                'e_mail'     => $email,
                'password'   => $hashedPassword,
                'user_role'  => $role
            ];

            // Insert data into database
            $result = $model->insertAccount($data);

            if ($result) {
                echo "Signup successful!";
            } else {
                echo "Signup failed!";
            }
        } else {

            echo "Password and Confirm Password do not match!";
        }
    }
}
