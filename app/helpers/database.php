
<?php

class Database
{
    public static function getConnection(): PDO
    {
        require __DIR__ . '/../../config/database.php';

        if (!isset($pdo) || !$pdo instanceof PDO) {
            throw new RuntimeException('Database connection is unavailable.');
        }

        return $pdo;
    }
}
