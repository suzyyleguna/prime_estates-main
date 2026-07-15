<?php
// public/register.php — New user registration page.
$page_title   = 'Register';
$plain_layout = true;
include __DIR__ . '/../includes/header.php';

if (is_logged_in()) {
    header('Location: ' . url('dashboard.php'));
    exit();
}
?>

<div class="auth-page">
    <div class="auth-card" style="max-width:480px;">
        <!-- Logo -->
        <div style="text-align:center;margin-bottom:2rem;">
            <div style="display:inline-flex;align-items:center;gap:0.5rem;">
                <i class="fas fa-layer-group" style="font-size:2rem;color:var(--primary);transform:rotate(-10deg);"></i>
                <span style="font-weight:800;font-size:1.6rem;">
                    <span style="color:var(--primary);">Prime</span><span style="color:var(--accent);">Estates</span>
                </span>
            </div>
            <h1 style="font-size:1.5rem;margin:1rem 0 0.25rem;color:var(--secondary);">Create an Account</h1>
            <p style="color:#64748b;font-size:0.95rem;">Join and explore Tanzania's finest properties</p>
        </div>

        <div id="alert-container"></div>

        <form id="register-form" class="validate-form" novalidate>
            <div class="form-group">
                <label for="username"><i class="fas fa-user" style="color:var(--primary);margin-right:6px;"></i>Username</label>
                <input type="text" id="username" name="username" class="form-control" required
                       minlength="3" maxlength="50" placeholder="Choose a username" autocomplete="username">
            </div>
            <div class="form-group">
                <label for="email"><i class="fas fa-envelope" style="color:var(--primary);margin-right:6px;"></i>Email Address</label>
                <input type="email" id="email" name="email" class="form-control" required
                       placeholder="Enter your email" autocomplete="email">
            </div>
            <div class="form-group">
                <label for="password"><i class="fas fa-lock" style="color:var(--primary);margin-right:6px;"></i>Password</label>
                <div style="position:relative;">
                    <input type="password" id="password" name="password" class="form-control" required
                           placeholder="Create a strong password (min. 8 characters)" autocomplete="new-password">
                    <button type="button" id="toggle-reg-password"
                            style="position:absolute;right:1rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#64748b;">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <!-- Password requirements checklist -->
                <div id="password-requirements" style="margin-top:0.75rem;padding:0.75rem;border-radius:8px;background:#f8fafc;border:1px solid #e2e8f0;font-size:0.8rem;display:flex;flex-direction:column;gap:0.35rem;">
                    <div style="font-weight:700;color:#475569;margin-bottom:0.15rem;">Password must contain:</div>
                    <div id="req-length" style="color:#ef4444;display:flex;align-items:center;gap:0.4rem;transition:all 0.2s;">
                        <i class="fas fa-times-circle"></i> At least 8 characters
                    </div>
                    <div id="req-upper" style="color:#ef4444;display:flex;align-items:center;gap:0.4rem;transition:all 0.2s;">
                        <i class="fas fa-times-circle"></i> At least one uppercase letter (A-Z)
                    </div>
                    <div id="req-lower" style="color:#ef4444;display:flex;align-items:center;gap:0.4rem;transition:all 0.2s;">
                        <i class="fas fa-times-circle"></i> At least one lowercase letter (a-z)
                    </div>
                    <div id="req-number" style="color:#ef4444;display:flex;align-items:center;gap:0.4rem;transition:all 0.2s;">
                        <i class="fas fa-times-circle"></i> At least one number (0-9)
                    </div>
                    <div id="req-special" style="color:#ef4444;display:flex;align-items:center;gap:0.4rem;transition:all 0.2s;">
                        <i class="fas fa-times-circle"></i> At least one special character (no space/dot)
                    </div>
                    <div id="req-space-dot" style="color:#22c55e;display:flex;align-items:center;gap:0.4rem;transition:all 0.2s;">
                        <i class="fas fa-check-circle"></i> No spaces or periods
                    </div>
                </div>
            </div>

            <div class="form-group" style="margin-top:1.25rem;">
                <label for="confirm_password"><i class="fas fa-lock" style="color:var(--primary);margin-right:6px;"></i>Confirm Password</label>
                <div style="position:relative;">
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required
                           placeholder="Confirm your password" autocomplete="new-password">
                    <button type="button" id="toggle-confirm-password"
                            style="position:absolute;right:1rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#64748b;">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <small id="match-label" style="display:block;margin-top:0.4rem;font-size:0.8rem;color:#ef4444;font-weight:600;"></small>
            </div>

            <button type="submit" class="btn btn-primary" id="register-btn" style="width:100%;padding:1rem;font-size:1.05rem;margin-top:1.5rem;">
                <i class="fas fa-user-plus"></i> Create Account
            </button>
        </form>

        <div class="auth-footer">
            Already have an account? <a href="<?php echo url('login.php'); ?>">Login here</a>
        </div>

        <div style="margin-top:1.5rem;padding-top:1.5rem;border-top:1px solid #f1f5f9;text-align:center;">
            <small style="color:#94a3b8;">
                <i class="fas fa-shield-alt" style="color:var(--primary);"></i>
                Your personal information is secure and private
            </small>
        </div>
    </div>
</div>

<script>
    // Password visibility toggle (Password)
    document.getElementById('toggle-reg-password').addEventListener('click', function() {
        const pw = document.getElementById('password');
        const icon = this.querySelector('i');
        if (pw.type === 'password') {
            pw.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            pw.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });

    // Password visibility toggle (Confirm Password)
    document.getElementById('toggle-confirm-password').addEventListener('click', function() {
        const pw = document.getElementById('confirm_password');
        const icon = this.querySelector('i');
        if (pw.type === 'password') {
            pw.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            pw.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });

    // Helper function to update requirement indicator
    function updateRequirement(elId, isValid) {
        const el = document.getElementById(elId);
        const icon = el.querySelector('i');
        if (isValid) {
            el.style.color = '#22c55e';
            icon.className = 'fas fa-check-circle';
        } else {
            el.style.color = '#ef4444';
            icon.className = 'fas fa-times-circle';
        }
    }

    // Password requirements checklist validator
    function validatePasswordRequirements() {
        const val = document.getElementById('password').value;

        const hasLength = val.length >= 8;
        const hasUpper = /[A-Z]/.test(val);
        const hasLower = /[a-z]/.test(val);
        const hasNumber = /[0-9]/.test(val);
        const hasSpecial = /[^a-zA-Z0-9\s\.]/.test(val);
        const hasNoSpaceDot = !/[\s\.]/.test(val) && val.length > 0;

        updateRequirement('req-length', hasLength);
        updateRequirement('req-upper', hasUpper);
        updateRequirement('req-lower', hasLower);
        updateRequirement('req-number', hasNumber);
        updateRequirement('req-special', hasSpecial);
        updateRequirement('req-space-dot', hasNoSpaceDot);

        return hasLength && hasUpper && hasLower && hasNumber && hasSpecial && hasNoSpaceDot;
    }

    // Passwords match checker
    function checkPasswordsMatch() {
        const pw = document.getElementById('password').value;
        const cpw = document.getElementById('confirm_password').value;
        const label = document.getElementById('match-label');

        if (cpw.length === 0) {
            label.textContent = '';
            return false;
        }

        if (pw === cpw) {
            label.textContent = 'Passwords match';
            label.style.color = '#22c55e';
            return true;
        } else {
            label.textContent = 'Passwords do not match';
            label.style.color = '#ef4444';
            return false;
        }
    }

    document.getElementById('password').addEventListener('input', () => {
        validatePasswordRequirements();
        checkPasswordsMatch();
    });

    document.getElementById('confirm_password').addEventListener('input', checkPasswordsMatch);

    // Form submission
    document.getElementById('register-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn      = document.getElementById('register-btn');
        const alertBox = document.getElementById('alert-container');

        // Client-side validations
        const isPwValid = validatePasswordRequirements();
        const isMatch = checkPasswordsMatch();

        if (!isPwValid) {
            alertBox.innerHTML = '<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> Password does not meet qualifications.</div>';
            window.scrollTo({ top: 0, behavior: 'smooth' });
            return;
        }

        if (!isMatch) {
            alertBox.innerHTML = '<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> Passwords do not match.</div>';
            window.scrollTo({ top: 0, behavior: 'smooth' });
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Account...';

        const data = {
            username: document.getElementById('username').value.trim(),
            email:    document.getElementById('email').value.trim(),
            password: document.getElementById('password').value,
            confirm_password: document.getElementById('confirm_password').value,
        };

        const response = await apiCall("<?php echo url('api/auth.php?action=register'); ?>", 'POST', data);

        if (response.success) {
            alertBox.innerHTML = `<div class="alert alert-success"><i class="fas fa-check-circle"></i> ${response.message}</div>`;
            setTimeout(() => window.location.href = "<?php echo url('login.php'); ?>", 2000);
        } else {
            alertBox.innerHTML = `<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> ${response.message}</div>`;
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-user-plus"></i> Create Account';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>