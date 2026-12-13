<?php

use App\Entities\Client;
use App\Entities\Technician;
use App\Entities\Ticket;
use App\Entities\Comment;

require_once __DIR__ . '/../autoload.php';

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');

$ticket = new Ticket(
    1,
    'Problème de connexion Wi-Fi',
    "Le poste se déconnecte du réseau plusieurs fois par jour.",
    'haute',
    'ouvert',
    $client
);

$ticket->assignTo($technician);
$ticket->addComment(new Comment($client, 'Le problème a commencé ce matin.'));
$ticket->addComment(new Comment($technician, 'Je vais vérifier le poste.'));

$ticket->display();
