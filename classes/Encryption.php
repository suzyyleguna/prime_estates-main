<?php
/**
 * Encryption.php
 * 
 * Handles AES-256-CBC symmetric encryption and decryption.
 * All sensitive database fields are encrypted using this class
 * before being persisted, and decrypted on retrieval.
 * 
 * OOP Concepts: Class, Encapsulation (private key), Static methods
 */
class Encryption
{
    // Private encryption key — in production, store in environment variable
    private static string $key = 'PrimeEstates@SecretKey2026!Tanzania';
    private static string $cipher = 'AES-256-CBC';

    /**
     * Constructor — prevents instantiation (utility class)
     */
    private function __construct() {}

    /**
     * Encrypt a plain-text value.
     * Returns base64-encoded IV + encrypted data.
     */
    public static function encrypt(string $value): string
    {
        if (empty($value)) {
            return $value;
        }

        // Generate a random Initialisation Vector (IV)
        $ivLength = openssl_cipher_iv_length(self::$cipher);
        $iv = openssl_random_pseudo_bytes($ivLength);

        // Derive a 256-bit key from the passphrase
        $key = hash('sha256', self::$key, true);

        // Encrypt the value
        $encrypted = openssl_encrypt($value, self::$cipher, $key, OPENSSL_RAW_DATA, $iv);

        // Store IV + encrypted data together, base64-encoded for safe DB storage
        return base64_encode($iv . $encrypted);
    }

    /**
     * Decrypt a previously encrypted value.
     * Returns the original plain-text string.
     */
    public static function decrypt(string $value): string
    {
        if (empty($value)) {
            return $value;
        }

        try {
            $raw = base64_decode($value);
            $ivLength = openssl_cipher_iv_length(self::$cipher);

            // Split the IV from the cipher text
            $iv = substr($raw, 0, $ivLength);
            if (strlen($iv) !== $ivLength) {
                return $value;
            }
            $encrypted = substr($raw, $ivLength);

            // Derive the same key
            $key = hash('sha256', self::$key, true);

            $decrypted = openssl_decrypt($encrypted, self::$cipher, $key, OPENSSL_RAW_DATA, $iv);

            // If decryption fails, return original (for unencrypted legacy data)
            return $decrypted === false ? $value : $decrypted;
        } catch (\Exception $e) {
            // Return original value if decryption fails (backward compatibility)
            return $value;
        }
    }

    /**
     * Check whether a string looks like it is encrypted.
     * Used to avoid double-encrypting values.
     */
    public static function isEncrypted(string $value): bool
    {
        if (strlen($value) < 24) {
            return false;
        }
        $decoded = base64_decode($value, true);
        return $decoded !== false && strlen($decoded) >= openssl_cipher_iv_length(self::$cipher);
    }
}
