<?php
/**
 * Agent.php
 * 
 * Represents an agent profile joined with user account.
 * Extends BaseModel.
 */

require_once __DIR__ . '/BaseModel.php';

class Agent extends BaseModel
{
    // None of the fields in agent_profiles are encrypted, but we can declare empty encrypted fields
    protected static array $encryptedFields = [];

    public function __construct()
    {
        parent::__construct();
    }

    public function getTableName(): string
    {
        return 'agent_profiles';
    }

    /**
     * Find agent profile by User ID.
     */
    public function findByUserId(int $userId): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM agent_profiles WHERE user_id = ?");
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Find agent profile with User details joined.
     */
    public function findAgentWithUser(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT ap.*, u.username AS username_enc, u.email AS email_enc
            FROM agent_profiles ap
            JOIN users u ON ap.user_id = u.id
            WHERE ap.id = ?
        ");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if (!$row) return null;

        // Decrypt joined user fields
        $row['username'] = Encryption::decrypt($row['username_enc'] ?? '');
        $row['email']    = Encryption::decrypt($row['email_enc'] ?? '');
        return $row;
    }

    /**
     * Find agent profile with User details joined by User ID.
     */
    public function findAgentWithUserByUserId(int $userId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT ap.*, u.username AS username_enc, u.email AS email_enc
            FROM agent_profiles ap
            JOIN users u ON ap.user_id = u.id
            WHERE ap.user_id = ?
        ");
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        if (!$row) return null;

        // Decrypt joined user fields
        $row['username'] = Encryption::decrypt($row['username_enc'] ?? '');
        $row['email']    = Encryption::decrypt($row['email_enc'] ?? '');
        return $row;
    }

    /**
     * Get all agents with User details joined.
     */
    public function getAgentsList(): array
    {
        $sql = "
            SELECT ap.*, u.username AS username_enc, u.email AS email_enc
            FROM agent_profiles ap
            JOIN users u ON ap.user_id = u.id
        ";
        $stmt = $this->db->query($sql);
        $rows = $stmt->fetchAll();

        return array_map(function($row) {
            $row['username'] = Encryption::decrypt($row['username_enc'] ?? '');
            $row['email']    = Encryption::decrypt($row['email_enc'] ?? '');
            return $row;
        }, $rows);
    }
}
