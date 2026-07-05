<?php

namespace App\Repositories;

use App\Models\User;

class authRepository
{
    public function register(array $data)
    {
        return User::create($data);
    }
}