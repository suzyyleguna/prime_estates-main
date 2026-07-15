<?php
// public/logout.php — Destroys session using Auth class (OOP).

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

// Use the Auth class static method (OOP)
Auth::logout();

header('Location: ' . url('login.php'));
exit();
