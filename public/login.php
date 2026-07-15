<?php
// public/login.php — User login page.
$page_title   = 'Login';
$plain_layout = true;
include __DIR__ . '/../includes/header.php';

if (is_logged_in()) {
    header('Location: ' . url('dashboard.php'));
    exit();
}
?>

<div class="auth-page">
    <div class="auth-card">
        <!-- Logo -->
        <div style="text-align:center;margin-bottom:2rem;">
            <div style="display:inline-flex;align-items:center;gap:0.5rem;">
                <i class="fas fa-layer-group" style="font-size:2rem;color:var(--primary);transform:rotate(-10deg);"></i>
                <span style="font-weight:800;font-size:1.6rem;">
                    <span style="color:var(--primary);">Prime</span><span style="color:var(--accent);">Estates</span>
                </span>
            </div>
            <h1 style="font-size:1.5rem;margin:1rem 0 0.25rem;color:var(--secondary);">Welcome Back</h1>
            <p style="color:#64748b;font-size:0.95rem;">Sign in to your account</p>
        </div>

        <div id="alert-container"></div>

        <form id="login-form" class="validate-form" novalidate>
            <div class="form-group">
                <label for="login"><i class="fas fa-user" style="color:var(--primary);margin-right:6px;"></i>Username or Email</label>
                <input type="text" id="login" name="login" class="form-control" required
                       placeholder="Enter your username or email" autocomplete="off" value="">
            </div>
            <div class="form-group">
                <label for="password"><i class="fas fa-lock" style="color:var(--primary);margin-right:6px;"></i>Password</label>
                <div style="position:relative;">
                    <input type="password" id="password" name="password" class="form-control" required
                           placeholder="Enter your password" autocomplete="new-password" value="">
                    <button type="button" id="toggle-password"
                            style="position:absolute;right:1rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#64748b;">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary" id="login-btn" style="width:100%;padding:1rem;font-size:1.05rem;margin-top:0.5rem;">
                <i class="fas fa-sign-in-alt"></i> Sign In
            </button>
        </form>

        <div class="auth-footer">
            Don't have an account? <a href="<?php echo url('register.php'); ?>">Register here</a>
        </div>

        <div style="margin-top:1.5rem;padding-top:1.5rem;border-top:1px solid #f1f5f9;text-align:center;">
            <small style="color:#94a3b8;">
                <i class="fas fa-shield-alt" style="color:var(--primary);"></i>
                Protected by enterprise-grade security protocols
            </small>
        </div>
    </div>
</div>

<script>
    // Clear values on load to prevent browser autofill
    window.addEventListener('load', () => {
        setTimeout(() => {
            const loginInput = document.getElementById('login');
            const passwordInput = document.getElementById('password');
            if (loginInput) loginInput.value = '';
            if (passwordInput) passwordInput.value = '';
        }, 50);
    });

    // Password visibility toggle
    document.getElementById('toggle-password').addEventListener('click', function() {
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

    // Form submission
    document.getElementById('login-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('login-btn');
        const alertBox = document.getElementById('alert-container');

        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Signing In...';

        const data = {
            login:    document.getElementById('login').value.trim(),
            password: document.getElementById('password').value,
        };

        const response = await apiCall("<?php echo url('api/auth.php?action=login'); ?>", 'POST', data);

        if (response.success) {
            alertBox.innerHTML = `<div class="alert alert-success"><i class="fas fa-check-circle"></i> ${response.message}</div>`;
            setTimeout(() => window.location.href = response.redirect, 1000);
        } else {
            alertBox.innerHTML = `<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> ${response.message}</div>`;
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-sign-in-alt"></i> Sign In';
        }
    });
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>