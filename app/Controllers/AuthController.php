<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class AuthController extends BaseController
{
    protected $helpers = ['form'];
    public function register()
    {
        if ($this->request->getMethod() === 'GET' || $this->request->getMethod() === 'get') {
            return view('auth/register');
        }

        $rules = [
            'username'         => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'password'         => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]'
        ];

        if (!$this->validate($rules)) {
            return view('auth/register', ['validation' => $this->validator]);
        }

        $userModel = new UserModel();
        $userModel->save([
            'username'      => $this->request->getPost('username'),
            'email'         => $this->request->getPost('email'),
            'password_hash' => password_hash((string)$this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'          => 'user'
        ]);

        return redirect()->to('/login')->with('success', 'Registration successful! Please log in.');
    }

   public function login()
    {
        if ($this->request->getMethod() === 'GET' || $this->request->getMethod() === 'get') {
            return view('auth/login');
        }

        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            return view('auth/login', ['validation' => $this->validator]);
        }

        $userModel = new \App\Models\UserModel();
        $user = $userModel->where('email', $this->request->getPost('email'))->first();

        if ($user && password_verify((string)$this->request->getPost('password'), $user['password_hash'])) {
            $sessionData = [
                'user_id'            => $user['user_id'],
                'username'           => $user['username'],
                'role'               => $user['role'],
                'is_verified_seller' => $user['is_verified_seller'],
                'isLoggedIn'         => true
            ];
            session()->set($sessionData);
            
            // --- NEW REDIRECT LOGIC ---
            // Check if the user is an admin
            if ($user['role'] === 'admin') {
                return redirect()->to('/admin/dashboard')->with('success', 'Welcome to the Admin Portal!');
            }
            
            // If they are a normal user, send them to the main shopping page
            return redirect()->to('/')->with('success', 'Welcome back!');
            
        } else {
            return redirect()->back()->with('error', 'Invalid email or password.');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'You have been logged out.');
    }
}