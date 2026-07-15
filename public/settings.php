<?php
// public/settings.php
$page_title = 'Portal Settings';
include __DIR__ . '/../includes/header.php';
require_admin();

// Fetch current settings
$stmt = $pdo->query("SELECT * FROM settings");
$settings_raw = $stmt->fetchAll();
$settings = [];
foreach ($settings_raw as $s) {
    $settings[$s['setting_key']] = $s['setting_value'];
}

// Default settings if empty
$defaults = [
    'system_name' => 'Prime Estates Portal',
    'contact_email' => 'support@primeestates.co.tz',
    'footer_text' => '© 2026 Prime Estates'
];

foreach ($defaults as $key => $val) {
    if (!isset($settings[$key])) {
        $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)");
        $stmt->execute([$key, $val]);
        $settings[$key] = $val;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($defaults as $key => $val) {
        if (isset($_POST[$key])) {
            $value = trim($_POST[$key]);

            // Validation for contact_email
            if ($key === 'contact_email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $error = "Invalid contact email format.";
                continue;
            }

            $stmt = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
            $stmt->execute([$value, $key]);
            $settings[$key] = $value;
        }
    }
    if (!isset($error)) {
        $success = "Settings updated successfully!";
    }
}
?>

<div class="card settings-card">
    <div class="card-header">
        <h3>System Configuration</h3>
    </div>
    <div style="padding: 1.5rem;">
        <?php if (isset($success)): ?>
            <div class="alert alert-success">
                <?php echo $success; ?>
            </div>
        <?php
endif; ?>

        <form method="POST" class="validate-form">
            <div class="form-group">
                <label for="system_name">System Name</label>
                <input type="text" id="system_name" name="system_name" class="form-control" required
                    value="<?php echo htmlspecialchars($settings['system_name']); ?>">
            </div>

            <div class="form-group">
                <label for="contact_email">Contact Email</label>
                <input type="email" id="contact_email" name="contact_email" class="form-control" required
                    value="<?php echo htmlspecialchars($settings['contact_email']); ?>">
            </div>

            <div class="form-group">
                <label for="footer_text">Footer Text</label>
                <input type="text" id="footer_text" name="footer_text" class="form-control" required
                    value="<?php echo htmlspecialchars($settings['footer_text']); ?>">
            </div>

            <div style="margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">Save Settings</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>