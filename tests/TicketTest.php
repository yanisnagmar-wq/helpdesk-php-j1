<?php

use App\Entities\Client;
use App\Entities\Technician;
use App\Entities\Ticket;
use App\Entities\Comment;

require_once __DIR__ . '/../autoload.php';

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');
$ticket = new Ticket(1, 'Problème Wi-Fi', 'Connexion instable.', 'haute', 'ouvert', $client);

assert($ticket->getCreator() === $client, 'Créateur incorrect.');
assert($ticket->getAssignedTechnician() === null, 'Le ticket doit être libre au départ.');

$ticket->assignTo($technician);
assert($ticket->getAssignedTechnician() === $technician, 'Affectation incorrecte.');

$ticket->unassign();
assert($ticket->getAssignedTechnician() === null, 'Le retrait de l’affectation a échoué.');

assert($ticket->getComments() === [], 'Le ticket ne doit avoir aucun commentaire au départ.');

$comment1 = new Comment($client, 'La connexion coupe régulièrement.');
$comment2 = new Comment($technician, 'Je vais vérifier le réseau.');
$ticket->addComment($comment1);
$ticket->addComment($comment2);

$comments = $ticket->getComments();

assert(count($comments) === 2, 'Deux commentaires sont attendus.');
assert($comments === [$comment1, $comment2], 'Les commentaires récupérés sont incorrects.');

echo 'Tests des relations réussis.' . PHP_EOL;
