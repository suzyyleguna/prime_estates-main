<?php
// public/agent_profile.php — Public agent profile page with listed properties.
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../classes/Agent.php';
require_once __DIR__ . '/../classes/Property.php';

$id = (int)($_GET['id'] ?? 0);

$agentModel = new Agent();
$agent = $agentModel->findAgentWithUser($id);

if (!$agent) {
    header("HTTP/1.0 404 Not Found");
    $page_title = 'Agent Not Found';
    $plain_layout = true;
    include __DIR__ . '/../includes/header.php';
    echo '<div style="padding:4rem;text-align:center;"><h1>Agent Not Found</h1><p>The agent profile you are looking for does not exist.</p><a href="index.php" class="btn btn-primary" style="margin-top:1rem;">Back to Home</a></div>';
    include __DIR__ . '/../includes/footer.php';
    exit;
}

$propertyModel = new Property();
$agent_properties = $propertyModel->findAll([
    'owner_type' => 'agent',
    'agent_id' => $agent['id']
]);

$page_title = 'Agent Profile - ' . $agent['username'];
$plain_layout = true;
include __DIR__ . '/../includes/header.php';
?>

<div style="background:#f8fafc;padding:3rem 0;border-bottom:1px solid #e2e8f0;">
    <div class="container" style="max-width:1200px;margin:0 auto;padding:0 2rem;">
        <div style="display:flex;align-items:center;gap:2rem;flex-wrap:wrap;">
            <img src="<?php echo htmlspecialchars($agent['photo_url'] ?: 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&q=80&w=200'); ?>" 
                 alt="<?php echo htmlspecialchars($agent['username']); ?>"
                 style="width:150px;height:150px;border-radius:50%;object-fit:cover;border:4px solid white;box-shadow:0 10px 20px rgba(0,0,0,0.05);">
            <div>
                <h1 style="color:var(--secondary);margin:0 0 0.5rem;font-size:2.5rem;font-weight:800;"><?php echo htmlspecialchars($agent['username']); ?></h1>
                <p style="color:#0284c7;font-weight:700;margin:0 0 1rem;font-size:1.1rem;"><i class="fas fa-certificate"></i> Certified Agent at Prime Estates</p>
                <div style="display:flex;gap:1.5rem;color:#4b5563;flex-wrap:wrap;">
                    <span><i class="fas fa-phone-alt" style="color:var(--primary);margin-right:0.25rem;"></i> <?php echo htmlspecialchars($agent['phone']); ?></span>
                    <span><i class="fas fa-envelope" style="color:var(--primary);margin-right:0.25rem;"></i> <?php echo htmlspecialchars($agent['email']); ?></span>
                </div>
            </div>
        </div>
        <div style="margin-top:2rem;max-width:800px;">
            <h3 style="color:var(--secondary);margin-bottom:0.5rem;">About Me</h3>
            <p style="color:#4b5563;line-height:1.7;font-size:1.05rem;"><?php echo nl2br(htmlspecialchars($agent['bio'])); ?></p>
        </div>
    </div>
</div>

<div class="container" style="max-width:1200px;margin:4rem auto;padding:0 2rem;">
    <h2 style="color:var(--secondary);margin-bottom:2rem;font-weight:800;">Properties Listed By This Agent (<?php echo count($agent_properties); ?>)</h2>

    <div class="property-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:2rem;">
        <?php foreach ($agent_properties as $property): ?>
            <div class="property-card" onclick="window.location.href='property.php?id=<?php echo $property['id']; ?>'" style="cursor: pointer;background:white;border-radius:12px;overflow:hidden;box-shadow:0 5px 15px rgba(0,0,0,0.04);border:1px solid #e2e8f0;">
                <div class="property-image" style="position:relative;height:220px;overflow:hidden;">
                    <img src="<?php echo htmlspecialchars($property['image_url']); ?>"
                         alt="<?php echo htmlspecialchars($property['name']); ?>"
                         style="width:100%;height:100%;object-fit:cover;"
                         onerror="this.src='https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&q=80&w=800'">
                    <div class="property-badge" style="position:absolute;top:1rem;left:1rem;background:var(--accent);color:white;padding:4px 10px;border-radius:20px;font-size:0.75rem;font-weight:700;"><?php echo htmlspecialchars($property['property_type']); ?></div>
                    <div class="property-price" style="position:absolute;bottom:1rem;left:1rem;background:#059669;color:white;padding:6px 12px;border-radius:6px;font-weight:800;font-size:1rem;">
                        <?php echo number_format($property['price'] / 1000000, 1); ?>M TZS
                    </div>
                </div>
                <div class="property-details" style="padding:1.5rem;">
                    <h3 style="margin:0 0 0.5rem;color:var(--secondary);font-size:1.2rem;"><?php echo htmlspecialchars($property['name']); ?></h3>
                    <p style="color:#64748b;margin:0;font-size:0.9rem;"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($property['location']); ?></p>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (empty($agent_properties)): ?>
            <div style="text-align:center;grid-column: 1 / -1;padding:4rem;color:#64748b;background:white;border-radius:12px;border:1px solid #e2e8f0;width:100%;">
                <i class="fas fa-home" style="font-size:3rem;opacity:0.4;display:block;margin-bottom:1rem;"></i>
                <p style="font-size:1.1rem;">No properties listed by this agent yet.</p>
                <a href="index.php" class="btn btn-primary" style="margin-top:1rem;display:inline-block;width:auto;">Go to Home</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
