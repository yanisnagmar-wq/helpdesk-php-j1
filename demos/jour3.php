<?php

use App\Controllers\MemoryTicketController;
use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\MemoryTicketService;

require __DIR__ . '/../autoload.php';

function afficherListe(array $tickets): void
{
    echo PHP_EOL, "Liste des tickets", PHP_EOL;
    foreach ($tickets as $ticket) {
        echo $ticket->getId(), ' — ', $ticket->getTitle(), ' — ', $ticket->getStatus(), PHP_EOL;
    }
}

$repository = new InMemoryTicketRepository();
$service = new MemoryTicketService($repository);
$controller = new MemoryTicketController($service);
$user = new Client(1, 'Yanis', 'yanis@example.com');

$first = $controller->create('Écran noir au démarrage', 'Le PC démarre sans afficher d’image.', $user);
$second = $controller->create('Problème de messagerie', 'Je ne reçois plus mes messages.', $user);
if (isset($first['error']) || isset($second['error'])) {
    throw new RuntimeException($first['error'] ?? $second['error']);
}

afficherListe($controller->index());
$id = $first['ticket']->getId();
$detail = $controller->show($id)['ticket'];
echo 'Détail du ticket ', $id, ' — ', $detail->getDescription(), PHP_EOL;
echo 'Demandeur — ', $detail->getCreator()->getName(), PHP_EOL;

$controller->close($id);
afficherListe($controller->index());
if ($controller->show($id)['ticket']->getStatus() !== 'ferme') {
    throw new RuntimeException('Fermeture non enregistrée.');
}

$result = $controller->close($id);
if (($result['error'] ?? null) !== "Le ticket $id est déjà fermé.") {
    throw new RuntimeException('La seconde fermeture aurait dû être refusée.');
}
echo 'Refus attendu — ', $result['error'], PHP_EOL;
