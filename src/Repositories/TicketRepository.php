<?php

namespace App\Repositories;

use App\Database\Database;
use App\Entities\Account;
use App\Entities\Ticket;
use PDO;

class TicketRepository implements TicketRepositoryInterface
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    private function read(string $filter, array $params): array
    {
        $sql = 'SELECT t.*, u.firstname, u.lastname, u.email, u.role
                FROM tickets t JOIN users u ON u.id = t.user_id '
                . $filter . ' ORDER BY t.created_at DESC, t.id DESC';
        $query = $this->pdo->prepare($sql);
        $query->execute($params);
        $tickets = [];
        while ($row = $query->fetch()) {
            $author = new Account(['id' => $row['user_id']] + $row);
            $tickets[] = new Ticket((int) $row['id'], $row['title'], $row['description'],
                $row['priority'], $row['status'], $author);
        }
        return $tickets;
    }

    public function findAll(): array
    {
        return $this->read('', []);
    }

    public function findById(int $id): ?Ticket
    {
        return $this->read('WHERE t.id = ?', [$id])[0] ?? null;
    }

    public function findByUserId(int $userId): array
    {
        return $this->read('WHERE t.user_id = ?', [$userId]);
    }

    private function values(Ticket $ticket): array
    {
        return [$ticket->getTitle(), $ticket->getDescription(), $ticket->getPriority(), $ticket->getStatus()];
    }

    public function create(Ticket $ticket): int
    {
        $query = $this->pdo->prepare('INSERT INTO tickets (title, description, priority, status, user_id)
            VALUES (?, ?, ?, ?, ?)');
        $query->execute([...$this->values($ticket), $ticket->getCreator()->getId()]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(Ticket $ticket): bool
    {
        $query = $this->pdo->prepare('UPDATE tickets SET title=?, description=?, priority=?, status=? WHERE id=?');
        $query->execute([...$this->values($ticket), $ticket->getId()]);
        return $query->rowCount() > 0 || $this->findById($ticket->getId()) !== null;
    }

    public function save(Ticket $ticket): Ticket
    {
        $id = $ticket->getId();
        if ($id === 0) {
            $id = $this->create($ticket);
        } else {
            $this->update($ticket);
        }
        return $this->findById($id) ?? throw new \RuntimeException('Ticket introuvable.');
    }

    public function delete(int $id): bool
    {
        $query = $this->pdo->prepare('DELETE FROM tickets WHERE id = ?');
        $query->execute([$id]);
        return $query->rowCount() > 0;
    }
}
