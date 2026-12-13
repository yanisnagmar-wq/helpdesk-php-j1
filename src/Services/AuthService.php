<?php

namespace App\Services;

use App\Repositories\UserRepository;

class AuthService
{
    public function __construct(private UserRepository $users)
    {
    }

    public function authenticate(string $email, string $password): ?array
    {
        $user = $this->users->findByEmail(trim($email));
        if (!$user || !password_verify($password, $user['password'])) {
            return null;
        }
        unset($user['password'], $user['created_at']);
        return $user;
    }
}
