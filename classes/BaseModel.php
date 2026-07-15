<?php
/**
 * BaseModel.php
 * 
 * Abstract base class for all database models.
 * Provides generic CRUD operations with automatic AES-256-CBC encryption
 * for declared sensitive fields.
 * 
 * OOP Concepts:
 *  - Abstract Class (cannot be instantiated directly)
 *  - Abstract Method (getTableName — each child MUST implement)
 *  - Inheritance (all model classes extend this)
 *  - Encapsulation (protected methods, private helpers)
 *  - Constructor (initialises the DB connection)
 */

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Encryption.php';

abstract class BaseModel
{
    // The PDO connection — shared, protected so children can access
    protected \PDO $db;

    /**
     * Each child class MUST declare which fields are encrypted.
     * Example: protected static array $encryptedFields = ['name', 'email'];
     */
    protected static array $encryptedFields = [];

    /**
     * Constructor — retrieves the singleton DB connection.
     * Demonstrates constructor and dependency injection concepts.
     */
    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Abstract method — each child must return its table name.
     * This is the abstraction contract (Abstraction concept).
     */
    abstract public function getTableName(): string;

    // -------------------------------------------------------------------------
    // CRUD Operations
    // -------------------------------------------------------------------------

    /**
     * INSERT a new row.
     * Encrypts declared fields before persisting.
     * Returns the new row's ID.
     */
    public function create(array $data): int
    {
        $data = $this->encryptFields($data);

        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));

        $sql = "INSERT INTO {$this->getTableName()} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(array_values($data));

        return (int) $this->db->lastInsertId();
    }

    /**
     * SELECT a single row by primary key ID.
     * Decrypts encrypted fields on retrieval.
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->getTableName()} WHERE id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return $this->decryptFields($row);
    }

    /**
     * SELECT all rows, with optional WHERE conditions.
     * Decrypts encrypted fields on retrieval.
     * 
     * Polymorphism: subclasses (e.g. Property) override this to add custom logic.
     */
    public function findAll(array $conditions = [], string $orderBy = 'id DESC'): array
    {
        $sql = "SELECT * FROM {$this->getTableName()}";
        $params = [];

        if (!empty($conditions)) {
            $clauses = [];
            foreach ($conditions as $column => $value) {
                $clauses[] = "{$column} = ?";
                $params[] = $value;
            }
            $sql .= ' WHERE ' . implode(' AND ', $clauses);
        }

        $sql .= " ORDER BY {$orderBy}";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        return array_map([$this, 'decryptFields'], $rows);
    }

    /**
     * UPDATE a row by ID.
     * Re-encrypts declared fields before persisting.
     */
    public function update(int $id, array $data): bool
    {
        $data = $this->encryptFields($data);

        $sets = implode(', ', array_map(fn($col) => "{$col} = ?", array_keys($data)));
        $sql = "UPDATE {$this->getTableName()} SET {$sets} WHERE id = ?";

        $params = array_values($data);
        $params[] = $id;

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * DELETE a row by ID.
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM {$this->getTableName()} WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    /**
     * COUNT all rows in the table.
     */
    public function count(array $conditions = []): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->getTableName()}";
        $params = [];

        if (!empty($conditions)) {
            $clauses = [];
            foreach ($conditions as $column => $value) {
                $clauses[] = "{$column} = ?";
                $params[] = $value;
            }
            $sql .= ' WHERE ' . implode(' AND ', $clauses);
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    // -------------------------------------------------------------------------
    // Encryption Helpers (Private — Encapsulation)
    // -------------------------------------------------------------------------

    /**
     * Encrypts the declared sensitive fields in a data array.
     */
    private function encryptFields(array $data): array
    {
        foreach (static::$encryptedFields as $field) {
            if (isset($data[$field]) && !empty($data[$field])) {
                $data[$field] = Encryption::encrypt((string) $data[$field]);
            }
        }
        return $data;
    }

    /**
     * Decrypts the declared sensitive fields in a fetched row.
     */
    protected function decryptFields(array $row): array
    {
        foreach (static::$encryptedFields as $field) {
            if (isset($row[$field]) && !empty($row[$field])) {
                $row[$field] = Encryption::decrypt((string) $row[$field]);
            }
        }
        return $row;
    }
}
