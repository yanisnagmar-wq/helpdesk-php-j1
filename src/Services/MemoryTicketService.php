<?php

namespace App\Services;

use App\Entities\Ticket;
use App\Entities\User;
use App\Exceptions\TicketException;
use App\Repositories\TicketRepositoryInterface;

class MemoryTicketService
{
    private int $nextId = 1;

    public function __construct(private TicketRepositoryInterface $repository)
    {
    }

    public function createTicket(string $title, string $description, ?User $user): Ticket
    {
        if (trim($title) === '') {
            throw new TicketException('Le titre est obligatoire.');
        }
        if (trim($description) === '') {
            throw new TicketException('La description est obligatoire.');
        }
        if ($user === null) {
            throw new TicketException('Le demandeur est obligatoire.');
        }

        while ($this->repository->findById($this->nextId) !== null) {
            $this->nextId++;
        }

        $ticket = new Ticket(
            $this->nextId++,
            trim($title),
            trim($description),
            'normale',
            'ouvert',
            $user
        );
        return $this->repository->save($ticket);
    }

    public function getTicket(int $id): Ticket
    {
        return $this->repository->findById($id)
            ?? throw new TicketException("Ticket $id introuvable.");
    }

    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    public function closeTicket(int $id): Ticket
    {
        $ticket = $this->getTicket($id);
        if ($ticket->getStatus() === 'ferme') {
            throw new TicketException("Le ticket $id est déjà fermé.");
        }
        $ticket->close();
        return $this->repository->save($ticket);
    }

    public function deleteTicket(int $id): bool
    {
        if (!$this->repository->delete($id)) {
            throw new TicketException("Ticket $id introuvable.");
        }
        return true;
    }
}
