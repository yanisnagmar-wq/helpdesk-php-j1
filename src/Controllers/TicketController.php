<?php

namespace App\Controllers;

use App\Services\TicketService;
use App\Exceptions\TicketException;

class TicketController
{
    public function __construct(private TicketService $service)
    {
    }

    public function index(): array
    {
        return $this->service->getAllTickets();
    }

    public function show(int $id): array
    {
        $ticket = $this->service->getTicket($id);
        return [$ticket, $this->service->rights($ticket)];
    }

    public function submit(array $data): int
    {
        $value = fn($key) => is_string($data[$key] ?? null) ? $data[$key] : '';
        $action = $value('action');
        if ($action === 'create') {
            return $this->service->createTicket($value('title'), $value('description'), $value('priority'));
        }

        $id = filter_var($value('id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$id) {
            throw new TicketException('Identifiant invalide.');
        }
        switch ($action) {
            case 'edit':
                $this->service->edit($id, $value('title'), $value('description'), $value('priority'));
                break;
            case 'status':
                $this->service->changeStatus($id, $value('status'));
                break;
            case 'delete':
                $this->service->deleteTicket($id);
                return 0;
            default:
                throw new TicketException('Action inconnue.');
        }
        return $id;
    }
}
