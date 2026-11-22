<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session('logged_in')) {
            return redirect()->to('/kegiatan');
        }
        return view('auth/login');
    }

    public function proses()
    {
        $input = [
            'email'    => trim((string) $this->request->getPost('email')),
            'password' => (string) $this->request->getPost('password'),
        ];

        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validateData($input, $rules)) {
            return redirect()->back()->withInput()
                ->with('error', 'Periksa email dan password.');
        }

        $user = (new UserModel())->where('email', $input['email'])->first();

        if (! $user || ! password_verify($input['password'], $user['password'])) {
            return redirect()->back()->withInput()
                ->with('error', 'Email atau password salah.');
        }

        session()->regenerate();
        session()->set([
            'user_id'   => (int) $user['id'],
            'nama'      => $user['nama'],
            'role'      => $user['role'],
            'logged_in' => true,
        ]);

        return redirect()->to('/kegiatan');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
