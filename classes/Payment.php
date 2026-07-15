<?php
/**
 * Payment.php
 * 
 * Represents a payment transaction for a property.
 * Extends BaseModel.
 */

require_once __DIR__ . '/BaseModel.php';

class Payment extends BaseModel
{
    protected static array $encryptedFields = [];

    public function __construct()
    {
        parent::__construct();
    }

    public function getTableName(): string
    {
        return 'payments';
    }

    /**
     * Fetch completed payment for a property.
     */
    public function findByPropertyId(int $propertyId): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM payments WHERE property_id = ? AND status = 'completed' LIMIT 1");
        $stmt->execute([$propertyId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Find payments done by a user.
     */
    public function findByUserId(int $userId): array
    {
        $stmt = $this->db->prepare("SELECT p.*, pr.name AS property_name 
                                    FROM payments p
                                    JOIN properties pr ON p.property_id = pr.id
                                    WHERE p.user_id = ?
                                    ORDER BY p.paid_at DESC");
        $stmt->execute([$userId]);
        $rows = $stmt->fetchAll();
        
        // Decrypt property name since it's encrypted in properties table
        return array_map(function($row) {
            $row['property_name'] = Encryption::decrypt($row['property_name'] ?? '');
            return $row;
        }, $rows);
    }

    /**
     * Find pending payment notifications for Admin.
     * Only returns payments for admin-owned properties.
     */
    public function findPendingNotifications(): array
    {
        $sql = "SELECT p.*, pr.name AS property_name_enc, u.username AS username_enc
                FROM payments p
                JOIN properties pr ON p.property_id = pr.id
                JOIN users u ON p.user_id = u.id
                WHERE p.notified = 0
                  AND (pr.owner_type = 'admin' OR pr.owner_type IS NULL)
                ORDER BY p.paid_at DESC";
        $stmt = $this->db->query($sql);
        $rows = $stmt->fetchAll();

        return array_map(function($row) {
            $row['property_name'] = Encryption::decrypt($row['property_name_enc'] ?? '');
            $row['username']      = Encryption::decrypt($row['username_enc'] ?? '');
            return $row;
        }, $rows);
    }

    /**
     * Find pending payment notifications for a specific Agent.
     */
    public function findPendingAgentNotifications(int $agentId): array
    {
        $sql = "SELECT p.*, pr.name AS property_name_enc, u.username AS username_enc
                FROM payments p
                JOIN properties pr ON p.property_id = pr.id
                JOIN users u ON p.user_id = u.id
                WHERE p.notified = 0 AND pr.owner_type = 'agent' AND pr.agent_id = ?
                ORDER BY p.paid_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$agentId]);
        $rows = $stmt->fetchAll();

        return array_map(function($row) {
            $row['property_name'] = Encryption::decrypt($row['property_name_enc'] ?? '');
            $row['username']      = Encryption::decrypt($row['username_enc'] ?? '');
            return $row;
        }, $rows);
    }

    /**
     * Find successfully sold properties for a specific Agent.
     */
    public function findSoldPropertiesForAgent(int $agentId): array
    {
        $sql = "SELECT p.*, pr.name AS property_name_enc, pr.location AS location_enc, u.username AS client_name_enc
                FROM payments p
                JOIN properties pr ON p.property_id = pr.id
                JOIN users u ON p.user_id = u.id
                WHERE pr.owner_type = 'agent' AND pr.agent_id = ?
                ORDER BY p.paid_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$agentId]);
        $rows = $stmt->fetchAll();

        return array_map(function($row) {
            $row['property_name'] = Encryption::decrypt($row['property_name_enc'] ?? '');
            $row['location']      = Encryption::decrypt($row['location_enc'] ?? '');
            $row['client_name']   = Encryption::decrypt($row['client_name_enc'] ?? '');
            return $row;
        }, $rows);
    }

    /**
     * Find all successfully sold properties in the system with client username and property details.
     */
    public function findAllSoldProperties(): array
    {
        $sql = "SELECT p.*, pr.name AS property_name_enc, pr.location AS location_enc, u.username AS client_name_enc, pr.owner_type
                FROM payments p
                JOIN properties pr ON p.property_id = pr.id
                JOIN users u ON p.user_id = u.id
                ORDER BY p.paid_at DESC";
        $stmt = $this->db->query($sql);
        $rows = $stmt->fetchAll();

        return array_map(function($row) {
            $row['property_name'] = Encryption::decrypt($row['property_name_enc'] ?? '');
            $row['location']      = Encryption::decrypt($row['location_enc'] ?? '');
            $row['client_name']   = Encryption::decrypt($row['client_name_enc'] ?? '');
            return $row;
        }, $rows);
    }

    /**
     * Mark notification as seen.
     */
    public function markAsNotified(int $id): bool
    {
        return $this->update($id, ['notified' => 1]);
    }
}
