<?php

use App\Controllers\TicketController;
use App\Services\TicketService;

require __DIR__ . '/base.php';

$controller = new TicketController(new TicketService($repo));
check($controller->index() === [], 'Liste vide');
$t = $controller->create('Wi-Fi', 'Connexion impossible', $user)['ticket'];
check($controller->index() === [$t], 'Création et liste');
check($controller->show(1)['ticket'] === $t, 'Détail');
check($controller->show(99)['error'] === 'Ticket 99 introuvable.', 'Ticket absent');
check(isset($controller->create('', 'Test', $user)['error']), 'Titre vide refusé');
check($controller->close(1)['ticket']->getStatus() === 'ferme', 'Fermeture');
check(isset($controller->close(1)['error']), 'Deuxième fermeture refusée');
