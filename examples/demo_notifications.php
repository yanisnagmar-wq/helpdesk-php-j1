<?php

require_once __DIR__ . '/../src/Client.php';
require_once __DIR__ . '/../src/Ticket.php';
require_once __DIR__ . '/../src/Service/notification.php';

$client = new Client(1, 'Alice Martin', 'alice@example.com');

$ticket = new Ticket(
    12,
    'Connexion impossible',
    "Le poste ne se connecte plus au réseau.",
    'haute',
    'ouvert',
    $client
);

$comment = new Comment($client, 'Le problème persiste après redémarrage.');
$ticket->addComment($comment);

$items = [$ticket, $comment];

foreach ($items as $item) {
    displayNotification($item);
}