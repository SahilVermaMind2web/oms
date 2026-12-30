<?php

namespace App\Controllers;

use App\Models\AccountModels;

class SignUpController extends BaseController
{
    public function signUp()
    {
        $accountModel = new AccountModels();

        $adminCount = $accountModel->getAdminCount();

        return view('signUp', ['adminExists' => $adminCount > 0]);
    }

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

        if ($password != $cPassword) {
            echo "Passwords do not match!";
            return;
        }

        $model = new AccountModels();

        if ($role == 1) {

            $adminCount = $model->getAdminCount();

            if ($adminCount > 0) {
                echo "Admin already exists!";
                return;
            }
        }

        $password = hash('sha256', $password);

        $data = [
            'first_name' => $name,
            'last_name' => $lastname,
            'full_name' => $fullname,
            'username' => $username,
            'e_mail' => $email,
            'password' => $password,
            'user_role' => $role
        ];

        $result = $model->insertAccount($data);

        if ($result) {
            return redirect()->to('login');
        } else {
            echo "Signup failed!";
        }
    }
}