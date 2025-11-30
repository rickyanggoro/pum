<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        return view('auth/login');
    }

    public function login()
    {
        $session = session();
        $userModel = new UserModel();

        $username = $this->request->getPost('username');
        $password = md5($this->request->getPost('password'));

        $user = $userModel->where('username', $username)->where('password', $password)->first();

        if ($user) {
            $session->set([
                'user_id'  => $user['id'],
                'username' => $user['username'],
                'role'     => $user['role'],
                'logged_in'=> true
            ]);

            // Redirect berdasarkan role
            if ($user['role'] === 'admin') {
                return redirect()->to('admin/dashboard');
            } else {
                return redirect()->to('organisasi/dashboard');
            }

        } else {
            return redirect()->back()->with('error', 'Username atau Password salah!');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('login');
    }
}
