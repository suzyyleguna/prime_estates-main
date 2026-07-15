<?php
// public/modules/users/list.php — Admin user management.
// Uses User OOP class to list users with decrypted data.

$page_title = 'User Management';
include __DIR__ . '/../../../includes/header.php';
require_admin();

$userModel = new User();
$search    = trim($_GET['search'] ?? '');

// Fetch all users (decrypted via User class)
$all_users = $userModel->findAll();

// Search: filter in PHP since data is decrypted
if (!empty($search)) {
    $search_lower = strtolower($search);
    $all_users = array_filter($all_users, function($u) use ($search_lower) {
        return str_contains(strtolower($u['username']), $search_lower)
            || str_contains(strtolower($u['email']), $search_lower);
    });
    $all_users = array_values($all_users);
}

// Get roles for each user
foreach ($all_users as &$u) {
    $u['roles_list'] = $userModel->getRoles($u['id']);
}
unset($u);

// Handle delete via API (existing JS calls api/crud.php)
?>

<div class="card">
    <div class="card-header">
        <div style="display:flex;gap:1rem;align-items:center;flex-wrap:wrap;width:100%;">
            <h3>
                <i class="fas fa-users" style="color:var(--primary);margin-right:0.5rem;"></i>
                User Management
                <span style="font-size:0.85rem;font-weight:500;color:#64748b;">(<?php echo count($all_users); ?> users)</span>
            </h3>
            <form action="" method="GET" style="display:flex;gap:0.5rem;margin-left:auto;">
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                       placeholder="Search by name or email..." class="form-control" style="width:240px;">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
                <?php if ($search): ?>
                    <a href="list.php" class="btn btn-secondary btn-sm">Clear</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Roles</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($all_users as $user): ?>
                    <tr>
                        <td style="color:#64748b;font-weight:600;"><?php echo $user['id']; ?></td>
                        <td>
                            <div style="display:flex;align-items:center;gap:0.75rem;">
                                <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--secondary));color:white;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.9rem;flex-shrink:0;">
                                    <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                                </div>
                                <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                            </div>
                        </td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td>
                            <?php foreach ($user['roles_list'] as $role): ?>
                                <span style="display:inline-block;padding:2px 10px;border-radius:20px;font-size:0.75rem;font-weight:700;margin-right:4px;
                                    background:<?php echo $role === 'admin' ? 'var(--primary)' : '#e2e8f0'; ?>;
                                    color:<?php echo $role === 'admin' ? 'white' : 'var(--text)'; ?>;">
                                    <?php echo strtoupper($role); ?>
                                </span>
                            <?php endforeach; ?>
                        </td>
                        <td style="color:#64748b;">
                            <?php echo date('M d, Y', strtotime($user['created_at'])); ?>
                        </td>
                        <td>
                            <div style="display:flex;gap:0.5rem;">
                                <a href="edit.php?id=<?php echo $user['id']; ?>" class="btn btn-secondary btn-sm" title="Manage Roles">
                                    <i class="fas fa-user-shield"></i> Roles
                                </a>
                                <?php if ((int)$user['id'] !== (int)$_SESSION['user_id']): ?>
                                    <button onclick="deleteUser(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['username'], ENT_QUOTES); ?>')"
                                            class="btn btn-sm" style="background:#ef4444;color:white;border:none;" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($all_users)): ?>
                    <tr>
                        <td colspan="6" style="text-align:center;padding:3rem;color:#64748b;">
                            <i class="fas fa-users" style="font-size:2rem;opacity:0.4;display:block;margin-bottom:1rem;"></i>
                            No users found<?php echo $search ? ' matching "' . htmlspecialchars($search) . '"' : ''; ?>.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    async function deleteUser(id, username) {
        if (confirm(`Delete user "${username}"? This action cannot be undone.`)) {
            const response = await apiCall(
                "<?php echo url('api/crud.php'); ?>?entity=users&action=delete&id=" + id,
                'POST'
            );
            if (response.success) {
                location.reload();
            } else {
                alert('Error: ' + response.message);
            }
        }
    }
</script>

<?php include __DIR__ . '/../../../includes/footer.php'; ?>