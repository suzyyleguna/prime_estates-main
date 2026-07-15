<?php
// public/modules/users/edit.php — Assign/remove roles for a user.
// Uses User OOP class to fetch decrypted user data.

$page_title = 'Manage User Roles';
include __DIR__ . '/../../../includes/header.php';
require_admin();

require_once __DIR__ . '/../../../classes/Agent.php';
$userModel = new User();
$user_id   = (int)($_GET['id'] ?? 0);

// Use OOP class to fetch user (decrypts username & email)
$user = $userModel->findById($user_id);
if (!$user) {
    header('Location: list.php?error=notfound');
    exit();
}

// Fetch all available roles
$all_roles = $pdo->query("SELECT * FROM roles ORDER BY id")->fetchAll();

// Fetch this user's current role IDs
$stmt = $pdo->prepare("SELECT role_id FROM user_roles WHERE user_id = ?");
$stmt->execute([$user_id]);
$current_role_ids = $stmt->fetchAll(\PDO::FETCH_COLUMN);

$success = '';
$error   = '';

// Handle role update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected_roles = array_map('intval', $_POST['roles'] ?? []);

    try {
        $pdo->beginTransaction();

        // Remove existing roles
        $pdo->prepare("DELETE FROM user_roles WHERE user_id = ?")->execute([$user_id]);

        // Assign new roles
        $stmt = $pdo->prepare("INSERT INTO user_roles (user_id, role_id) VALUES (?, ?)");
        foreach ($selected_roles as $role_id) {
            $stmt->execute([$user_id, $role_id]);
        }

        // Provision Agent Profile if Agent role assigned
        if (in_array(3, $selected_roles)) {
            $agentModel = new Agent();
            if (!$agentModel->findByUserId($user_id)) {
                $agentModel->create([
                    'user_id' => $user_id,
                    'bio' => 'Licensed Real Estate Agent at Prime Estates.',
                    'phone' => '+255 000 000 000',
                    'photo_url' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&q=80&w=200'
                ]);
            }
        }

        $pdo->commit();
        $current_role_ids = $selected_roles;
        $success = 'Roles updated for ' . htmlspecialchars($user['username']) . '.';
    } catch (\Exception $e) {
        $pdo->rollBack();
        $error = 'Failed to update roles. Please try again.';
    }
}

$roles_display = $userModel->getRoles($user_id);
?>

<div class="card" style="max-width:640px;margin:0 auto;">
    <div class="card-header" style="background:linear-gradient(135deg,var(--primary),var(--secondary));color:white;">
        <h3 style="color:white;margin:0;"><i class="fas fa-user-shield"></i> Manage Roles</h3>
        <a href="list.php" class="btn btn-secondary btn-sm" style="background:rgba(255,255,255,0.15);color:white;border:1px solid rgba(255,255,255,0.3);">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    <!-- User Summary Banner -->
    <div style="padding:1.5rem 2rem;background:#f8fafc;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:1rem;">
        <div style="width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--secondary));color:white;display:flex;align-items:center;justify-content:center;font-size:1.5rem;font-weight:800;flex-shrink:0;">
            <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
        </div>
        <div>
            <strong style="font-size:1.1rem;"><?php echo htmlspecialchars($user['username']); ?></strong><br>
            <small style="color:#64748b;"><?php echo htmlspecialchars($user['email']); ?></small><br>
            <small style="color:#94a3b8;">Joined: <?php echo date('M d, Y', strtotime($user['created_at'])); ?></small>
        </div>
        <div style="margin-left:auto;">
            <?php foreach ($roles_display as $r): ?>
                <span style="display:inline-block;padding:3px 10px;border-radius:20px;font-size:0.75rem;font-weight:700;
                    background:<?php echo $r === 'admin' ? 'var(--primary)' : '#e2e8f0'; ?>;
                    color:<?php echo $r === 'admin' ? 'white' : 'var(--text)'; ?>;">
                    <?php echo strtoupper($r); ?>
                </span>
            <?php endforeach; ?>
        </div>
    </div>

    <div style="padding:2rem;">
        <?php if ($success): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Assign Roles</label>
                <div style="display:flex;flex-direction:column;gap:0.75rem;margin-top:0.75rem;">
                    <?php foreach ($all_roles as $role): ?>
                        <label style="display:flex;align-items:center;gap:0.75rem;cursor:pointer;padding:1rem 1.25rem;border-radius:10px;border:2px solid #e2e8f0;transition:all 0.2s;"
                               class="role-checkbox-label">
                            <input type="checkbox" name="roles[]" value="<?php echo $role['id']; ?>"
                                   <?php echo in_array($role['id'], $current_role_ids) ? 'checked' : ''; ?>
                                   style="width:18px;height:18px;accent-color:var(--primary);">
                            <div>
                                <strong style="text-transform:uppercase;letter-spacing:0.05em;"><?php echo htmlspecialchars($role['name']); ?></strong>
                                <?php if ($role['name'] === 'admin'): ?>
                                    <div style="font-size:0.8rem;color:#64748b;">Full system access: manage properties, users, reports</div>
                                <?php elseif ($role['name'] === 'agent'): ?>
                                    <div style="font-size:0.8rem;color:#64748b;">Agent access: manage own property listings and respond to client inquiries</div>
                                <?php else: ?>
                                    <div style="font-size:0.8rem;color:#64748b;">Standard access: browse listings, submit inquiries</div>
                                <?php endif; ?>
                            </div>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div style="margin-top:2rem;display:flex;gap:1rem;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Roles</button>
                <a href="list.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<style>
.role-checkbox-label:has(input:checked) {
    border-color: var(--primary);
    background: #ecfdf5;
}
</style>

<?php include __DIR__ . '/../../../includes/footer.php'; ?>
