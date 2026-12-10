<?php

require_once __DIR__ . '/../src/Ticket.php';

$ticket = new Ticket(
    1,
    'Problème imprimante',
    "L'imprimante ne répond plus.",
    'normale',
    'ouvert'
);

echo 'Titre initial : ' . $ticket->getTitle() . PHP_EOL;

$ticket->changeTitle('Imprimante hors service');
echo 'Nouveau titre : ' . $ticket->getTitle() . PHP_EOL;

try {
    $ticket->changeTitle('');
} catch (InvalidArgumentException $exception) {
    echo 'Titre refusé : ' . $exception->getMessage() . PHP_EOL;
}

try {
    $ticket->changePriority('urgente++');
} catch (InvalidArgumentException $exception) {
    echo 'Priorité refusée : ' . $exception->getMessage() . PHP_EOL;
}

$ticket->changePriority('critique');
echo 'Nouvelle priorité : ' . $ticket->getPriority() . PHP_EOL;

try {
    echo $ticket->title;
} catch (Error $error) {
    echo 'Accès direct à la propriété privée refusé.' . PHP_EOL;
}

