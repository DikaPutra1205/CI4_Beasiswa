<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['username', 'password', 'nama', 'role'];
    protected $useTimestamps    = true;
    protected $returnType       = 'array';

    /**
     * Authenticate user by username and password.
     */
    public function authenticate(string $username, string $password): array|false
    {
        $user = $this->where('username', $username)->first();

        if (! $user) {
            return false;
        }

        if (! password_verify($password, $user['password'])) {
            return false;
        }

        return $user;
    }
}
