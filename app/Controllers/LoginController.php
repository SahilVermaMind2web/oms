<?php

namespace App\Controllers;

class LoginController extends BaseController
{
    public function login()
    {
        return view('login');
    }
    public function submit()
    {
        $username = $this->request->getpost('uname');
        $password = $this->request->getpost('password');
        echo "Username: " . htmlspecialchars($username);
        echo "Password: " . ($password);
    }
}
