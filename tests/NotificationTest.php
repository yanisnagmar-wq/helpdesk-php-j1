<?php

use App\Entities\Client;
use App\Entities\Ticket;
use App\Entities\Comment;
use App\Contract\NotifiableInterface;
use function App\Services\displayNotification;

require_once __DIR__ . '/../autoload.php';

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$ticket = new Ticket(12, 'Connexion impossible', 'Panne réseau.', 'haute', 'ouvert', $client);
$comment = new Comment($client, 'La panne persiste.');
$ticket->addComment($comment);

assert($ticket instanceof NotifiableInterface);
assert($comment instanceof NotifiableInterface);

$expectedTicket = 'Le ticket #12 "Connexion impossible" a pour état ouvert.';
$expectedComment = 'Nouveau commentaire de Alice Martin : La panne persiste.';

assert($ticket->getNotificationMessage() === $expectedTicket);
assert($comment->getNotificationMessage() === $expectedComment);

ob_start();

foreach ([$ticket, $comment] as $item) {
    displayNotification($item);
}

$output = ob_get_clean();

assert($output === $expectedTicket . PHP_EOL . $expectedComment . PHP_EOL);

echo 'Tests des notifications réussis.' . PHP_EOL;
