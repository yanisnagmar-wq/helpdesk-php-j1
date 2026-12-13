<?php

use App\Entities\Client;
use App\Entities\Technician;

require_once __DIR__ . '/../autoload.php';

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');

foreach ([$client, $technician] as $user) {
    echo $user->getDisplayName() . ' - ' . $user->getEmail() . PHP_EOL;
}

echo 'Spécialité : ' . $technician->getSpeciality() . PHP_EOL;
