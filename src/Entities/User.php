<?php

namespace App\Entities;

abstract class User
{
    public function __construct(
        private int $id,
        private string $name,
        private string $email
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getDisplayName(): string
    {
        return $this->name . ' (' . $this->getRole() . ')';
    }

    abstract public function getRole(): string;
}
