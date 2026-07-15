<?php
/**
 * Inquiry.php
 * 
 * Represents a client inquiry (contact request) about a property.
 * Extends BaseModel — demonstrates Inheritance.
 * 
 * OOP Concepts: Inheritance, Encapsulation, Constructor
 */

require_once __DIR__ . '/BaseModel.php';

class Inquiry extends BaseModel
{
    // Client name, email, message, and admin reply are encrypted for privacy
    protected static array $encryptedFields = ['name', 'email', 'message', 'reply'];

    /**
     * Constructor — delegates to parent.
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Abstract method implementation.
     */
    public function getTableName(): string
    {
        return 'inquiries';
    }

    /**
     * Override findAll to join with properties and decrypt.
     * This polymorphic override adds the property name to each inquiry.
     */
    public function findAll(array $conditions = [], string $orderBy = 'i.created_at DESC'): array
    {
        $sql = "SELECT i.*, p.name AS property_name_enc 
                FROM inquiries i 
                LEFT JOIN properties p ON i.property_id = p.id
                ORDER BY {$orderBy}";

        $stmt = $this->db->query($sql);
        $rows = $stmt->fetchAll();

        return array_map(function($row) {
            // Decrypt inquiry fields
            $row['name']    = Encryption::decrypt($row['name'] ?? '');
            $row['email']   = Encryption::decrypt($row['email'] ?? '');
            $row['message'] = Encryption::decrypt($row['message'] ?? '');
            $row['reply']   = !empty($row['reply']) ? Encryption::decrypt($row['reply']) : '';
            // Decrypt the joined property name
            $row['property_name'] = Encryption::decrypt($row['property_name_enc'] ?? '');
            return $row;
        }, $rows);
    }

    /**
     * Get inquiries for a specific property (decrypted).
     */
    public function findByProperty(int $propertyId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM inquiries WHERE property_id = ? ORDER BY created_at DESC");
        $stmt->execute([$propertyId]);
        $rows = $stmt->fetchAll();

        return array_map([$this, 'decryptFields'], $rows);
    }

    /**
     * Validates inquiry submission data.
     * Returns an array of error messages (empty = valid).
     */
    public function validate(array $data): array
    {
        $errors = [];

        if (empty(trim($data['name'] ?? ''))) {
            $errors[] = 'Your name is required.';
        }

        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'A valid email address is required.';
        }

        if (empty(trim($data['message'] ?? '')) || strlen($data['message']) < 10) {
            $errors[] = 'Message must be at least 10 characters.';
        }

        if (empty($data['property_id']) || !is_numeric($data['property_id'])) {
            $errors[] = 'Invalid property reference.';
        }

        return $errors;
    }

    /**
     * Fetch inquiries made by a specific email address (decrypted).
     */
    public function findUserInquiries(string $email): array
    {
        $all = $this->findAll();
        return array_values(array_filter($all, function($inq) use ($email) {
            return strtolower($inq['email']) === strtolower($email);
        }));
    }

    /**
     * Fetch all inquiries that have client replies (client_replied = 1).
     */
    public function findClientReplies(array $conditions = [], string $orderBy = 'i.created_at DESC'): array
    {
        // Only return replies for ADMIN-owned properties — agent inquiries are private to agents
        $sql = "SELECT i.*, p.name AS property_name_enc 
                FROM inquiries i 
                LEFT JOIN properties p ON i.property_id = p.id
                WHERE i.client_replied = 1
                  AND (p.owner_type = 'admin' OR p.owner_type IS NULL)
                ORDER BY {$orderBy}";

        $stmt = $this->db->query($sql);
        $rows = $stmt->fetchAll();

        return array_map(function($row) {
            $row['name']    = Encryption::decrypt($row['name'] ?? '');
            $row['email']   = Encryption::decrypt($row['email'] ?? '');
            $row['message'] = Encryption::decrypt($row['message'] ?? '');
            $row['reply']   = !empty($row['reply']) ? Encryption::decrypt($row['reply']) : '';
            $row['property_name'] = Encryption::decrypt($row['property_name_enc'] ?? '');
            return $row;
        }, $rows);
    }

    /**
     * Fetch all initial inquiries (client_replied = 0).
     */
    public function findInitialInquiries(array $conditions = [], string $orderBy = 'i.created_at DESC'): array
    {
        // Only return inquiries for ADMIN-owned properties — agent inquiries are private to agents
        $sql = "SELECT i.*, p.name AS property_name_enc 
                FROM inquiries i 
                LEFT JOIN properties p ON i.property_id = p.id
                WHERE i.client_replied = 0
                  AND (p.owner_type = 'admin' OR p.owner_type IS NULL)
                ORDER BY {$orderBy}";

        $stmt = $this->db->query($sql);
        $rows = $stmt->fetchAll();

        return array_map(function($row) {
            $row['name']    = Encryption::decrypt($row['name'] ?? '');
            $row['email']   = Encryption::decrypt($row['email'] ?? '');
            $row['message'] = Encryption::decrypt($row['message'] ?? '');
            $row['reply']   = !empty($row['reply']) ? Encryption::decrypt($row['reply']) : '';
            $row['property_name'] = Encryption::decrypt($row['property_name_enc'] ?? '');
            return $row;
        }, $rows);
    }

    /**
     * Fetch inquiries on properties belonging to a specific agent.
     */
    public function findByAgent(int $agentId): array
    {
        $sql = "SELECT i.*, p.name AS property_name_enc 
                FROM inquiries i 
                JOIN properties p ON i.property_id = p.id
                WHERE p.agent_id = ? AND p.owner_type = 'agent'
                ORDER BY i.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$agentId]);
        $rows = $stmt->fetchAll();

        return array_map(function($row) {
            $row['name']    = Encryption::decrypt($row['name'] ?? '');
            $row['email']   = Encryption::decrypt($row['email'] ?? '');
            $row['message'] = Encryption::decrypt($row['message'] ?? '');
            $row['reply']   = !empty($row['reply']) ? Encryption::decrypt($row['reply']) : '';
            $row['property_name'] = Encryption::decrypt($row['property_name_enc'] ?? '');
            return $row;
        }, $rows);
    }
}
