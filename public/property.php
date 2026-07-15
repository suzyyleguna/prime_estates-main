<?php
// public/property.php — Single property detail view with inquiry form.
// Uses Property and Inquiry OOP classes.

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

$id = (int)($_GET['id'] ?? 0);

require_once __DIR__ . '/../classes/Agent.php';

// Use the Property OOP class to fetch property (Inheritance, Encapsulation)
$propertyModel = new Property();
$property = $propertyModel->findById($id);

if (!$property) {
    header("HTTP/1.0 404 Not Found");
    $page_title = 'Property Not Found';
    $plain_layout = true;
    include __DIR__ . '/../includes/header.php';
    echo '<div style="padding:4rem;text-align:center;"><h1>Property Not Found</h1><p>The property you are looking for does not exist.</p><a href="index.php" class="btn btn-primary" style="margin-top:1rem;">Back to Home</a></div>';
    include __DIR__ . '/../includes/footer.php';
    exit;
}

// Fetch agent if agent-owned
$agent = null;
if (($property['owner_type'] ?? 'admin') === 'agent' && !empty($property['agent_id'])) {
    $agentModel = new Agent();
    $agent = $agentModel->findAgentWithUser($property['agent_id']);
}

$page_title   = $property['name'];
$plain_layout = true;
$body_class   = 'property-page';

// Handle inquiry success/error messages
$inquiry_success = isset($_GET['success']) && $_GET['success'] === '1';
$inquiry_error   = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';

include __DIR__ . '/../includes/header.php';
?>

<!-- Property Hero Banner -->
<div class="property-hero">
    <img src="<?php echo htmlspecialchars($property['image_url']); ?>"
         alt="<?php echo htmlspecialchars($property['name']); ?>"
         onerror="this.src='https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&q=80&w=800'">
    <div class="property-hero-overlay">
        <div class="container">
            <span class="property-type-badge"><?php echo htmlspecialchars($property['property_type']); ?></span>
            <h1 style="font-size:3rem;margin:0.5rem 0;"><?php echo htmlspecialchars($property['name']); ?></h1>
            <p style="font-size:1.2rem;opacity:0.9;"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($property['location']); ?></p>
        </div>
    </div>
</div>

<!-- Property Content Grid -->
<div class="container" style="margin:3rem auto;display:grid;grid-template-columns:2fr 1fr;gap:3rem;">

    <?php if (($property['status'] ?? 'available') === 'sold'): ?>
        <div style="grid-column: 1 / -1;">
            <div class="alert alert-danger" style="display:flex; align-items:center; gap:1rem; padding:1.5rem 2rem; border-left: 6px solid #dc2626; background:#fef2f2; border-color:#fee2e2; color:#991b1b; font-size:1.15rem; font-weight:700; border-radius:12px; margin-bottom: 1.5rem;">
                <i class="fas fa-exclamation-triangle" style="font-size:2rem; color:#ef4444;"></i>
                <div>
                    <strong>This property has already been purchased!</strong><br>
                    <span style="font-weight:500; font-size:0.95rem; color:#7f1d1d;">This listing is no longer available. Please browse our home page to look for other available apartments or villas.</span>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Left: Details -->
    <div class="property-main">
        <div class="property-section" style="margin-bottom:2rem;">
            <h2 style="color:var(--secondary);margin-bottom:1rem;border-bottom:2px solid var(--accent);padding-bottom:0.5rem;">Description</h2>
            <p style="font-size:1.1rem;line-height:1.8;color:#4b5563;">
                <?php echo nl2br(htmlspecialchars($property['description'])); ?>
            </p>
        </div>

        <?php if (!$agent): ?>
        <div class="property-section" style="margin-bottom:2rem;">
            <h2 style="color:var(--secondary);margin-bottom:1rem;border-bottom:2px solid var(--accent);padding-bottom:0.5rem;">Key Features</h2>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:1rem;">
                <div class="feature-pill"><i class="fas fa-bed"></i> 3 Bedrooms</div>
                <div class="feature-pill"><i class="fas fa-bath"></i> 2 Bathrooms</div>
                <div class="feature-pill"><i class="fas fa-ruler-combined"></i> 1,200 sq ft</div>
                <div class="feature-pill"><i class="fas fa-car"></i> 2 Parking</div>
                <div class="feature-pill"><i class="fas fa-wifi"></i> Wi-Fi Ready</div>
                <div class="feature-pill"><i class="fas fa-shield-alt"></i> 24/7 Security</div>
            </div>
        </div>
        <?php endif; ?>

        <div class="property-section">
            <h2 style="color:var(--secondary);margin-bottom:1rem;border-bottom:2px solid var(--accent);padding-bottom:0.5rem;">Property Details</h2>
            <table style="width:100%;border-collapse:collapse;">
                <tr style="border-bottom:1px solid #f1f5f9;">
                    <td style="padding:0.8rem 0;font-weight:700;color:#64748b;width:40%;">Property Type</td>
                    <td style="padding:0.8rem 0;"><?php echo htmlspecialchars($property['property_type']); ?></td>
                </tr>
                <tr style="border-bottom:1px solid #f1f5f9;">
                    <td style="padding:0.8rem 0;font-weight:700;color:#64748b;">Location</td>
                    <td style="padding:0.8rem 0;"><?php echo htmlspecialchars($property['location']); ?></td>
                </tr>
                <tr style="border-bottom:1px solid #f1f5f9;">
                    <td style="padding:0.8rem 0;font-weight:700;color:#64748b;">Listed On</td>
                    <td style="padding:0.8rem 0;"><?php echo date('F d, Y', strtotime($property['created_at'])); ?></td>
                </tr>
                <tr style="border-bottom:1px solid #f1f5f9;">
                    <td style="padding:0.8rem 0;font-weight:700;color:#64748b;">Listed By</td>
                    <td style="padding:0.8rem 0;">
                        <?php if ($agent): ?>
                            <a href="agent_profile.php?id=<?php echo $agent['id']; ?>" style="color:var(--primary);font-weight:700;text-decoration:none;">
                                <i class="fas fa-user-tie"></i> <?php echo htmlspecialchars($agent['username']); ?>
                            </a>
                        <?php else: ?>
                            <span style="color:var(--accent);font-weight:700;">
                                <i class="fas fa-user-shield"></i> PrimeEstates (Admin)
                            </span>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <td style="padding:0.8rem 0;font-weight:700;color:#64748b;">Price</td>
                    <td style="padding:0.8rem 0;color:var(--primary);font-weight:800;font-size:1.1rem;">
                        TZS <?php echo number_format($property['price']); ?>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Right: Inquiry Sidebar -->
    <div class="property-sidebar">
        <div class="contact-card">
            <div class="price">
                <?php echo number_format($property['price'] / 1000000, 1); ?>M TZS
            </div>
            <p style="color:#64748b;font-size:0.9rem;margin-bottom:1.5rem;">Negotiable · Contact agent for details</p>

            <?php if (($property['status'] ?? 'available') !== 'sold'): ?>
                <h3 style="margin-bottom:0.75rem;color:var(--secondary);">Interested in this property?</h3>
                <p style="color:#64748b;margin-bottom:1.5rem;font-size:0.95rem;">Send a message to the agent and we'll get back to you within 24 hours.</p>

                <?php if (is_logged_in()): ?>

                    <?php if ($inquiry_success): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> Message sent! We'll be in touch soon.
                        </div>
                    <?php endif; ?>
                    <?php if ($inquiry_error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $inquiry_error; ?>
                        </div>
                    <?php endif; ?>

                    <form action="submit_inquiry.php" method="POST">
                        <!-- CSRF Token for security -->
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
                        <input type="hidden" name="property_id" value="<?php echo $property['id']; ?>">
                        <input type="hidden" name="redirect" value="property.php?id=<?php echo $property['id']; ?>">

                        <div class="form-group" style="margin-bottom:1rem;">
                            <input type="text" name="name" class="form-control"
                                   value="<?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?>"
                                   readonly style="background:#f8fafc;cursor:not-allowed;" required>
                        </div>
                        <div class="form-group" style="margin-bottom:1rem;">
                            <input type="email" name="email" class="form-control"
                                   value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>"
                                   readonly style="background:#f8fafc;cursor:not-allowed;" required>
                        </div>
                        <div class="form-group" style="margin-bottom:1.5rem;">
                            <textarea name="message" class="form-control" rows="4" placeholder="Your message..." required>Hi, I am interested in <?php echo htmlspecialchars($property['name']); ?>.</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%;font-size:1rem;padding:1rem;">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>

                <?php else: ?>

                    <!-- Guest: show login prompt instead of form -->
                    <div style="text-align:center;padding:1.5rem;background:#f8fafc;border-radius:12px;border:1px dashed #cbd5e1;">
                        <i class="fas fa-lock" style="font-size:2.5rem;color:var(--primary);margin-bottom:1rem;display:block;"></i>
                        <p style="color:#374151;font-weight:600;margin-bottom:0.5rem;">Members Only</p>
                        <p style="color:#64748b;font-size:0.9rem;margin-bottom:1.5rem;">
                            You must be a registered member to contact an agent about this property.
                        </p>
                        <a href="login.php?redirect=<?php echo urlencode('property.php?id=' . $property['id']); ?>"
                           style="display:block;width:100%;box-sizing:border-box;text-align:center;padding:0.85rem 1rem;background:var(--primary);color:#fff;border-radius:8px;font-weight:600;font-size:0.95rem;text-decoration:none;margin-bottom:0.75rem;">
                            <i class="fas fa-sign-in-alt"></i> Sign In to Send Message
                        </a>
                        <a href="register.php" style="display:block;text-align:center;color:var(--primary);font-size:0.9rem;">
                            Don't have an account? <strong>Register for free</strong>
                        </a>
                    </div>

                <?php endif; ?>
            <?php else: ?>
                <div style="text-align:center;padding:1.5rem;background:#fee2e2;border-radius:12px;border:1px dashed #fca5a5;">
                    <i class="fas fa-ban" style="font-size:2.5rem;color:#dc2626;margin-bottom:1rem;display:block;"></i>
                    <p style="color:#991b1b;font-weight:700;margin-bottom:0.5rem;">SOLD OUT</p>
                    <p style="color:#7f1d1d;font-size:0.9rem;margin-bottom:0;line-height:1.4;">
                        This property has been successfully purchased by another user.
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
