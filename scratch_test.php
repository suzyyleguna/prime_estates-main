<?php
require_once 'classes/User.php';
$user = new User();

$passwords = [
    'short' => 'Ab1!',       // short
    'no_upper' => 'admin123!', // no uppercase
    'no_lower' => 'ADMIN123!', // no lowercase
    'no_number' => 'Adminnn!', // no number
    'no_special' => 'Admin123', // no special symbol
    'has_space' => 'Admin @123!', // contains space
    'has_dot' => 'Admin.@123!',  // contains dot
    'valid' => 'Admin@123!',    // valid
];

foreach ($passwords as $name => $pwd) {
    $errors = $user->validate([
        'username' => 'testuser',
        'email' => 'test@email.com',
        'password' => $pwd
    ]);
    echo "$name ($pwd): " . (empty($errors) ? "VALID" : "INVALID: " . implode(', ', $errors)) . "\n";
}
