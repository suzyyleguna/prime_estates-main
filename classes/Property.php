<?php
/**
 * Property.php
 * 
 * Represents a real estate property listing.
 * Extends BaseModel — demonstrates Inheritance.
 * Overrides findAll() — demonstrates Polymorphism.
 * 
 * OOP Concepts: Inheritance, Polymorphism, Encapsulation, Constructor
 */

require_once __DIR__ . '/BaseModel.php';

class Property extends BaseModel
{
    // Sensitive fields to be AES-encrypted in the database
    protected static array $encryptedFields = ['name', 'description', 'location'];

    // Allowed property types (encapsulated configuration)
    private array $allowedTypes = ['House', 'Apartment', 'Villa', 'Commercial', 'Land'];

    // Allowed locations
    private array $allowedLocations = [
        'Dar es Salaam', 'Arusha', 'Mwanza', 'Dodoma',
        'Zanzibar', 'Kilimanjaro', 'Bukoba', 'Katavi'
    ];

    /**
     * Constructor — calls parent constructor to initialise DB.
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Abstract method implementation (Abstraction contract).
     */
    public function getTableName(): string
    {
        return 'properties';
    }

    /**
     * Polymorphism: overrides BaseModel::findAll() to support price-range
     * and type filtering on non-encrypted columns.
     */
    public function findAll(array $conditions = [], string $orderBy = 'created_at DESC'): array
    {
        $sql = "SELECT * FROM properties WHERE 1=1";
        $params = [];

        // Filter by property_type (not encrypted)
        if (!empty($conditions['property_type'])) {
            $sql .= " AND property_type = ?";
            $params[] = $conditions['property_type'];
        }

        // Filter by owner_type (not encrypted)
        if (!empty($conditions['owner_type'])) {
            $sql .= " AND owner_type = ?";
            $params[] = $conditions['owner_type'];
        }

        // Filter by agent_id (not encrypted)
        if (isset($conditions['agent_id']) && $conditions['agent_id'] !== '') {
            $sql .= " AND agent_id = ?";
            $params[] = (int)$conditions['agent_id'];
        }

        // Filter by price range (not encrypted)
        if (!empty($conditions['price_range'])) {
            switch ($conditions['price_range']) {
                case '0-20M':
                    $sql .= " AND price < 20000000";
                    break;
                case '20M-40M':
                    $sql .= " AND price BETWEEN 20000000 AND 40000000";
                    break;
                case '40M-60M':
                    $sql .= " AND price BETWEEN 40000000 AND 60000000";
                    break;
                case '60M-80M':
                    $sql .= " AND price BETWEEN 60000000 AND 80000000";
                    break;
                case '80M+':
                    $sql .= " AND price > 80000000";
                    break;
            }
        }

        $sql .= " ORDER BY {$orderBy}";

        if (!empty($conditions['limit'])) {
            $sql .= " LIMIT " . (int)$conditions['limit'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        // Decrypt the encrypted fields for each row
        return array_map([$this, 'decryptFields'], $rows);
    }

    /**
     * Search properties by location (encrypted), type, and price.
     * For location: fetches all, then filters by decrypted value.
     */
    public function search(string $location = '', string $type = '', string $priceRange = ''): array
    {
        $conditions = [];

        if (!empty($type)) {
            $conditions['property_type'] = $type;
        }

        if (!empty($priceRange)) {
            $conditions['price_range'] = $priceRange;
        }

        $properties = $this->findAll($conditions);

        // Filter by location in PHP (since location is encrypted in DB)
        if (!empty($location)) {
            $properties = array_filter($properties, function($p) use ($location) {
                return strtolower($p['location']) === strtolower($location);
            });
        }

        return array_values($properties);
    }

    /**
     * Returns distinct, decrypted locations from the DB.
     */
    public function getDistinctLocations(): array
    {
        $stmt = $this->db->query("SELECT DISTINCT location FROM properties WHERE location IS NOT NULL");
        $rows = $stmt->fetchAll(\PDO::FETCH_COLUMN);

        $locations = [];
        foreach ($rows as $loc) {
            $decrypted = Encryption::decrypt($loc);
            if (!empty($decrypted) && !in_array($decrypted, $locations)) {
                $locations[] = $decrypted;
            }
        }

        sort($locations);
        return $locations;
    }

    /**
     * Getter — returns the list of allowed property types.
     * Encapsulation: private data exposed via a public getter.
     */
    public function getAllowedTypes(): array
    {
        return $this->allowedTypes;
    }

    /**
     * Getter — returns the list of allowed locations.
     */
    public function getAllowedLocations(): array
    {
        return $this->allowedLocations;
    }

    /**
     * Validates property data before saving.
     * Returns an array of error messages (empty = valid).
     */
    public function validate(array $data): array
    {
        $errors = [];

        if (empty(trim($data['name'] ?? ''))) {
            $errors[] = 'Property name is required.';
        }

        if (empty($data['location']) || !in_array($data['location'], $this->allowedLocations)) {
            $errors[] = 'A valid location must be selected.';
        }

        if (empty($data['property_type']) || !in_array($data['property_type'], $this->allowedTypes)) {
            $errors[] = 'A valid property type must be selected.';
        }

        if (!isset($data['price']) || !is_numeric($data['price']) || $data['price'] <= 0) {
            $errors[] = 'A valid price is required.';
        }

        if (empty(trim($data['description'] ?? ''))) {
            $errors[] = 'Description is required.';
        }

        return $errors;
    }

    /**
     * Fetch properties belonging to a specific agent.
     */
    public function findByAgent(int $agentId): array
    {
        return $this->findAll(['agent_id' => $agentId]);
    }

    /**
     * Mark a property as sold.
     */
    public function markSold(int $id): bool
    {
        return $this->update($id, ['status' => 'sold']);
    }
}
