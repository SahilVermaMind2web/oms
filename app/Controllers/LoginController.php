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

        $loginhashedPassword = hash('sha256', $password);

        $model = new AccountModels();

        // Check username
        $user = $model->where('username', $username)->first();

        if (!$user) {
            echo "Username is incorrect!";
        }
        // Check password
        elseif ($loginhashedPassword != $user['password']) {
            echo "Password is incorrect!";
        } else {
            return redirect()->to('dashboard');
        }
    }
}
