<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Users extends BaseController
{
    public function new()
    {
        return view('admin/user_form', ['title' => 'Tambah pengguna', 'account' => null]);
    }

    public function create()
    {
        if (! $this->validate($this->rules(null))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data             = $this->collect();
        $data['password'] = password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT);
        $data['saldo']    = (int) ($this->request->getPost('saldo') ?: 0);

        (new UserModel())->insert($data);

        return redirect()->to('admin')->with('message', 'Pengguna ditambahkan.');
    }

    public function edit(int $id)
    {
        $account = (new UserModel())->select('id, username, role, nama, nim, saldo')->find($id);

        if ($account === null) {
            return redirect()->to('admin')->with('error', 'Pengguna tidak ditemukan.');
        }

        return view('admin/user_form', ['title' => 'Ubah pengguna', 'account' => $account]);
    }

    public function update(int $id)
    {
        $model = new UserModel();

        if ($model->find($id) === null) {
            return redirect()->to('admin')->with('error', 'Pengguna tidak ditemukan.');
        }

        if (! $this->validate($this->rules($id))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->collect();

        if ($id === (int) session()->get('user_id')) {
            $data['role'] = 'admin'; // an admin cannot lock themselves out
        }

        $password = (string) $this->request->getPost('password');
        if ($password !== '') {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $model->update($id, $data);

        return redirect()->to('admin')->with('message', 'Pengguna diperbarui.');
    }

    public function delete(int $id)
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to('admin')->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        (new UserModel())->delete($id);

        return redirect()->to('admin')->with('message', 'Pengguna dihapus.');
    }

    private function rules(?int $id): array
    {
        return [
            'username' => 'required|alpha_dash|min_length[3]|max_length[50]|is_unique[users.username,id,' . ($id ?? 0) . ']',
            'password' => ($id === null ? 'required' : 'permit_empty') . '|min_length[8]|max_length[72]',
            'role'     => 'required|in_list[' . implode(',', UserModel::ROLES) . ']',
            'nama'     => 'permit_empty|max_length[100]',
            'nim'      => 'permit_empty|alpha_numeric|max_length[30]',
            'saldo'    => 'permit_empty|is_natural|less_than_equal_to[100000000]',
        ];
    }

    private function collect(): array
    {
        return [
            'username' => trim((string) $this->request->getPost('username')),
            'role'     => (string) $this->request->getPost('role'),
            'nama'     => trim((string) $this->request->getPost('nama')) ?: null,
            'nim'      => trim((string) $this->request->getPost('nim')) ?: null,
        ];
    }
}
