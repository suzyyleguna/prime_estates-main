<?php
// public/agent_inquiries.php — View and manage client inquiries (Agent only).
// Uses Inquiry OOP class with decryption and authorization checks.

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../classes/Agent.php';
require_once __DIR__ . '/../classes/Property.php';

require_agent();

$page_title = 'Client Inquiries';

$agentModel = new Agent();
$agent = $agentModel->findByUserId($_SESSION['user_id']);
$agentId = $agent ? $agent['id'] : 0;

$inquiryModel = new Inquiry();
$propertyModel = new Property();
$success_msg   = '';
$error_msg     = '';

// Handle Delete (Ensure agent owns the property of the inquiry before deleting)
if (isset($_POST['delete_id'])) {
    $deleteId = (int)$_POST['delete_id'];
    $inq = $inquiryModel->findById($deleteId);
    if ($inq) {
        $prop = $propertyModel->findById($inq['property_id']);
        if ($prop && (int)($prop['agent_id'] ?? 0) === (int)$agentId && ($prop['owner_type'] ?? '') === 'agent') {
            $inquiryModel->delete($deleteId);
            $success_msg = 'Inquiry deleted.';
        } else {
            $error_msg = 'Unauthorized to delete this inquiry.';
        }
    }
}

// Handle Reply (Ensure agent owns the property of the inquiry before replying)
if (isset($_POST['reply_id']) && isset($_POST['reply_text'])) {
    $replyId = (int)$_POST['reply_id'];
    $replyText = trim($_POST['reply_text']);

    if (!empty($replyText)) {
        $inq = $inquiryModel->findById($replyId);
        if ($inq) {
            $prop = $propertyModel->findById($inq['property_id']);
            if ($prop && (int)($prop['agent_id'] ?? 0) === (int)$agentId && ($prop['owner_type'] ?? '') === 'agent') {
                $inquiryModel->update($replyId, [
                    'reply'          => $replyText,
                    'replied_at'     => date('Y-m-d H:i:s'),
                    'client_replied' => 0
                ]);
                
                $propName = $prop ? $prop['name'] : 'the property';
                
                // Send email to client
                $to = $inq['email'];
                $subject = "Response to your inquiry on Prime Estates";
                $messageBody = "Hello " . htmlspecialchars($inq['name']) . ",\n\n" .
                               "This is a response to your inquiry regarding the property \"" . htmlspecialchars($propName) . "\".\n\n" .
                               "Your Message:\n\"" . htmlspecialchars($inq['message']) . "\"\n\n" .
                               "Agent Response:\n\"" . htmlspecialchars($replyText) . "\"\n\n" .
                               "You can also view this response in your CBE Prime Estates dashboard under \"My Inquiries\".\n\n" .
                               "Regards,\n" .
                               "Prime Estates Agent Team";
                $headers = "From: " . $_SESSION['email'] . "\r\n" .
                           "Reply-To: " . $_SESSION['email'] . "\r\n" .
                           "X-Mailer: PHP/" . phpversion();

                @mail($to, $subject, $messageBody, $headers);

                // Log activity
                $logModel = new ActivityLog();
                $logModel->log($_SESSION['user_id'], 'Inquiry Replied', 'Agent responded to client ' . $inq['name']);

                $success_msg = 'Response sent to ' . htmlspecialchars($inq['email']) . '.';
            } else {
                $error_msg = 'Unauthorized to reply to this inquiry.';
            }
        }
    }
}

// Fetch inquiries on properties belonging to this agent
$inquiries = $inquiryModel->findByAgent($agentId);

include __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-envelope-open-text" style="color:var(--primary);margin-right:0.5rem;"></i>
            Client Inquiries
            <span style="font-size:0.9rem;font-weight:500;color:#64748b;">(<?php echo count($inquiries); ?> total)</span>
        </h3>
    </div>

    <?php if ($success_msg): ?>
        <div class="alert alert-success" style="margin:1rem 1.5rem;"><i class="fas fa-check-circle"></i> <?php echo $success_msg; ?></div>
    <?php endif; ?>
    <?php if ($error_msg): ?>
        <div class="alert alert-danger" style="margin:1rem 1.5rem;"><i class="fas fa-exclamation-circle"></i> <?php echo $error_msg; ?></div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Client Name</th>
                    <th>Email</th>
                    <th>Property</th>
                    <th>Message Thread</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($inquiries as $i => $inq): ?>
                    <tr>
                        <td style="color:#64748b;"><?php echo $i + 1; ?></td>
                        <td><strong><?php echo htmlspecialchars($inq['name']); ?></strong></td>
                        <td>
                            <a href="mailto:<?php echo htmlspecialchars($inq['email']); ?>" style="color:var(--primary);">
                                <?php echo htmlspecialchars($inq['email']); ?>
                            </a>
                        </td>
                        <td><?php echo htmlspecialchars($inq['property_name'] ?? 'N/A'); ?></td>
                        <td style="max-width:220px;color:#4b5563;">
                            <?php echo htmlspecialchars(substr($inq['message'], 0, 80)) . (strlen($inq['message']) > 80 ? '...' : ''); ?>
                        </td>
                        <td style="color:#64748b;font-size:0.9rem;">
                            <?php echo date('M d, Y H:i', strtotime($inq['created_at'])); ?>
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-reply" 
                                    style="background:var(--primary);color:white;border:none;margin-right:0.75rem;cursor:pointer;" 
                                    onclick="toggleReplyForm(<?php echo $inq['id']; ?>)" title="Reply">
                                <i class="fas fa-reply"></i> <?php echo !empty($inq['reply']) ? 'Replied' : 'Reply'; ?>
                            </button>
                            <form method="POST" style="display:inline;margin-left:0.25rem;"
                                  onsubmit="return confirm('Delete this inquiry from <?php echo htmlspecialchars($inq['name'], ENT_QUOTES); ?>?');">
                                <input type="hidden" name="delete_id" value="<?php echo $inq['id']; ?>">
                                <button type="submit" class="btn btn-sm" style="background:#ef4444;color:white;border:none;cursor:pointer;" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    
                    <!-- Inline Reply Form & Previous Reply Status -->
                    <tr id="reply-row-<?php echo $inq['id']; ?>" style="display:none;background:#f8fafc;">
                        <td colspan="7" style="padding:1.5rem 2rem;">
                            <div style="border-left:4px solid var(--primary);padding-left:1.5rem;">
                                <!-- Full Conversation History -->
                                <div style="margin-bottom:1rem;">
                                    <h5 style="color:var(--secondary);margin-bottom:0.25rem;font-size:0.95rem;">
                                        <i class="fas fa-history"></i> Conversation History:
                                    </h5>
                                    <p style="color:#1e293b;background:white;padding:0.75rem 1rem;border-radius:6px;border:1px solid #e2e8f0;margin:0;font-size:0.95rem;white-space:pre-wrap;line-height:1.4;"><?php echo htmlspecialchars($inq['message']); ?></p>
                                </div>

                                <?php if (!empty($inq['reply'])): ?>
                                    <div style="margin-bottom:1rem;">
                                        <h5 style="color:var(--secondary);margin-bottom:0.25rem;font-size:0.95rem;">
                                            <i class="fas fa-comments"></i> Previous Response:
                                        </h5>
                                        <p style="color:#4b5563;font-style:italic;background:white;padding:0.75rem 1rem;border-radius:6px;border:1px solid #e2e8f0;margin:0;font-size:0.95rem;">
                                            <?php echo nl2br(htmlspecialchars($inq['reply'])); ?>
                                        </p>
                                        <small style="color:#64748b;display:block;margin-top:0.25rem;">
                                            Sent on: <?php echo date('M d, Y H:i', strtotime($inq['replied_at'])); ?>
                                        </small>
                                    </div>
                                <?php endif; ?>
                                
                                <form method="POST" style="margin-top:0.5rem;">
                                    <input type="hidden" name="reply_id" value="<?php echo $inq['id']; ?>">
                                    <label style="font-weight:600;color:var(--secondary);display:block;margin-bottom:0.5rem;font-size:0.9rem;">
                                        <?php echo !empty($inq['reply']) ? 'Send Another Response:' : 'Write Response to Client:'; ?>
                                    </label>
                                    <textarea name="reply_text" class="form-control" rows="3" required style="width:100%;margin-bottom:1rem;padding:0.5rem;" placeholder="Type your message to the client..."></textarea>
                                    <div style="display:flex;gap:0.5rem;">
                                        <button type="submit" class="btn btn-primary btn-sm" style="padding:0.5rem 1rem;cursor:pointer;">
                                            <i class="fas fa-paper-plane"></i> Send Reply
                                        </button>
                                        <button type="button" class="btn btn-secondary btn-sm" style="padding:0.5rem 1rem;cursor:pointer;" onclick="toggleReplyForm(<?php echo $inq['id']; ?>)">
                                            Cancel
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>

<script>
function toggleReplyForm(id) {
    const row = document.getElementById('reply-row-' + id);
    if (row.style.display === 'none') {
        row.style.display = 'table-row';
    } else {
        row.style.display = 'none';
    }
}
</script>
                <?php if (empty($inquiries)): ?>
                    <tr>
                        <td colspan="7" style="text-align:center;padding:3rem;color:#64748b;">
                            <i class="fas fa-inbox" style="font-size:2rem;opacity:0.4;display:block;margin-bottom:1rem;"></i>
                            No inquiries received yet.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
