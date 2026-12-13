<?php

namespace App\Services;

use App\Entities\Account;
use App\Exceptions\FieldException;
use App\Entities\Ticket;
use App\Exceptions\TicketException;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;

class TicketService
{
    public const PRIORITIES = ['low', 'normal', 'high', 'urgent'];
    public const STATUSES = ['open', 'in_progress', 'waiting', 'closed'];

    public function __construct(
        private TicketRepository $tickets,
        private UserRepository $users,
        private Account $actor
    ) {
    }

    private function clean(string $value): string
    {
        return preg_replace('/^[\s\p{Z}]+|[\s\p{Z}]+$/u', '', $value) ?? '';
    }

    private function validate(string $title, string $description, string $priority): void
    {
        if (!preg_match('/^.{1,180}$/usD', $title)) {
            throw new FieldException('title', 'Le titre doit contenir entre 1 et 180 caractères.');
        }
        if (strlen($description) > 65535 || !preg_match('/^.{10,}/us', $description)) {
            throw new FieldException('description', 'La description doit contenir au moins 10 caractères et au plus 65 535 octets.');
        }
        if (!in_array($priority, self::PRIORITIES, true)) {
            throw new FieldException('priority', 'Priorité invalide.');
        }
    }

    public function createTicket(string $title, string $description, string $priority): int
    {
        $title = $this->clean($title);
        $description = $this->clean($description);
        $this->validate($title, $description, $priority);
        if (!$this->users->findById($this->actor->getId())) {
            throw new TicketException('Auteur inconnu.');
        }
        return $this->tickets->create(new Ticket(0, $title, $description, $priority, 'open', $this->actor));
    }

    public function getAllTickets(): array
    {
        if (in_array($this->actor->getRole(), ['technician', 'admin'], true)) {
            return $this->tickets->findAll();
        }
        return $this->tickets->findByUserId($this->actor->getId());
    }

    public function rights(Ticket $ticket): array
    {
        $owner = $ticket->getCreator()->getId() === $this->actor->getId();
        $admin = $this->actor->getRole() === 'admin';
        $staff = $admin || $this->actor->getRole() === 'technician';
        return ['read' => $owner || $staff, 'edit' => $owner || $admin,
            'status' => $staff, 'delete' => $admin];
    }

    public function getTicket(int $id, string $action = 'read'): Ticket
    {
        $ticket = $this->tickets->findById($id);
        if (!$ticket || empty($this->rights($ticket)[$action])) {
            throw new TicketException('Ticket introuvable ou accès refusé.', 403);
        }
        return $ticket;
    }

    public function edit(int $id, string $title, string $description, string $priority): void
    {
        $ticket = $this->getTicket($id, 'edit');
        $this->validate($this->clean($title), $this->clean($description), $priority);
        $updated = new Ticket($id, $this->clean($title), $this->clean($description), $priority,
            $ticket->getStatus(), $ticket->getCreator());
        if (!$this->tickets->update($updated)) {
            throw new TicketException('Le ticket a été supprimé entre-temps.');
        }
    }

    public function changeStatus(int $id, string $status): void
    {
        $ticket = $this->getTicket($id, 'status');
        if (!in_array($status, self::STATUSES, true)) {
            throw new FieldException('status', 'Statut invalide.');
        }
        if ($status === 'closed' && $ticket->getStatus() === 'closed') {
            throw new FieldException('status', 'Ce ticket est déjà fermé.');
        }
        $ticket->changeStatus($status);
        if (!$this->tickets->update($ticket)) {
            throw new TicketException('Le ticket a été supprimé entre-temps.');
        }
    }

    public function deleteTicket(int $id): void
    {
        $this->getTicket($id, 'delete');
        if (!$this->tickets->delete($id)) {
            throw new TicketException('Ticket introuvable.');
        }
    }
}
