<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Auth extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login(): string
    {   
    if (session()->get('logged_in')) {
        return redirect()->to(base_url('buku'));
    }

    helper(['form', 'url']);
    return view('auth/login');
    }

    public function loginProses()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->to(base_url('auth/login'))
                ->with('error', 'Email atau password salah. Silakan coba lagi.');
        }

        session()->set([
            'logged_in' => true,
            'user_id'   => $user['id'],
            'username'  => $user['username'],
            'email'     => $user['email'],
        ]);

        return redirect()->to(base_url('buku'));
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('auth/login'));
    }
}
