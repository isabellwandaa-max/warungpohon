<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Auth extends Controller
{
    public function login()
    {
        if (session()->get('user')) {
            return redirect()->to(base_url('owner/orders'));
        }
        return view('auth/login', ['err' => '']);
    }

    public function attempt()
    {
        $db       = db_connect();
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $user = $db->table('users')->where('username', $username)->get()->getRowArray();

        $ok = $user && (password_verify($password, $user['password']) || $user['password'] === $password);

        if (! $ok) {
            return view('auth/login', ['err' => 'Username atau password salah.']);
        }

        $db->table('users')->where('id_user', $user['id_user'])->update([
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        session()->set('user', [
            'id'       => $user['id_user'],
            'username' => $user['username'],
            'role'     => $user['role'], // 'Owner' | 'Kasir'
        ]);

        return redirect()->to(base_url('owner/orders'));
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'));
    }
}