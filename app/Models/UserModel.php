<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $returnType    = 'array';
    protected $allowedFields = ['username', 'password', 'role', 'saldo', 'nama', 'nim'];

    public const ROLES = ['admin', 'mahasiswa'];

    /** Never pass the password hash to a view. */
    public function listForAdmin(): array
    {
        return $this->select('id, username, role, nama, nim, saldo')->orderBy('role')->orderBy('username')->findAll();
    }
}
