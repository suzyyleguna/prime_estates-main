<?php
// api/auth.php — Handles login and registration via POST JSON.
// Now uses the User and ActivityLog OOP classes.

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

    // -------------------------------------------------------------------------
    // REGISTER
    // -------------------------------------------------------------------------
    if ($action === 'register') {
        $username        = trim($data['username'] ?? '');
        $email           = trim($data['email'] ?? '');
        $password        = $data['password'] ?? '';
        $confirmPassword = $data['confirm_password'] ?? '';

        // Server-side validation
        if (empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
            echo json_encode(['success' => false, 'message' => 'All fields are required.']);
            exit();
        }

        if ($password !== $confirmPassword) {
            echo json_encode(['success' => false, 'message' => 'Passwords do not match.']);
            exit();
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Invalid email format.']);
            exit();
        }

        $hasLength = strlen($password) >= 8;
        $hasUpper = preg_match('/[A-Z]/', $password);
        $hasLower = preg_match('/[a-z]/', $password);
        $hasNumber = preg_match('/[0-9]/', $password);
        $hasSpecial = preg_match('/[^a-zA-Z0-9\s\.]/', $password);
        $hasSpaceOrDot = preg_match('/[\s\.]/', $password);

        if (!$hasLength || !$hasUpper || !$hasLower || !$hasNumber || !$hasSpecial || $hasSpaceOrDot) {
            echo json_encode(['success' => false, 'message' => 'password doesnot meet qualifications']);
            exit();
        }

        try {
            // Use the User OOP class (Inheritance, Encapsulation)
            $userModel = new User();

            // Check if user already exists
            if ($userModel->findByLogin($email) || $userModel->findByLogin($username)) {
                echo json_encode(['success' => false, 'message' => 'Username or email already exists.']);
                exit();
            }

            $pdo->beginTransaction();

            $userId = $userModel->register([
                'username' => $username,
                'email'    => $email,
                'password' => $password,
            ]);

            if ($userId) {
                // Log activity
                $logModel = new ActivityLog();
                $logModel->log($userId, 'Registration', 'User registered via web form');

                $pdo->commit();
                echo json_encode(['success' => true, 'message' => 'Registration successful! Please log in.']);
            } else {
                $pdo->rollBack();
                echo json_encode(['success' => false, 'message' => 'Registration failed. Please try again.']);
            }
        } catch (\Exception $e) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again.']);
        }

        exit();
    }

    // -------------------------------------------------------------------------
    // LOGIN
    // -------------------------------------------------------------------------
    if ($action === 'login') {
        $login    = trim($data['login'] ?? '');
        $password = $data['password'] ?? '';

        if (empty($login) || empty($password)) {
            echo json_encode(['success' => false, 'message' => 'Username/email and password are required.']);
            exit();
        }

        try {
            // Use the User OOP class
            $userModel = new User();
            $user = $userModel->login($login, $password);

            if ($user) {
                // Get roles
                $roles = $userModel->getRoles($user['id']);

                // Set session data (Session management)
                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email']    = $user['email'];
                $_SESSION['roles']    = $roles;
                $_SESSION['user']     = $user;

                // Log activity
                $logModel = new ActivityLog();
                $logModel->log($user['id'], 'Login');

                $redirectUrl = url('dashboard.php');
                if (in_array('agent', $roles)) {
                    $redirectUrl = url('agent_dashboard.php');
                }

                echo json_encode([
                    'success'  => true,
                    'message'  => 'Login successful. Welcome back, ' . htmlspecialchars($user['username']) . '!',
                    'redirect' => $redirectUrl
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid username/email or password.']);
            }
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again.']);
        }

        exit();
    }
}

echo json_encode(['success' => false, 'message' => 'Invalid request.']);
