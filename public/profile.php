<?php
// public/profile.php — User profile management.
// Uses User OOP class to read and update encrypted user data.

$page_title = 'My Profile';
include __DIR__ . '/../includes/header.php';
require_login();

$userModel = new User();
$user_id   = (int)$_SESSION['user_id'];

// Fetch current user via OOP class (decrypts username and email)
$user = $userModel->findById($user_id);

if (!$user) {
    echo '<div class="alert alert-danger">User not found.</div>';
    include __DIR__ . '/../includes/footer.php';
    exit();
}

$success = '';
$error   = '';

// ─── Handle Form Submissions ──────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Update email
    if (isset($_POST['update_profile'])) {
        $email = trim($_POST['email'] ?? '');

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            // Check if email is taken by another user
            $existing = $userModel->findByLogin($email);
            if ($existing && (int)$existing['id'] !== $user_id) {
                $error = 'That email address is already in use.';
            } else {
                // update() will re-encrypt the email
                $userModel->update($user_id, ['email' => $email]);
                $_SESSION['email']        = $email;
                $_SESSION['user']['email'] = $email;
                $user['email']            = $email;
                $success = 'Profile updated successfully!';
            }
        }
    }

    // Change password
    elseif (isset($_POST['change_password'])) {
        $current_pw = $_POST['current_password'] ?? '';
        $new_pw     = $_POST['new_password'] ?? '';
        $confirm_pw = $_POST['confirm_password'] ?? '';

        // Re-fetch to get the bcrypt hash
        $raw_user = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $raw_user->execute([$user_id]);
        $pw_row = $raw_user->fetch();

        if (!password_verify($current_pw, $pw_row['password'])) {
            $error = 'Current password is incorrect.';
        } elseif ($new_pw !== $confirm_pw) {
            $error = 'New passwords do not match.';
        } elseif (strlen($new_pw) < 6) {
            $error = 'New password must be at least 6 characters.';
        } else {
            // Update only the password (bcrypt hash — not encrypted by BaseModel)
            $hashed = password_hash($new_pw, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$hashed, $user_id]);
            $success = 'Password changed successfully!';
        }
    }
}

// Get user roles from session
$roles = $_SESSION['roles'] ?? [];
?>

<div class="profile-grid">

    <!-- Profile Info Card -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-user-circle" style="color:var(--primary);margin-right:0.5rem;"></i>My Profile</h3>
        </div>
        <div style="padding:2rem;">

            <!-- Avatar / Info Banner -->
            <div style="display:flex;align-items:center;gap:1.5rem;margin-bottom:2rem;padding:1.5rem;background:linear-gradient(135deg,var(--primary),var(--secondary));border-radius:12px;color:white;">
                <div style="width:72px;height:72px;border-radius:50%;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:800;flex-shrink:0;">
                    <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                </div>
                <div>
                    <div style="font-weight:700;font-size:1.2rem;"><?php echo htmlspecialchars($user['username']); ?></div>
                    <div style="opacity:0.85;font-size:0.9rem;"><?php echo htmlspecialchars($user['email']); ?></div>
                    <div style="margin-top:0.4rem;display:flex;gap:0.5rem;flex-wrap:wrap;">
                        <?php foreach ($roles as $role): ?>
                            <span style="background:rgba(255,255,255,0.2);padding:2px 10px;border-radius:20px;font-size:0.75rem;font-weight:700;">
                                <?php echo strtoupper($role); ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <?php if ($success && isset($_POST['update_profile'])): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
            <?php endif; ?>
            <?php if ($error && isset($_POST['update_profile'])): ?>
                <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                    <small style="color:#64748b;">Username cannot be changed.</small>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" required
                           value="<?php echo htmlspecialchars($user['email']); ?>">
                </div>
                <div class="form-group">
                    <label>Member Since</label>
                    <input type="text" class="form-control" value="<?php echo date('F d, Y', strtotime($user['created_at'])); ?>" disabled>
                </div>
                <button type="submit" name="update_profile" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Profile
                </button>
            </form>
        </div>
    </div>

    <!-- Change Password Card -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-key" style="color:var(--accent);margin-right:0.5rem;"></i>Change Password</h3>
        </div>
        <div style="padding:2rem;">

            <?php if ($success && isset($_POST['change_password'])): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
            <?php endif; ?>
            <?php if ($error && isset($_POST['change_password'])): ?>
                <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="current_password">Current Password</label>
                    <input type="password" id="current_password" name="current_password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password" class="form-control" required minlength="6">
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required minlength="6">
                </div>

                <div style="background:#fef9c3;border:1px solid #fde047;border-radius:10px;padding:1rem;margin-bottom:1.5rem;font-size:0.875rem;color:#854d0e;">
                    <i class="fas fa-info-circle"></i>
                    <strong>Security note:</strong> Passwords are hashed with bcrypt (one-way) and are never stored in plain text.
                </div>

                <button type="submit" name="change_password" class="btn btn-primary">
                    <i class="fas fa-shield-alt"></i> Change Password
                </button>
            </form>
        </div>
    </div>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>