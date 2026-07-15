<?php
// includes/header.php
// Bootstraps config and opens the HTML document.
// Handles both the public layout (nav bar) and the admin layout (sidebar).

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/theme.php';
require_once __DIR__ . '/../config/auth.php';

// Generate a CSRF token for every session if not already set
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Prime Estates — Tanzania's premier real estate management platform. Find houses, apartments, villas, and commercial properties.">
    <title><?php echo ($page_title ? htmlspecialchars($page_title) . ' - ' : '') . 'Prime Estates'; ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Dynamic Theme CSS Variables -->
    <style><?php echo get_theme_css($theme); ?></style>

    <!-- Main CSS -->
    <link rel="stylesheet" href="<?php echo url('assets/css/main.css'); ?>">

    <!-- Admin CSS (loaded for authenticated users and auth pages) -->
    <?php if (is_logged_in() || strpos($_SERVER['PHP_SELF'], 'login.php') !== false || strpos($_SERVER['PHP_SELF'], 'register.php') !== false): ?>
    <link rel="stylesheet" href="<?php echo url('assets/css/admin.css'); ?>">
    <?php endif; ?>

    <!-- Validate JS -->
    <script src="<?php echo url('assets/js/validate.js'); ?>" defer></script>

    <!-- App-level JS config -->
    <script>
        window.app = { baseUrl: "<?php echo url(''); ?>" };
    </script>
</head>

<body class="<?php echo $body_class ?? ''; ?> <?php echo is_logged_in() ? 'admin-body' : ''; ?>">

<?php if (is_logged_in() && !isset($plain_layout)): ?>
    <!-- ═══ ADMIN LAYOUT: Sidebar + Content Area ═══ -->
    <div class="app-container">
        <?php include __DIR__ . '/sidebar.php'; ?>
        <main class="content-area">
            <header class="top-nav">
                <div class="nav-left">
                    <button id="sidebar-toggle" aria-label="Toggle Sidebar"><i class="fas fa-bars"></i></button>
                    <h2><?php echo htmlspecialchars($page_title ?? 'Dashboard'); ?></h2>
                </div>
                <div class="nav-right">
                    <div class="user-profile">
                        <span>
                            <i class="fas fa-user-circle"></i>
                            <?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?>
                            <?php if (has_role('admin')): ?>
                                <small style="background:var(--accent);color:white;padding:2px 8px;border-radius:20px;font-size:0.65rem;margin-left:6px;vertical-align:middle;">ADMIN</small>
                            <?php elseif (has_role('agent')): ?>
                                <small style="background:var(--primary);color:white;padding:2px 8px;border-radius:20px;font-size:0.65rem;margin-left:6px;vertical-align:middle;">AGENT</small>
                            <?php endif; ?>
                        </span>
                        <a href="<?php echo url('logout.php'); ?>" class="btn-logout" title="Logout" onclick="return confirm('Are you sure you want to logout?');">
                            <i class="fas fa-sign-out-alt"></i>
                        </a>
                    </div>
                </div>
            </header>
            <div class="main-content">

<?php else: ?>
    <!-- ═══ PUBLIC LAYOUT: Navigation Bar ═══ -->
    <nav class="public-nav">
        <div class="nav-container">
            <a href="<?php echo url('index.php'); ?>" class="nav-logo" style="text-decoration:none;">
                <i class="fas fa-layer-group" style="font-size:1.8rem;color:var(--primary);transform:rotate(-10deg);"></i>
                <span style="font-weight:800;letter-spacing:-0.5px;font-size:1.5rem;margin-left:0.5rem;">
                    <span style="color:var(--primary);">Prime</span><span style="color:var(--accent);">Estates</span>
                </span>
            </a>
            <div class="nav-links">
                <a href="<?php echo url('/../public/index.php'); ?>">Home</a>
                <a href="<?php echo url('about.php'); ?>">About</a>
                <a href="<?php echo url('contact.php'); ?>">Contact</a>
                <?php if (is_logged_in()): ?>
                    <a href="<?php echo url('dashboard.php'); ?>" class="btn btn-primary btn-sm">Dashboard</a>
                <?php else: ?>
                    <a href="<?php echo url('login.php'); ?>">Login</a>
                    <a href="<?php echo url('register.php'); ?>" class="btn btn-primary btn-sm">Register</a>
                <?php endif; ?>
            </div>
            <!-- Mobile Menu Toggle -->
            <button class="nav-mobile-toggle" id="mobile-nav-toggle" aria-label="Toggle Menu">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>
<?php endif; ?>