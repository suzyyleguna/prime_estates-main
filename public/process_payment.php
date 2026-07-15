<?php
// public/process_payment.php — Handles simulated property purchase payments.

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../classes/Property.php';
require_once __DIR__ . '/../classes/Inquiry.php';
require_once __DIR__ . '/../classes/Payment.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit();
}

$propertyId = (int)($_POST['property_id'] ?? 0);
$inquiryId  = (int)($_POST['inquiry_id'] ?? 0);

$propertyModel = new Property();
$inquiryModel  = new Inquiry();
$paymentModel  = new Payment();

$property = $propertyModel->findById($propertyId);
$inquiry  = $inquiryModel->findById($inquiryId);

if (!$property || !$inquiry) {
    header('Location: dashboard.php?error=invalid_request');
    exit();
}

// Verification: Ensure this inquiry belongs to the logged-in client
if (strtolower($inquiry['email']) !== strtolower($_SESSION['email'] ?? '')) {
    header('Location: dashboard.php?error=unauthorized');
    exit();
}

// Verification: Ensure property is available for purchase
if (($property['status'] ?? 'available') !== 'available') {
    header('Location: dashboard.php?error=already_sold');
    exit();
}

try {
    $pdo->beginTransaction();

    // 1. Create a payment record
    $paymentModel->create([
        'user_id'     => $_SESSION['user_id'],
        'property_id' => $propertyId,
        'inquiry_id'  => $inquiryId,
        'amount'      => $property['price'],
        'status'      => 'completed',
    ]);

    // 2. Mark property as SOLD
    $propertyModel->markSold($propertyId);

    // 3. Log activity for the CLIENT
    $logModel = new ActivityLog();
    $logModel->log(
        $_SESSION['user_id'],
        'Payment Processed',
        'Simulated payment of ' . number_format($property['price']) . ' TZS for property "' . $property['name'] . '"'
    );

    // 4. If property belongs to an AGENT, also log the payment in the agent's activity feed
    if (($property['owner_type'] ?? '') === 'agent' && !empty($property['agent_id'])) {
        require_once __DIR__ . '/../classes/Agent.php';
        $agentModel = new Agent();
        $agentProfile = $agentModel->findById((int)$property['agent_id']);
        if ($agentProfile) {
            $agentUserId = $agentProfile['user_id'];
            $clientUsername = Encryption::decrypt($_SESSION['username_enc'] ?? '') ?: ($_SESSION['username'] ?? 'A client');
            $logModel->log(
                $agentUserId,
                'Property Sold',
                'Client "' . $clientUsername . '" paid ' . number_format($property['price']) . ' TZS for your property "' . $property['name'] . '"'
            );
        }
    }

    $pdo->commit();
    header('Location: dashboard.php?payment_success=1');
} catch (Exception $e) {
    $pdo->rollBack();
    header('Location: dashboard.php?error=payment_failed');
}
exit();

