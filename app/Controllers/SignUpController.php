<?php

namespace App\Controllers;

class SignUpController extends BaseController
{
    public function signUp()
    {
        return view('signUp');
    }
    public function submit()
    {
        $name = $this->request->getpost('name');
        $lastname = $this->request->getpost('lname');
        $email = $this->request->getpost('email');
        $username = $this->request->getpost('uname');
        $password = $this->request->getpost('password');

        echo "First Name: " . htmlspecialchars($name) . "<br>";
        echo "Last Name: " . htmlspecialchars($lastname) . "<br>";
        echo "E-Mail: " . htmlspecialchars($email) . "<br>";
        echo "Username: " . htmlspecialchars($username) . "<br>";
        // echo "Password: " . password_hash($password, PASSWORD_DEFAULT);
    }
}
