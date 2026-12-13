<?php

namespace App\Controllers;

use App\Entities\User;
use App\Exceptions\TicketException;
use App\Services\MemoryTicketService;

class MemoryTicketController
{
    public function __construct(private MemoryTicketService $ticketService)
    {
    }

    public function index(): array
    {
        return $this->ticketService->getAllTickets();
    }

    public function show(int $id): array
    {
        return $this->respond(fn() => $this->ticketService->getTicket($id));
    }

    public function create(string $title, string $description, ?User $user): array
    {
        return $this->respond(fn() => $this->ticketService->createTicket($title, $description, $user));
    }

    public function close(int $id): array
    {
        return $this->respond(fn() => $this->ticketService->closeTicket($id));
    }

    private function respond(callable $action): array
    {
        try {
            return ['ticket' => $action()];
        } catch (TicketException $error) {
            return ['error' => $error->getMessage()];
        }
    }
}
