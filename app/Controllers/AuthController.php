<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function loginForm()
    {
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    public function login()
    {
        // Validasi input CSRF & Required
        $rules = [
            'username' => 'required|trim',
            'password' => 'required'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $username = $this->request->getPost('username');
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->authenticate($username, $password);

        if ($user) {
            // Security: Regenerate session id to prevent session fixation attacks
            $this->session->regenerate();

            $sessionData = [
                'user_id'    => $user['id'],
                'username'   => $user['username'],
                'nama'       => $user['nama'],
                'role'       => $user['role'],
                'isLoggedIn' => true,
            ];
            
            $this->session->set($sessionData);

            // Redirect if URL was saved in filter
            $redirectUrl = $this->session->getFlashdata('redirect_url') ?? '/dashboard';
            return redirect()->to($redirectUrl)->with('success', 'Selamat datang kembali, ' . esc($user['nama']) . '!');
        }

        // Login failed
        return redirect()->back()->withInput()->with('error', 'Username atau password tidak valid.');
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah berhasil logout.');
    }
}
