<?php

use App\Database\Database;

if (PHP_SAPI !== 'cli') {
    exit;
}
require __DIR__ . '/../autoload.php';

try {
    $pdo = Database::getConnection();
    if ($pdo !== Database::getConnection() || (int) $pdo->query('SELECT 1')->fetchColumn() !== 1) {
        throw new RuntimeException();
    }
    echo 'Connexion MySQL réussie. Même instance PDO réutilisée.', PHP_EOL;
} catch (Throwable $e) {
    exit("Connexion à la base impossible.\n");
}
