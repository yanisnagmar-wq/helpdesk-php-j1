<?php

namespace App\Database;

use PDO;
use PDOException;
use RuntimeException;

class Database
{
    private static ?PDO $connection = null;

    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            $host = getenv('DB_HOST') ?: '127.0.0.1';
            $port = getenv('DB_PORT') ?: '3306';
            $name = getenv('DB_NAME') ?: 'helpdesk';
            $dsn = "mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4";

            try {
                self::$connection = new PDO($dsn, getenv('DB_USER') ?: 'root',
                    (string) getenv('DB_PASSWORD'), [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false
                    ]);
            } catch (PDOException $e) {
                error_log('Connexion PDO refusée, code ' . $e->getCode());
                throw new RuntimeException('Connexion à la base impossible.');
            }
        }
        return self::$connection;
    }
}
