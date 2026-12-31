<?php

namespace App\Controllers;

use App\Models\AccountModels;

class SignUpController extends BaseController
{
    public function signUp()
    {
        $accountModel = new AccountModels();

        $adminCount = $accountModel->getAdminCount();

        if (!is_numeric($adminCount)) {
            $adminCount = 0;
        }

        return view('signUp', ['adminExists' => $adminCount > 0]);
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

        // Check empty fields
        if (
            empty($name) || empty($lastname) || empty($email) || empty($username) || empty($password) || empty($cPassword) || empty($role)
        ) {
            echo "Please fill all fields!";
            return;
        }

        // Check input types
        if (
            !is_string($name) || !is_string($lastname) || !is_string($email) || !is_string($username) || !is_string($password) || !is_string($cPassword)
        ) {
            echo "Invalid input!";
            return;
        }

        $name = trim($name);
        $lastname = trim($lastname);
        $email = trim($email);
        $username = trim($username);

        $fullname = $name . " " . $lastname;

        // Check role
        if (!in_array($role, ['1', '2', 1, 2])) {
            echo "Invalid user role!";
            return;
        }

        // Check password
        if ($password != $cPassword) {
            echo "Passwords do not match!";
            return;
        }

        $model = new AccountModels();

        // Check whether admin already exists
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