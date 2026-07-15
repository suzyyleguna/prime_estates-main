<?php
// includes/sidebar.php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="sidebar-header" style="padding: 2rem 1.5rem; text-align: center;">
        <div class="nav-logo" style="font-family: 'Outfit', sans-serif; display: flex; align-items: center; justify-content: center; gap: 0.75rem; color: white;">
            <i class="fas fa-layer-group" style="font-size: 1.8rem; color: #a5b4fc; transform: rotate(-10deg);"></i>
            <span style="font-weight: 800; letter-spacing: -0.5px; font-size: 1.3rem;">Prime<span style="color: #f59e0b;">Estates</span></span>
        </div>
        <div style="margin-top: 0.75rem; font-size: 0.75rem; color: #64748b; text-transform: uppercase; letter-spacing: 0.1em;">
            <?php echo has_role('admin') ? 'Administrator' : 'User Account'; ?>
        </div>
    </div>

    <nav class="sidebar-nav">
        <ul>
            <!-- Main -->
            <li class="nav-label">Main</li>
            <li class="<?php echo $current_page === 'dashboard.php' ? 'active' : ''; ?>">
                <a href="<?php echo url('dashboard.php'); ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            </li>
            <li class="<?php echo $current_page === 'index.php' ? 'active' : ''; ?>">
                <a href="<?php echo url('index.php'); ?>"><i class="fas fa-external-link-alt"></i> View Website</a>
            </li>

            <!-- Account -->
            <li class="nav-label">Account</li>
            <li class="<?php echo $current_page === 'profile.php' ? 'active' : ''; ?>">
                <a href="<?php echo url('profile.php'); ?>"><i class="fas fa-user-circle"></i> My Profile</a>
            </li>

            <?php if (has_role('agent')): ?>
                <!-- Agent — Real Estate -->
                <li class="nav-label">My Listings</li>
                <li class="<?php echo $current_page === 'agent_properties.php' || $current_page === 'agent_property_form.php' ? 'active' : ''; ?>">
                    <a href="<?php echo url('agent_properties.php'); ?>"><i class="fas fa-home"></i> My Properties</a>
                </li>
                <li class="<?php echo $current_page === 'agent_inquiries.php' ? 'active' : ''; ?>">
                    <a href="<?php echo url('agent_inquiries.php'); ?>"><i class="fas fa-envelope-open-text"></i> My Inquiries</a>
                </li>
                <li class="<?php echo $current_page === 'agent_reports.php' ? 'active' : ''; ?>">
                    <a href="<?php echo url('agent_reports.php'); ?>"><i class="fas fa-chart-line"></i> Properties Report</a>
                </li>
            <?php endif; ?>

            <?php if (has_role('admin')): ?>
                <!-- Admin — Real Estate -->
                <li class="nav-label">Real Estate</li>
                <li class="<?php echo $current_page === 'admin_properties.php' || $current_page === 'admin_property_form.php' ? 'active' : ''; ?>">
                    <a href="<?php echo url('admin_properties.php'); ?>"><i class="fas fa-home"></i> Manage Properties</a>
                </li>
                <li class="<?php echo $current_page === 'admin_inquiries.php' ? 'active' : ''; ?>">
                    <a href="<?php echo url('admin_inquiries.php'); ?>"><i class="fas fa-envelope-open-text"></i> Client Inquiries</a>
                </li>
                <li class="<?php echo $current_page === 'admin_replies.php' ? 'active' : ''; ?>">
                    <a href="<?php echo url('admin_replies.php'); ?>"><i class="fas fa-reply-all"></i> Client Replies</a>
                </li>

                <!-- Admin — Reports -->
                <li class="nav-label">Reports</li>
                <li class="<?php echo $current_page === 'report_properties.php' ? 'active' : ''; ?>">
                    <a href="<?php echo url('report_properties.php'); ?>"><i class="fas fa-chart-bar"></i> Properties Report</a>
                </li>
                <li class="<?php echo $current_page === 'report_inquiries.php' ? 'active' : ''; ?>">
                    <a href="<?php echo url('report_inquiries.php'); ?>"><i class="fas fa-file-alt"></i> Inquiries Report</a>
                </li>

                <!-- Admin — Administration -->
                <li class="nav-label">Administration</li>
                <li class="<?php echo strpos($_SERVER['PHP_SELF'], 'modules/users') !== false ? 'active' : ''; ?>">
                    <a href="<?php echo url('modules/users/list.php'); ?>"><i class="fas fa-users"></i> User Management</a>
                </li>
                <li class="<?php echo $current_page === 'settings.php' ? 'active' : ''; ?>">
                    <a href="<?php echo url('settings.php'); ?>"><i class="fas fa-cog"></i> Platform Settings</a>
                </li>
            <?php endif; ?>

            <!-- Session -->
            <li class="nav-label" style="margin-top: 2rem;">Session</li>
            <li>
                <a href="<?php echo url('logout.php'); ?>" style="color: #f43f5e !important;" onclick="return confirm('Are you sure you want to logout?');">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </nav>
</aside>