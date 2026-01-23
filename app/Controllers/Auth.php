<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function proses_login()
    {
        $model = new UserModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // 1. Cek User ada gak?
        $user = $model->where('username', $username)->first();

        if ($user) {
            // 2. Cek Password
            if (password_verify($password, $user['password'])) {
                // 3. Set Session (Tiket Masuk)
                $sessData = [
                    'id'       => $user['id'],
                    'username' => $user['username'],
                    'role'     => $user['role'],
                    'nama'     => $user['nama_lengkap'],
                    'isLoggedIn' => true
                ];
                session()->set($sessData);

                // 4. Arahkan sesuai Role (Opsional, bisa ke dashboard semua)
                return redirect()->to('/dashboard');
            }
        }

        return redirect()->back()->with('error', 'Username atau Password salah!');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}