<?php
// public/agent_dashboard.php — Agent dashboard with activity feed and inquiries.

$page_title = 'Dashboard';
include __DIR__ . '/../includes/header.php';
require_agent();

require_once __DIR__ . '/../classes/Agent.php';
require_once __DIR__ . '/../classes/Payment.php';

// Get current agent profile
$agentModel = new Agent();
$agent = $agentModel->findByUserId($_SESSION['user_id']);
$agentId = $agent ? $agent['id'] : 0;

$paymentModel = new Payment();

// Handle clearing payment notifications
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['dismiss_payment_id'])) {
    $dismissId = (int)$_POST['dismiss_payment_id'];
    $paymentModel->markAsNotified($dismissId);
    header('Location: agent_dashboard.php');
    exit();
}

// Handle Client Reply Submission (if client replies to agent - agent can reply back here too)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['client_reply_id']) && isset($_POST['client_reply_text'])) {
    header('Location: agent_inquiries.php');
    exit();
}

// OOP classes
$logModel = new ActivityLog();
$inquiryModel = new Inquiry();
$pending_payments = $paymentModel->findPendingAgentNotifications($agentId);

// Fetch only THIS user's own recent activity
$current_user_id   = $_SESSION['user_id'] ?? 0;
$recent_activities = $logModel->getRecentForUser($current_user_id, 8);

// Recent agent inquiries (scoped to their properties only)
$agent_inquiries = $inquiryModel->findByAgent($agentId);
$recent_inquiries = array_slice($agent_inquiries, 0, 5);

// Count pending unanswered inquiries
$pending_inquiries_count = 0;
foreach ($agent_inquiries as $inq) {
    if (empty($inq['reply'])) {
        $pending_inquiries_count++;
    }
}
?>

<!-- Agent Notification Alert -->
<?php if ($pending_inquiries_count > 0 || !empty($pending_payments)): ?>
    <div class="notifications-bar" style="margin-top: 1rem; margin-bottom: 1.5rem;">
        <?php if ($pending_inquiries_count > 0): ?>
            <div class="alert alert-warning" style="display: flex; align-items: center; gap: 1rem; border-left: 5px solid var(--primary); margin-bottom: 1rem; border-radius: 8px; background: #fffbeb; border-color: #fef3c7; color: #92400e;">
                <i class="fas fa-exclamation-circle" style="font-size: 1.5rem; color: var(--primary);"></i>
                <div style="flex-grow: 1;">
                    <strong>Action Needed:</strong> You have <strong><?php echo $pending_inquiries_count; ?></strong> unanswered client inquiries on your properties.
                </div>
                <a href="agent_inquiries.php" class="btn btn-primary btn-sm" style="padding: 0.4rem 0.8rem; font-size: 0.85rem; border-radius: 6px; text-decoration: none;">
                    Respond Now
                </a>
            </div>
        <?php endif; ?>

        <?php if (!empty($pending_payments)): ?>
            <?php foreach ($pending_payments as $payment): ?>
                <div class="alert alert-success" style="display: flex; align-items: center; gap: 1rem; border-left: 5px solid #059669; margin-bottom: 1rem; border-radius: 8px; background: #ecfdf5; border-color: #d1fae5; color: #065f46;">
                    <i class="fas fa-hand-holding-usd" style="font-size: 1.5rem; color: #10b981;"></i>
                    <div style="flex-grow: 1;">
                        <strong>Payment Received:</strong> Client <strong><?php echo htmlspecialchars($payment['username']); ?></strong> has completed payment of <strong><?php echo number_format($payment['amount']); ?> TZS</strong> for property <strong>"<?php echo htmlspecialchars($payment['property_name']); ?>"</strong> successfully.
                    </div>
                    <form method="POST" style="margin: 0;">
                        <input type="hidden" name="dismiss_payment_id" value="<?php echo $payment['id']; ?>">
                        <button type="submit" class="btn btn-secondary btn-sm" style="padding: 0.4rem 0.8rem; font-size: 0.85rem; border-radius: 6px; cursor: pointer; background: #10b981; border-color: #10b981; color: white;">
                            Mark as Read
                        </button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
<?php endif; ?>

<div class="dashboard-grid">

    <!-- Recent Activity -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-history" style="color:var(--primary);margin-right:0.5rem;"></i>My Recent Activity</h3>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Action</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_activities as $activity): ?>
                        <tr>
                            <td>
                                <span class="badge-action"><?php echo htmlspecialchars($activity['action']); ?></span>
                                <?php if (!empty($activity['details'])): ?>
                                    <br><small style="color:#64748b;"><?php echo htmlspecialchars($activity['details']); ?></small>
                                <?php endif; ?>
                            </td>
                            <td style="color:#64748b;font-size:0.9rem;">
                                <?php echo date('M d, H:i', strtotime($activity['timestamp'])); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($recent_activities)): ?>
                        <tr><td colspan="2" style="text-align:center;color:#64748b;padding:2rem;">No activity recorded yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Agent Inquiries -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-envelope-open-text" style="color:var(--accent);margin-right:0.5rem;"></i>My Recent Inquiries</h3>
            <a href="agent_inquiries.php" class="btn btn-secondary btn-sm">View All</a>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Property</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_inquiries as $inq): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($inq['name']); ?></strong><br>
                                <small style="color:#64748b;"><?php echo htmlspecialchars($inq['email']); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($inq['property_name'] ?? 'Unknown'); ?></td>
                            <td>
                                <?php if (!empty($inq['reply'])): ?>
                                    <span class="badge" style="background:#dcfce7;color:#166534;font-size:0.75rem;padding:2px 8px;border-radius:20px;font-weight:700;">Replied</span>
                                <?php else: ?>
                                    <span class="badge" style="background:#fee2e2;color:#991b1b;font-size:0.75rem;padding:2px 8px;border-radius:20px;font-weight:700;">Pending</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($recent_inquiries)): ?>
                        <tr><td colspan="3" style="text-align:center;color:#64748b;padding:2rem;">No inquiries received yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
