<?php

use App\Exceptions\TicketException;
use App\Services\MemoryTicketService;

require __DIR__ . '/base.php';

function expectError(callable $action, string $message): void
{
    try {
        $action();
    } catch (TicketException $error) {
        check($error->getMessage() === $message, $message);
        return;
    }
    throw new RuntimeException("Erreur attendue — $message");
}

$service = new MemoryTicketService($repo);
$t = $service->createTicket('Ordinateur en panne', 'Le poste ne démarre plus.', $user);
check($service->getTicket(1) === $t && $t->getStatus() === 'ouvert', 'Création et consultation');
check($t->getCreator() === $user, 'Demandeur associé');
expectError(fn() => $service->createTicket(' ', 'Test', $user), 'Le titre est obligatoire.');
expectError(fn() => $service->createTicket('Test', '', $user), 'La description est obligatoire.');
expectError(fn() => $service->createTicket('Test', 'Test', null), 'Le demandeur est obligatoire.');
check(count($service->getAllTickets()) === 1, 'Aucun ticket invalide enregistré');
$service->closeTicket(1);
check($service->getTicket(1)->getStatus() === 'ferme', 'Fermeture enregistrée');
expectError(fn() => $service->closeTicket(1), 'Le ticket 1 est déjà fermé.');
expectError(fn() => $service->getTicket(99), 'Ticket 99 introuvable.');
check($service->deleteTicket(1) && !$service->getAllTickets(), 'Suppression');
expectError(fn() => $service->deleteTicket(1), 'Ticket 1 introuvable.');
