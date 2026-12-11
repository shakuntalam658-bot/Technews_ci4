<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function signup()
    {
        return view('signup');
    }

    public function register()
    {
        $userModel = new UserModel();

        $name = $this->request->getPost('name');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Check email
        $existingUser = $userModel->where('email', $email)->first();

        if ($existingUser) {
            return "Email already registered!";
        }

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Save user
        $data = [
            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword
        ];

        $userModel->insert($data);

        session()->set([
            'user_id' => $userModel->getInsertID(),
            'user_name' => $name,
            'user_email' => $email,
            'isLoggedIn' => true
        ]);

        return redirect()->to('/dashboard');
    }

    public function login()
    {
        return view('login');
    }

    public function authenticate()
    {
        $userModel = new UserModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $userModel->where('email', $email)->first();

        if (!$user) {
            return "Invalid email or password!";
        }

        // Check hashed password
        if (password_verify($password, $user['password'])) {

            session()->set([
                'user_id' => $user['id'],
                'user_name' => $user['name'],
                'user_email' => $user['email'],
                'isLoggedIn' => true
            ]);

          return redirect()->to('/dashboard');
        }

        return "Invalid email or password!";
    }
    public function dashboard()
    {
         if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        return view('dashboard');
    }
    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
    
}
