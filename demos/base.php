<?php

use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;

require __DIR__ . '/../autoload.php';

$user = new Client(1, 'Yanis', 'yanis@example.com');
$repo = new InMemoryTicketRepository();

function check(bool $result, string $test): void
{
    if (!$result) {
        throw new RuntimeException("Échec du test — $test");
    }
    echo "OK — $test", PHP_EOL;
}
