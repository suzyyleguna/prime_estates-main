<?php
// public/dashboard.php — User/Admin dashboard with activity feed and inquiries.

$page_title = 'Dashboard';
include __DIR__ . '/../includes/header.php';
require_login();

require_once __DIR__ . '/../classes/Payment.php';
require_once __DIR__ . '/../classes/Property.php';

$success_msg = '';
$error_msg   = '';

if (isset($_GET['payment_success']) && $_GET['payment_success'] === '1') {
    $success_msg = 'Payment processed successfully! The property is now marked as SOLD.';
}
if (isset($_GET['error'])) {
    if ($_GET['error'] === 'already_sold') {
        $error_msg = 'This property has already been purchased by another client.';
    } elseif ($_GET['error'] === 'unauthorized') {
        $error_msg = 'Unauthorized request.';
    } else {
        $error_msg = 'Failed to process payment.';
    }
}

// Handle clearing payment notifications
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['dismiss_payment_id'])) {
    $dismissId = (int)$_POST['dismiss_payment_id'];
    $paymentModel = new Payment();
    $paymentModel->markAsNotified($dismissId);
    header('Location: dashboard.php');
    exit();
}

// Handle Client Reply Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['client_reply_id']) && isset($_POST['client_reply_text'])) {
    $inquiryId = (int)$_POST['client_reply_id'];
    $replyText = trim($_POST['client_reply_text']);

    if (!empty($replyText)) {
        $inquiryModel = new Inquiry();
        $inq = $inquiryModel->findById($inquiryId);
        
        if ($inq) {
            // Security check: ensure this inquiry belongs to the logged-in user
            if (strtolower($inq['email']) === strtolower($_SESSION['email'] ?? '')) {
                // Append client's reply to the message history
                $existingMessage = $inq['message'];
                $updatedMessage = $existingMessage . "\n\n---\n[Client Reply - " . date('M d, Y H:i') . "]:\n" . $replyText;
                
                // Update in database: set reply and replied_at to null so admin is prompted to reply again
                $inquiryModel->update($inquiryId, [
                    'message'        => $updatedMessage,
                    'reply'          => null,
                    'replied_at'     => null,
                    'client_replied' => 1
                ]);

                // Send email notification to admin
                $to = 'admin@primeestates.com'; // Default admin email
                $subject = "New reply from client on Prime Estates";
                $messageBody = "Hello Admin,\n\n" .
                               "Client \"" . htmlspecialchars($inq['name']) . "\" has replied to your message regarding the property.\n\n" .
                               "New Message:\n\"" . htmlspecialchars($replyText) . "\"\n\n" .
                               "Please log in to your dashboard to view the message history and respond.\n\n" .
                               "Regards,\n" .
                               "Prime Estates System";
                $headers = "From: support@primeestates.com\r\n" .
                           "Reply-To: " . $inq['email'] . "\r\n" .
                           "X-Mailer: PHP/" . phpversion();

                @mail($to, $subject, $messageBody, $headers);

                // Log activity
                $logModel = new ActivityLog();
                $logModel->log($_SESSION['user_id'], 'Inquiry Replied', 'Replied to Admin regarding inquiry');

                $success_msg = 'Your response has been sent to the agent.';
            }
        }
    }
}

// OOP classes
$logModel = new ActivityLog();

// Fetch only THIS user's own recent activity
$current_user_id   = $_SESSION['user_id'] ?? 0;
$recent_activities = $logModel->getRecentForUser($current_user_id, 8);

// Recent inquiries (admin only — kept for admins)
$recent_inquiries = [];
$recent_replies   = [];
$user_inquiries   = [];
$pending_payments = [];
$user_purchased_property_ids = [];

$paymentModel = new Payment();
$propertyModel = new Property();

if (has_role('admin')) {
    $inquiryModel     = new Inquiry();
    $all_inquiries    = $inquiryModel->findAll();
    $recent_inquiries = array_slice($all_inquiries, 0, 5);

    $all_replies      = $inquiryModel->findClientReplies();
    $recent_replies   = array_slice($all_replies, 0, 5);
    
    $pending_payments = $paymentModel->findPendingNotifications();
} else {
    $inquiryModel     = new Inquiry();
    $user_inquiries   = $inquiryModel->findUserInquiries($_SESSION['email'] ?? '');
    
    $my_payments = $paymentModel->findByUserId($current_user_id);
    $user_purchased_property_ids = array_column($my_payments, 'property_id');
}
?>

<?php if (!empty($success_msg)): ?>
    <div class="alert alert-success" style="margin-top: 1rem; margin-bottom:1.5rem;"><i class="fas fa-check-circle"></i> <?php echo $success_msg; ?></div>
<?php endif; ?>
<?php if (!empty($error_msg)): ?>
    <div class="alert alert-danger" style="margin-top: 1rem; margin-bottom:1.5rem;"><i class="fas fa-exclamation-circle"></i> <?php echo $error_msg; ?></div>
<?php endif; ?>

<!-- Admin Notification Alerts -->
<?php if (has_role('admin')): ?>
    <?php
    $pending_inquiries_count = 0;
    $initial_inquiries = $inquiryModel->findInitialInquiries();
    foreach ($initial_inquiries as $inq) {
        if (empty($inq['reply'])) {
            $pending_inquiries_count++;
        }
    }
    $new_replies_count = count($all_replies);
    $pending_payments_count = count($pending_payments);
    ?>
    <?php if ($pending_inquiries_count > 0 || $new_replies_count > 0 || $pending_payments_count > 0): ?>
        <div class="notifications-bar" style="margin-top: 1rem; margin-bottom: 1.5rem;">
            <?php if ($pending_inquiries_count > 0): ?>
                <div class="alert alert-warning" style="display: flex; align-items: center; gap: 1rem; border-left: 5px solid var(--primary); margin-bottom: 1rem; border-radius: 8px; background: #fffbeb; border-color: #fef3c7; color: #92400e;">
                    <i class="fas fa-exclamation-circle" style="font-size: 1.5rem; color: var(--primary);"></i>
                    <div style="flex-grow: 1;">
                        <strong>Action Needed:</strong> You have <strong><?php echo $pending_inquiries_count; ?></strong> unanswered client inquiries awaiting your response.
                    </div>
                    <a href="admin_inquiries.php" class="btn btn-primary btn-sm" style="padding: 0.4rem 0.8rem; font-size: 0.85rem; border-radius: 6px; text-decoration: none;">
                        Respond Now
                    </a>
                </div>
            <?php endif; ?>

            <?php if ($new_replies_count > 0): ?>
                <div class="alert alert-success" style="display: flex; align-items: center; gap: 1rem; border-left: 5px solid var(--accent); margin-bottom: 1rem; border-radius: 8px; background: #f0fdf4; border-color: #dcfce7; color: #166534;">
                    <i class="fas fa-bell" style="font-size: 1.5rem; color: var(--accent);"></i>
                    <div style="flex-grow: 1;">
                        <strong>New Replies:</strong> Clients have sent <strong><?php echo $new_replies_count; ?></strong> new messages responding to your replies.
                    </div>
                    <a href="admin_replies.php" class="btn btn-primary btn-sm" style="padding: 0.4rem 0.8rem; font-size: 0.85rem; border-radius: 6px; background-color: var(--accent); border-color: var(--accent); text-decoration: none;">
                        View Replies
                    </a>
                </div>
            <?php endif; ?>

            <?php if ($pending_payments_count > 0): ?>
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
<?php endif; ?>

<!-- Client Purchased Alerts -->
<?php if (!has_role('admin') && !has_role('agent') && !empty($my_payments)): ?>
    <div class="notifications-bar" style="margin-top: 1rem; margin-bottom: 1.5rem;">
        <?php foreach ($my_payments as $p): ?>
            <div class="alert alert-success" style="display: flex; align-items: center; gap: 1rem; border-left: 5px solid #10b981; margin-bottom: 1rem; border-radius: 8px; background: #ecfdf5; border-color: #d1fae5; color: #065f46;">
                <i class="fas fa-check-circle" style="font-size: 1.5rem; color: #10b981;"></i>
                <div style="flex-grow: 1;">
                    <strong>Congratulations!</strong> You have successfully purchased the property <strong>"<?php echo htmlspecialchars($p['property_name']); ?>"</strong>.
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="dashboard-grid">

    <!-- Recent Activity (current user only) -->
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

    <!-- Right Column: Recent Inquiries (Admin) OR My Inquiries (User) -->
    <?php if (has_role('admin')): ?>
        <!-- Admin Inquiries & Replies -->
        <div style="display:flex;flex-direction:column;gap:2rem;">
            <!-- Card 1: Recent Inquiries -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-envelope-open-text" style="color:var(--accent);margin-right:0.5rem;"></i>Recent Inquiries</h3>
                    <a href="admin_inquiries.php" class="btn btn-secondary btn-sm">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Property</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_inquiries as $inq): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($inq['name']); ?></strong><br>
                                        <small style="color:#64748b;"><?php echo htmlspecialchars($inq['email']); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($inq['property_name'] ?? 'Unknown'); ?></td>
                                    <td style="color:#64748b;font-size:0.9rem;"><?php echo date('M d', strtotime($inq['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recent_inquiries)): ?>
                                <tr><td colspan="3" style="text-align:center;color:#64748b;padding:2rem;">No inquiries received yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Card 2: Recent Client Replies -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-reply-all" style="color:var(--accent);margin-right:0.5rem;"></i>Recent Client Replies</h3>
                    <a href="admin_replies.php" class="btn btn-secondary btn-sm">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Property</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_replies as $inq): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($inq['name']); ?></strong><br>
                                        <small style="color:#64748b;"><?php echo htmlspecialchars($inq['email']); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($inq['property_name'] ?? 'Unknown'); ?></td>
                                    <td style="color:#64748b;font-size:0.9rem;"><?php echo date('M d', strtotime($inq['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recent_replies)): ?>
                                <tr><td colspan="3" style="text-align:center;color:#64748b;padding:2rem;">No client replies received yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- User Inquiries & Responses -->
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-question-circle" style="color:var(--accent);margin-right:0.5rem;"></i>My Inquiries & Responses</h3>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Property</th>
                            <th>My Inquiry Message</th>
                            <th>Agent Response</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($user_inquiries as $inq): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($inq['property_name'] ?? 'Property'); ?></strong><br>
                                    <small style="color:#64748b;"><?php echo date('M d, Y', strtotime($inq['created_at'])); ?></small>
                                </td>
                                <td style="max-width:180px;color:#4b5563;font-size:0.9rem;white-space:pre-wrap;"><?php echo htmlspecialchars($inq['message']); ?></td>
                                <td style="max-width:200px;font-size:0.9rem;">
                                    <?php if (!empty($inq['reply'])): ?>
                                        <span style="color:var(--primary);font-weight:600;"><i class="fas fa-reply"></i> Replied:</span><br>
                                        <span style="color:#1e293b;"><?php echo nl2br(htmlspecialchars($inq['reply'])); ?></span><br>
                                        <small style="color:#64748b;display:block;margin-top:0.25rem;margin-bottom:0.5rem;">
                                            Date: <?php echo date('M d, H:i', strtotime($inq['replied_at'])); ?>
                                        </small>
                                        
                                        <!-- Reply to Agent Button -->
                                        <button type="button" class="btn btn-secondary btn-sm" style="padding:0.25rem 0.5rem;font-size:0.8rem;cursor:pointer;" onclick="toggleClientReplyForm(<?php echo $inq['id']; ?>)">
                                            <i class="fas fa-reply"></i> Reply to Agent
                                        </button>
                                    <?php else: ?>
                                        <span style="color:#94a3b8;font-style:italic;"><i class="fas fa-clock"></i> Awaiting response</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            
                            <!-- Client Reply Form Row -->
                            <?php if (!empty($inq['reply'])): ?>
                                <tr id="client-reply-row-<?php echo $inq['id']; ?>" style="display:none;background:#f8fafc;">
                                    <td colspan="3" style="padding:1rem 1.5rem;">
                                        <form method="POST">
                                            <input type="hidden" name="client_reply_id" value="<?php echo $inq['id']; ?>">
                                            <div class="form-group" style="margin-bottom:0.75rem;">
                                                <textarea name="client_reply_text" class="form-control" rows="2" placeholder="Write your reply to the agent..." required style="width:100%;padding:0.5rem;font-size:0.9rem;"></textarea>
                                            </div>
                                            <div style="display:flex;gap:0.5rem;">
                                                <button type="submit" class="btn btn-primary btn-sm" style="padding:0.4rem 0.8rem;font-size:0.85rem;cursor:pointer;">
                                                    Send Response
                                                </button>
                                                <button type="button" class="btn btn-secondary btn-sm" style="padding:0.4rem 0.8rem;font-size:0.85rem;cursor:pointer;" onclick="toggleClientReplyForm(<?php echo $inq['id']; ?>)">
                                                    Cancel
                                                </button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <?php if (empty($user_inquiries)): ?>
                            <tr><td colspan="3" style="text-align:center;color:#64748b;padding:2rem;">You haven't made any inquiries yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Property Payments Section -->
        <div class="card" style="margin-top:2rem; grid-column:span 2;">
            <div class="card-header">
                <h3><i class="fas fa-credit-card" style="color:var(--primary);margin-right:0.5rem;"></i>Property Payments & Coupons</h3>
            </div>
            <div style="padding:2rem; display:grid; grid-template-columns:repeat(auto-fill, minmax(320px, 1fr)); gap:1.5rem;">
                <?php 
                $shown_coupons = 0;
                foreach ($user_inquiries as $inq): 
                    // Show payment coupon only if agent/admin has replied to the inquiry
                    if (!empty($inq['reply'])):
                        // Fetch the actual property status
                        $prop = $propertyModel->findById($inq['property_id']);
                        if ($prop):
                            $shown_coupons++;
                            $is_purchased_by_me = in_array($prop['id'], $user_purchased_property_ids);
                            $is_sold = ($prop['status'] ?? 'available') === 'sold';
                ?>
                            <div class="payment-coupon" style="background:#ffffff; border-radius:12px; border:2px dashed #e2e8f0; padding:1.5rem; box-shadow:0 4px 6px -1px rgba(0,0,0,0.05); position:relative;">
                                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem; border-bottom:1px solid #f1f5f9; padding-bottom:0.75rem;">
                                    <span style="font-weight:800; font-size:0.8rem; letter-spacing:0.05em; color:var(--primary); text-transform:uppercase;">
                                        <i class="fas fa-ticket-alt"></i> Purchase Coupon
                                    </span>
                                    <?php if ($is_purchased_by_me): ?>
                                        <span class="badge" style="background:#dcfce7; color:#15803d; font-weight:700; font-size:0.75rem; padding:2px 8px; border-radius:20px;">✅ Purchased</span>
                                    <?php elseif ($is_sold): ?>
                                        <span class="badge" style="background:#fee2e2; color:#b91c1c; font-weight:700; font-size:0.75rem; padding:2px 8px; border-radius:20px;">❌ Sold</span>
                                    <?php else: ?>
                                        <span class="badge" style="background:#fef3c7; color:#d97706; font-weight:700; font-size:0.75rem; padding:2px 8px; border-radius:20px;">Awaiting Payment</span>
                                    <?php endif; ?>
                                </div>
                                <h4 style="margin:0 0 0.5rem; color:var(--secondary); font-size:1.15rem; font-weight:700;"><?php echo htmlspecialchars($prop['name']); ?></h4>
                                <p style="color:#64748b; font-size:0.9rem; margin:0 0 1rem;"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($prop['location']); ?></p>
                                
                                <div style="background:#f8fafc; border-radius:8px; padding:0.75rem 1rem; margin-bottom:1rem; display:flex; justify-content:space-between; align-items:center;">
                                    <span style="font-size:0.85rem; color:#64748b; font-weight:600;">Price:</span>
                                    <strong style="color:var(--primary); font-size:1.1rem; font-weight:800;"><?php echo number_format($prop['price']); ?> TZS</strong>
                                </div>

                                <?php if ($is_purchased_by_me): ?>
                                    <button class="btn btn-success" disabled style="width:100%; font-weight:700; background:#10b981; border:none; cursor:not-allowed; color:white; padding:0.75rem;">
                                        <i class="fas fa-check-circle"></i> Purchased Successfully
                                    </button>
                                <?php elseif ($is_sold): ?>
                                    <button class="btn btn-secondary" disabled style="width:100%; font-weight:700; cursor:not-allowed; padding:0.75rem;">
                                        <i class="fas fa-ban"></i> Already Sold
                                    </button>
                                <?php else: ?>
                                    <form action="process_payment.php" method="POST" style="margin:0;">
                                        <input type="hidden" name="property_id" value="<?php echo $prop['id']; ?>">
                                        <input type="hidden" name="inquiry_id" value="<?php echo $inq['id']; ?>">
                                        <button type="submit" class="btn btn-primary" style="width:100%; font-weight:700; background:#059669; border-color:#059669; cursor:pointer; color:white; padding:0.75rem; border-radius:6px;" onclick="return confirm('Process simulated payment of <?php echo number_format($prop['price']); ?> TZS for <?php echo htmlspecialchars($prop['name'], ENT_QUOTES); ?>?');">
                                            <i class="fas fa-wallet"></i> PAY
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                <?php 
                        endif;
                    endif;
                endforeach; 
                if ($shown_coupons === 0):
                ?>
                    <div style="text-align:center; padding:3rem; color:#64748b; grid-column:span 2; width:100%;">
                        <i class="fas fa-receipt" style="font-size:2.5rem; opacity:0.3; display:block; margin-bottom:1rem;"></i>
                        <p>No payment coupons available. Once an agent or admin responds to your property inquiries, your payment coupons will appear here.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

</div>

<script>
function toggleClientReplyForm(id) {
    const row = document.getElementById('client-reply-row-' + id);
    if (row.style.display === 'none') {
        row.style.display = 'table-row';
    } else {
        row.style.display = 'none';
    }
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>