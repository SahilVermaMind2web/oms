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

        // Hash entered password
        $loginhashedPassword = hash('sha256', $password);

        $model = new AccountModels();

        // Find username
        $user = $model->where('username', $username)->first();

        // Check username
        if (!$user) {
            echo "Username is incorrect!";
        }

        // Check password
        elseif ($loginhashedPassword != $user['password']) {
            echo "Password is incorrect!";
        }

        // Check user role
        elseif ($user['user_role'] == 1) {
            return redirect()->to('admin-Dashboard');
        } elseif ($user['user_role'] == 2) {
            return redirect()->to('client-Dashboard');
        } else {
            echo "Invalid user role!";
        }
    }
}
