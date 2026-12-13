<?php

namespace App\Repositories;

use App\Database\Database;
use PDO;

class UserRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function findByEmail(string $email): ?array
    {
        $query = $this->pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $query->execute([$email]);
        return $query->fetch() ?: null;
    }

    public function findById(int $id): ?array
    {
        $query = $this->pdo->prepare('SELECT id, firstname, lastname, email, role FROM users WHERE id = ?');
        $query->execute([$id]);
        return $query->fetch() ?: null;
    }

    public function create(string $first, string $last, string $email, string $password, string $role): int
    {
        $query = $this->pdo->prepare('INSERT INTO users (firstname, lastname, email, password, role)
            VALUES (?, ?, ?, ?, ?)');
        $query->execute([$first, $last, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
        return (int) $this->pdo->lastInsertId();
    }
}
