<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;

class Auth extends BaseController
{
    public function index()
    {
        return view('admin/login');
    }

    public function login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // login sederhana
        if ($username == 'admin' && $password == 'admin123') {

            session()->set([
                'login' => true,
                'username' => $username
            ]);

            return redirect()->to('/admin/dashboard');
        }

        return redirect()->back()->with('error', 'Login gagal');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/admin');
    }
}