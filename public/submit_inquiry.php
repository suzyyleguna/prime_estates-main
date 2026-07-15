<?php
// public/submit_inquiry.php — Processes the inquiry contact form.
// Uses the Inquiry OOP class (Inheritance, Encapsulation, CRUD).

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

// Only registered and logged-in users may submit inquiries
if (!is_logged_in()) {
    header('Location: login.php?redirect=' . urlencode('index.php'));
    exit();
}

$propertyId = (int)($_POST['property_id'] ?? 0);
$redirect   = $_POST['redirect'] ?? 'index.php';
$name       = trim($_POST['name'] ?? '');
$email      = trim($_POST['email'] ?? '');
$message    = trim($_POST['message'] ?? '');

require_once __DIR__ . '/../classes/Property.php';

// Use Inquiry OOP class for validation and creation
$inquiryModel = new Inquiry();
$propertyModel = new Property();

// Fetch property to route the inquiry correctly
$property = $propertyModel->findById($propertyId);
$data = [
    'property_id' => $propertyId,
    'name'        => $name,
    'email'       => $email,
    'message'     => $message,
];

// Server-side validation (via the class method)
$errors = $inquiryModel->validate($data);

if (!empty($errors)) {
    $errorMsg = urlencode(implode(' ', $errors));
    header("Location: {$redirect}&error={$errorMsg}");
    exit();
}

// Create inquiry — Inquiry class will encrypt name, email, message before INSERT
$inquiryModel->create($data);

// Redirect with success flag
header("Location: {$redirect}&success=1");
exit();
