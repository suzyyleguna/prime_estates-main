<?php
require_once __DIR__ . '/config/database.php';

try {
    // 1. Check if admin exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = 'admin'");
    $stmt->execute();
    $user = $stmt->fetch();

    $password = 'Admin@123!';
    $hash = password_hash($password, PASSWORD_DEFAULT);

    if ($user) {
        // Update existing admin
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$hash, $user['id']]);
        echo "Admin password updated successfully.\n";
    }
    else {
        // Create new admin
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES ('admin', 'admin@primeestates.com', ?)");
        $stmt->execute([$hash]);
        $user_id = $pdo->lastInsertId();

        // Assign admin role (assuming role_id 1 is admin)
        $stmt = $pdo->prepare("INSERT INTO user_roles (user_id, role_id) VALUES (?, 1)");
        $stmt->execute([$user_id]);
        echo "Admin user created successfully.\n";
    }

    echo "Login with: admin / Admin@123!";

}
catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
