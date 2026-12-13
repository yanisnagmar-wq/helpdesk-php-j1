<?php

namespace App\Entities;

class Account extends User
{
    public function __construct(array $row)
    {
        parent::__construct((int) $row['id'], $row['firstname'] . ' ' . $row['lastname'], $row['email']);
        $this->role = $row['role'];
    }

    private string $role;

    public function getRole(): string
    {
        return $this->role;
    }
}
