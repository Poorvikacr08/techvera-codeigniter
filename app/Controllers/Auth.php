<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function signup()
    {
        return view('signup', ['message' => '']);
    }

    public function saveSignup()
    {
        $userModel = new UserModel();

        $username = $this->request->getPost('username');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $existing = $userModel->where('username', $username)->first();

        if ($existing) {
            return view('signup', ['message' => 'Username already taken. Please choose another.']);
        }

        $userModel->insert([
            'username' => $username,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        return view('signup', ['message' => 'Account created. You can now login.']);
    }

    public function login()
    {
        return view('login', ['message' => '']);
    }

    public function checkLogin()
    {
        $userModel = new UserModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $userModel->where('username', $username)->first();

        if ($user && password_verify($password, $user['password'])) {
            session()->set('username', $user['username']);
            return redirect()->to(site_url('posts'));
        }

        return view('login', ['message' => 'Wrong username or password.']);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('login'));
    }

    public function forgot()
    {
        return view('forgot', ['message' => '']);
    }

    public function resetPassword()
    {
        $userModel = new UserModel();

        $username = $this->request->getPost('username');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $userModel->where('username', $username)->where('email', $email)->first();

        if ($user) {
            $userModel->update($user['id'], [
                'password' => password_hash($password, PASSWORD_DEFAULT),
            ]);

            return view('forgot', ['message' => 'Password changed. You can now login.']);
        }

        return view('forgot', ['message' => 'Username and email do not match.']);
    }
}