<?php
/**
 * ActivityLog.php
 * 
 * Records user actions for security auditing.
 * Extends BaseModel — demonstrates Inheritance.
 * 
 * OOP Concepts: Inheritance, Constructor, Encapsulation
 */

require_once __DIR__ . '/BaseModel.php';

class ActivityLog extends BaseModel
{
    // Activity logs are not encrypted (admin-only, low sensitivity)
    protected static array $encryptedFields = [];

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
        return 'activity_logs';
    }

    /**
     * Log a user activity.
     * Convenience method for creating log entries.
     */
    public function log(int $userId, string $action, string $details = ''): void
    {
        $this->create([
            'user_id' => $userId,
            'action'  => $action,
            'details' => $details ?: null,
        ]);
    }

    /**
     * Fetch recent activity with usernames joined (all users — admin use).
     */
    public function getRecent(int $limit = 10): array
    {
        $stmt = $this->db->prepare(
            "SELECT al.*, u.username FROM activity_logs al 
             LEFT JOIN users u ON al.user_id = u.id 
             ORDER BY al.timestamp DESC 
             LIMIT ?"
        );
        $stmt->execute([$limit]);
        $rows = $stmt->fetchAll();

        // Decrypt usernames from the joined user row
        return array_map(function($row) {
            if (!empty($row['username'])) {
                $row['username'] = Encryption::decrypt($row['username']);
            }
            return $row;
        }, $rows);
    }

    /**
     * Fetch recent activity for a specific user only.
     * Used on the user dashboard so each user sees only their own activity.
     */
    public function getRecentForUser(int $userId, int $limit = 8): array
    {
        $stmt = $this->db->prepare(
            "SELECT al.*, u.username FROM activity_logs al 
             LEFT JOIN users u ON al.user_id = u.id 
             WHERE al.user_id = ?
             ORDER BY al.timestamp DESC 
             LIMIT ?"
        );
        $stmt->execute([$userId, $limit]);
        $rows = $stmt->fetchAll();

        return array_map(function($row) {
            if (!empty($row['username'])) {
                $row['username'] = Encryption::decrypt($row['username']);
            }
            return $row;
        }, $rows);
    }
}
