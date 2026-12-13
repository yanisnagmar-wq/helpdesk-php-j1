<?php

use App\Entities\User;
use App\Entities\Client;
use App\Entities\Technician;

require_once __DIR__ . '/../autoload.php';

$userClass = new ReflectionClass(User::class);
assert(!$userClass->isInstantiable(), 'User doit être abstraite.');

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');

assert($client instanceof User);
assert($client->getId() === 1);
assert($client->getName() === 'Alice Martin');
assert($client->getEmail() === 'alice@example.com');
assert($client->getRole() === 'Client');
assert($client->getDisplayName() === 'Alice Martin (Client)');

assert($technician instanceof User);
assert($technician->getId() === 2);
assert($technician->getName() === 'Karim Dupont');
assert($technician->getEmail() === 'karim@example.com');
assert($technician->getRole() === 'Technicien');
assert($technician->getSpeciality() === 'Réseau');
assert($technician->getDisplayName() === 'Karim Dupont (Technicien)');

echo 'Tests de l’héritage réussis.' . PHP_EOL;
