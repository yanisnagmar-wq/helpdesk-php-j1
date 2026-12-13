<?php

use App\Repositories\UserRepository;

if (PHP_SAPI !== 'cli') {
    exit;
}
require __DIR__ . '/../autoload.php';
$users = new UserRepository();
foreach (['alice'=>'user', 'luc'=>'user', 'lea'=>'technician', 'sam'=>'admin'] as $name => $role) {
    $email = $name . '@example.com';
    if ($users->findByEmail($email)) {
        echo "$email existe déjà, compte inchangé.", PHP_EOL;
        continue;
    }
    $password = bin2hex(random_bytes(10));
    $users->create(ucfirst($name), 'Martin', $email, $password, $role);
    echo "$role | $email | $password", PHP_EOL;
}
