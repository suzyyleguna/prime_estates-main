<?php
require_once __DIR__ . '/config/database.php';

$username = 'admin';
$new_password = 'Password@2026!';
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = ?");
    $stmt->execute([$hashed_password, $username]);

    if ($stmt->rowCount() > 0) {
        echo "Password updated successfully for user: $username";
    }
    else {
        echo "No changes made. User '$username' might not exist or password is the same.";
    }
}
catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
