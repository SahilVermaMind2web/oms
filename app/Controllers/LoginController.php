<?php

namespace App\Controllers;

use App\Models\AccountModels;

class LoginController extends BaseController
{
    public function login()
    {
        return view('login');
    }

    public function submit()
    {
        $username = $this->request->getPost('uname');
        $password = $this->request->getPost('password');

        if (empty($username) || empty($password)) {
            echo "Please enter username and password!";
            return;
        }

        if (!is_string($username) || !is_string($password)) {
            echo "Invalid input!";
            return;
        }

        $username = trim($username);

        $loginhashedPassword = hash('sha256', $password);

        $model = new AccountModels();


        $user = $model->getUserByUsername($username);


        if (!$user) {
            echo "Username is incorrect!";
        } elseif (!isset($user['password']) || $loginhashedPassword != $user['password']) {
            echo "Password is incorrect!";
        } elseif (isset($user['user_role']) && $user['user_role'] == 1) {
            return redirect()->to('admin-Dashboard');
        } elseif (isset($user['user_role']) && $user['user_role'] == 2) {
            return redirect()->to('client-Dashboard');
        } else {
            echo "Invalid user role!";
        }
    }
}
