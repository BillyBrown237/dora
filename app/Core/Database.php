<?php

namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $pdo = null;

    public static function get(): PDO
    {
        if (self::$pdo === null) {
            $c = require BASE_PATH . '/config/database.php';
            try {
                self::$pdo = new PDO(
                    "mysql:host={$c['host']};dbname={$c['dbname']};charset=utf8mb4",
                    $c['username'],
                    $c['password'],
                    [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES   => false,
                    ]
                );
            } catch (PDOException $e) {
                http_response_code(500);
                echo '<h2>Erreur de connexion à la base de données</h2><p>' . htmlspecialchars($e->getMessage()) . '</p>';
                exit;
            }
        }
        return self::$pdo;
    }
}
