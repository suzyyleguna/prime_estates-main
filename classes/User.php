<?php
/**
 * User.php
 * 
 * Represents an application user account.
 * Extends BaseModel — demonstrates Inheritance.
 * Adds user-specific methods: login(), register(), findByLogin().
 * 
 * OOP Concepts: Inheritance, Encapsulation, Constructor
 */

require_once __DIR__ . '/BaseModel.php';

class User extends BaseModel
{
    // Email and username are encrypted in the DB
    // Password is bcrypt-hashed (NOT encrypted — industry best practice)
    protected static array $encryptedFields = ['username', 'email'];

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
        return 'users';
    }

    /**
     * Register a new user.
     * Hashes the password with bcrypt before storing.
     * Encrypts username and email (via BaseModel::create).
     * Returns new user ID, or 0 on failure.
     */
    public function register(array $data): int
    {
        // Validate input
        $errors = $this->validate($data);
        if (!empty($errors)) {
            return 0;
        }

        // Check if email/username already exists (search on encrypted values)
        if ($this->findByLogin($data['email']) || $this->findByLogin($data['username'])) {
            return 0;
        }

        // Hash the password securely (bcrypt)
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

        // create() will encrypt username and email automatically
        $userId = $this->create([
            'username' => $data['username'],
            'email'    => $data['email'],
            'password' => $hashedPassword, // bcrypt hash, not encrypted
        ]);

        if ($userId) {
            // Assign default 'user' role (role_id = 2)
            $stmt = $this->db->prepare("INSERT INTO user_roles (user_id, role_id) VALUES (?, 2)");
            $stmt->execute([$userId]);
        }

        return $userId;
    }

    /**
     * Authenticate a user by username or email + password.
     * Returns the user array on success, null on failure.
     */
    public function login(string $login, string $password): ?array
    {
        $user = $this->findByLogin($login);

        if (!$user) {
            return null;
        }

        // Verify bcrypt password
        if (!password_verify($password, $user['password'])) {
            return null;
        }

        return $user;
    }

    /**
     * Find a user by username OR email.
     * Since both are encrypted, we fetch all users and compare decrypted values.
     * This is the correct approach when columns are fully encrypted.
     */
    public function findByLogin(string $login): ?array
    {
        $stmt = $this->db->query("SELECT * FROM users");
        $rows = $stmt->fetchAll();

        foreach ($rows as $row) {
            $decryptedUsername = Encryption::decrypt($row['username']);
            $decryptedEmail    = Encryption::decrypt($row['email']);

            if (
                strtolower($decryptedUsername) === strtolower($login) ||
                strtolower($decryptedEmail)    === strtolower($login)
            ) {
                // Decrypt the full row
                $row['username'] = $decryptedUsername;
                $row['email']    = $decryptedEmail;
                return $row;
            }
        }

        return null;
    }

    /**
     * Get all roles assigned to a user.
     * Returns array of role name strings.
     */
    public function getRoles(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT r.name FROM roles r 
             JOIN user_roles ur ON r.id = ur.role_id 
             WHERE ur.user_id = ?"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }

    /**
     * Override findAll to decrypt all users.
     */
    public function findAll(array $conditions = [], string $orderBy = 'created_at DESC'): array
    {
        $stmt = $this->db->query("SELECT * FROM users ORDER BY created_at DESC");
        $rows = $stmt->fetchAll();

        return array_map(function($row) {
            $row['username'] = Encryption::decrypt($row['username']);
            $row['email']    = Encryption::decrypt($row['email']);
            return $row;
        }, $rows);
    }

    /**
     * Validates user registration data.
     */
    public function validate(array $data): array
    {
        $errors = [];

        if (empty(trim($data['username'] ?? ''))) {
            $errors[] = 'Username is required.';
        } elseif (strlen($data['username']) < 3 || strlen($data['username']) > 50) {
            $errors[] = 'Username must be between 3 and 50 characters.';
        }

        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'A valid email address is required.';
        }

        $password = $data['password'] ?? '';
        $hasLength = strlen($password) >= 8;
        $hasUpper = preg_match('/[A-Z]/', $password);
        $hasLower = preg_match('/[a-z]/', $password);
        $hasNumber = preg_match('/[0-9]/', $password);
        $hasSpecial = preg_match('/[^a-zA-Z0-9\s\.]/', $password);
        $hasSpaceOrDot = preg_match('/[\s\.]/', $password);

        if (empty($password) || !$hasLength || !$hasUpper || !$hasLower || !$hasNumber || !$hasSpecial || $hasSpaceOrDot) {
            $errors[] = 'password doesnot meet qualifications';
        }

        return $errors;
    }
}
