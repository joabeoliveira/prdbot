<?php

namespace App\Config;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $connection = null;

    /**
     * Get database connection instance (Singleton pattern)
     */
    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            try {
                $host = $_ENV['DB_HOST'] ?? getenv('DB_HOST');
                $dbname = $_ENV['DB_NAME'] ?? getenv('DB_NAME');
                $user = $_ENV['DB_USER'] ?? getenv('DB_USER');
                $pass = $_ENV['DB_PASS'] ?? getenv('DB_PASS');
                $port = $_ENV['DB_PORT'] ?? getenv('DB_PORT') ?? '5432';

                $dsn = "pgsql:host={$host};port={$port};dbname={$dbname}";
                
                self::$connection = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::ATTR_PERSISTENT => false,
                ]);
            } catch (PDOException $e) {
                error_log("Database Connection Error: " . $e->getMessage());
                throw new \Exception("Could not connect to database. Please check your configuration.");
            }
        }

        return self::$connection;
    }

    /**
     * Close database connection
     */
    public static function closeConnection(): void
    {
        self::$connection = null;
    }
}
