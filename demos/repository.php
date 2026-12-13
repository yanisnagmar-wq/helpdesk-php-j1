<?php

use App\Entities\Ticket;

require __DIR__ . '/base.php';

$a = $repo->save(new Ticket(1, 'Ordinateur ne démarre plus', 'Écran noir', 'normale', 'ouvert', $user));
check($repo->findById(1) === $a, 'Premier ticket enregistré');
$b = $repo->save(new Ticket(2, 'Problème de connexion réseau', 'Wi-Fi indisponible', 'normale', 'ouvert', $user));
$c = new Ticket(3, 'Installation d’un logiciel', 'Installer VS Code', 'normale', 'ouvert', $user);
$c->changeStatus('en_cours');
$repo->save($c);
check($repo->findAll() === [$a, $b, $c], 'Trois tickets enregistrés');
check($repo->findById(2) === $b, 'Ticket réseau retrouvé');
check($repo->findById(99) === null, 'Identifiant inconnu');
check($repo->delete(2), 'Suppression réussie');
check($repo->findAll() === [$a, $c], 'Liste après suppression');
check(!$repo->delete(2), 'Seconde suppression refusée');
