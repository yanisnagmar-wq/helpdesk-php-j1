<?php

use App\Entities\Client;
use App\Entities\Ticket;

require_once __DIR__ . '/../autoload.php';

$creator = new Client(1, 'Alice Martin', 'alice@example.com');
$ticket = new Ticket(
    1,
    'Problème imprimante',
    "L'imprimante ne répond plus.",
    'normale',
    'ouvert',
    $creator
);

assert($ticket->getTitle() === 'Problème imprimante');

$ticket->changeTitle('Imprimante hors service');
assert($ticket->getTitle() === 'Imprimante hors service');

try {
    $ticket->changeTitle('   ');
    throw new RuntimeException('Le titre vide aurait dû être refusé.');
} catch (InvalidArgumentException $exception) {
    assert($ticket->getTitle() === 'Imprimante hors service');
}

try {
    $ticket->changePriority('urgente++');
    throw new RuntimeException('La priorité invalide aurait dû être refusée.');
} catch (InvalidArgumentException $exception) {
    assert($ticket->getPriority() === 'normale');
}

$ticket->changePriority('critique');
assert($ticket->getPriority() === 'critique');

$titleProperty = new ReflectionProperty(Ticket::class, 'title');
assert($titleProperty->isPrivate());

$ticket->close();
assert($ticket->getStatus() === 'ferme');

echo 'Tests de validation du jour 1 réussis.' . PHP_EOL;
