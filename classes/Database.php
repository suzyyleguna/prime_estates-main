<?php
/**
 * Database.php (Singleton Pattern)
 * 
 * Manages a single PDO connection shared across the entire application.
 * 
 * OOP Concepts:
 *  - Class & Object
 *  - Constructor (__construct is private to enforce Singleton)
 *  - Encapsulation (private $instance, private $pdo)
 *  - Static methods and properties
 */
class Database
{
    // Singleton instance
    private static ?Database $instance = null;

    // The PDO connection object — encapsulated, not directly accessible
    private \PDO $pdo;

    // Database credentials
    private string $host = '127.0.0.1';
    private string $dbName = 'primeestates_db';
    private string $username = 'root';
    private string $password = '';
    private string $charset = 'utf8mb4';

    /**
     * Private constructor — prevents external instantiation.
     * Establishes the PDO connection.
     */
    private function __construct()
    {
        $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset={$this->charset}";

        $options = [
            \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->pdo = new \PDO($dsn, $this->username, $this->password, $options);
        } catch (\PDOException $e) {
            // In production, log this rather than exposing the message
            die('Database connection failed. Please try again later.');
        }
    }

    /**
     * Returns the single Database instance (creates it if needed).
     * This is the Singleton access point.
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    /**
     * Returns the underlying PDO connection.
     * Encapsulation: callers get the PDO object, not a direct reference to $this->pdo.
     */
    public function getConnection(): \PDO
    {
        return $this->pdo;
    }

    /**
     * Prevent cloning to enforce Singleton.
     */
    private function __clone() {}
}
