<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('user_id')) {
            return redirect()->to('dashboard');
        }

        return view('auth/login');
    }

    public function attempt()
    {
        $rules = [
            'username' => 'required|max_length[50]',
            'password' => 'required|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Isi username dan password.');
        }

        $users    = new UserModel();
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');
        $user     = $users->where('username', $username)->first();

        if (! $user || ! $this->passwordMatches($user, $password)) {
            return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
        }

        $session = session();
        $session->regenerate(true);
        $session->set([
            'user_id'  => (int) $user['id'],
            'username' => $user['username'],
            'nama'     => $user['nama'] ?: $user['username'],
            'role'     => $user['role'],
        ]);

        return redirect()->to('dashboard');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/')->with('message', 'Anda sudah keluar.');
    }

    /**
     * Checks the password. Accounts created by the old version stored plain
     * text; those are verified once and immediately re-saved as a hash.
     */
    private function passwordMatches(array $user, string $password): bool
    {
        $stored = (string) $user['password'];

        if (password_get_info($stored)['algo'] !== null) {
            if (! password_verify($password, $stored)) {
                return false;
            }

            if (password_needs_rehash($stored, PASSWORD_DEFAULT)) {
                (new UserModel())->update($user['id'], ['password' => password_hash($password, PASSWORD_DEFAULT)]);
            }

            return true;
        }

        if ($stored === '' || ! hash_equals($stored, $password)) {
            return false;
        }

        (new UserModel())->update($user['id'], ['password' => password_hash($password, PASSWORD_DEFAULT)]);

        return true;
    }
}
