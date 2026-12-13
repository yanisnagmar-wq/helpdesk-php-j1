<?php

use App\Entities\Client;
use App\Entities\Ticket;

require_once __DIR__ . '/autoload.php';

$creator = new Client(1, 'Alice Martin', 'alice@example.com');

$ticket1 = new Ticket(
    1,
    'Ordinateur ne démarre plus',
    "L'écran reste noir quand j'appuie sur le bouton de démarrage.",
    'haute',
    'ouvert',
    $creator
);

$ticket2 = new Ticket(
    2,
    'Problème de connexion Wi-Fi',
    "L'ordinateur se déconnecte du réseau Wi-Fi.",
    'normale',
    'ouvert',
    $creator
);

$ticket3 = new Ticket(
    3,
    'Accès à la messagerie impossible',
    "Un message d'erreur apparaît à la connexion.",
    'critique',
    'ouvert',
    $creator
);

$tickets = [$ticket1, $ticket2, $ticket3];

echo 'Tickets avant les modifications' . PHP_EOL . PHP_EOL;

foreach ($tickets as $ticket) {
    $ticket->display();
    echo PHP_EOL;
}

$ticket1->changePriority('critique');
$ticket2->changeTitle('Connexion Wi-Fi instable');
$ticket3->close();

echo 'Tickets après les modifications' . PHP_EOL . PHP_EOL;

foreach ($tickets as $ticket) {
    $ticket->display();
    echo PHP_EOL;
}
