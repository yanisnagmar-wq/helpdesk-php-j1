<?php

namespace App\Repositories;

use App\Entities\Ticket;

class InMemoryTicketRepository implements TicketRepositoryInterface
{
    private array $tickets = [];

    public function save(Ticket $ticket): Ticket
    {
        $id = $ticket->getId();
        $this->tickets[$id] = $ticket;
        return $ticket;
    }

    public function findById(int $id): ?Ticket
    {
        return $this->tickets[$id] ?? null;
    }

    public function findAll(): array
    {
        return array_values($this->tickets);
    }

    public function delete(int $id): bool
    {
        if (!isset($this->tickets[$id])) {
            return false;
        }
        unset($this->tickets[$id]);
        return true;
    }
}
