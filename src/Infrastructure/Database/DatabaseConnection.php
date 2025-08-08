<?php

declare(strict_types=1);

namespace App\Infrastructure\Database;

use PDO;
use PDOException;

/**
 * DatabaseConnection
 * 
 * Classe responsável por gerenciar a conexão com o banco de dados.
 * Suporta MySQL e SQLite.
 */
class DatabaseConnection
{
    private static ?PDO $connection = null;

    /**
     * Obtém a conexão com o banco de dados
     */
    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            self::$connection = self::createConnection();
        }

        return self::$connection;
    }

    /**
     * Cria uma nova conexão com o banco de dados
     */
    private static function createConnection(): PDO
    {
        $connection = $_ENV['DB_CONNECTION'] ?? 'mysql';
        $host = $_ENV['DB_HOST'] ?? 'localhost';
        $port = $_ENV['DB_PORT'] ?? '3306';
        $database = $_ENV['DB_DATABASE'] ?? 'clean_php_architecture';
        $username = $_ENV['DB_USERNAME'] ?? 'root';
        $password = $_ENV['DB_PASSWORD'] ?? '';

        try {
            if ($connection === 'sqlite') {
                $dsn = "sqlite:{$database}";
                $pdo = new PDO($dsn);
            } else {
                $dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";
                $pdo = new PDO($dsn, $username, $password);
            }

            // Configurações do PDO
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

            return $pdo;
        } catch (PDOException $e) {
            throw new PDOException("Erro na conexão com o banco de dados: " . $e->getMessage());
        }
    }

    /**
     * Fecha a conexão com o banco de dados
     */
    public static function closeConnection(): void
    {
        self::$connection = null;
    }
} 