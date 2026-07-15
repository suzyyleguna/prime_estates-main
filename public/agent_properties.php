<?php
// public/agent_properties.php — Manage property listings (Agent only).
// Uses Property OOP class for CRUD operations.

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../classes/Agent.php';
require_once __DIR__ . '/../classes/Property.php';

require_agent();

$page_title = 'Manage My Properties';

$agentModel = new Agent();
$agent = $agentModel->findByUserId($_SESSION['user_id']);
$agentId = $agent ? $agent['id'] : 0;

$propertyModel = new Property();
$success_msg   = '';
$error_msg     = '';

// Handle Delete (Ensure agent owns it before deleting)
if (isset($_POST['delete_id'])) {
    $deleteId = (int)$_POST['delete_id'];
    $propToCheck = $propertyModel->findById($deleteId);
    
    if ($propToCheck && (int)($propToCheck['agent_id'] ?? 0) === (int)$agentId && ($propToCheck['owner_type'] ?? '') === 'agent') {
        if ($propertyModel->delete($deleteId)) {
            $success_msg = 'Property deleted successfully.';
        } else {
            $error_msg = 'Failed to delete property.';
        }
    } else {
        $error_msg = 'Unauthorized to delete this property.';
    }
}

// Search functionality
$search_type  = trim($_GET['type'] ?? '');
$search_price = trim($_GET['price'] ?? '');
$search_loc   = trim($_GET['location'] ?? '');

$conditions = [
    'owner_type' => 'agent',
    'agent_id' => $agentId
];
if ($search_type) {
    $conditions['property_type'] = $search_type;
}
if ($search_price) {
    $conditions['price_range'] = $search_price;
}

$properties = $propertyModel->findAll($conditions);

if ($search_loc) {
    $properties = array_filter($properties, function($p) use ($search_loc) {
        return strtolower($p['location']) === strtolower($search_loc);
    });
}

include __DIR__ . '/../includes/header.php';
?>

<!-- Filter Bar -->
<div class="card" style="margin-bottom:1.5rem;">
    <div class="card-header">
        <h3><i class="fas fa-filter" style="color:var(--primary);margin-right:0.5rem;"></i>Search & Filter My Listings</h3>
    </div>
    <div style="padding:1.5rem;">
        <form method="GET" action="agent_properties.php" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;align-items:end;">
            <div class="form-group" style="margin:0;">
                <label>Location</label>
                <select name="location" class="form-control">
                    <option value="">All Locations</option>
                    <?php foreach ($propertyModel->getAllowedLocations() as $loc): ?>
                        <option value="<?php echo htmlspecialchars($loc); ?>" <?php echo $search_loc === $loc ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($loc); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="margin:0;">
                <label>Property Type</label>
                <select name="type" class="form-control">
                    <option value="">All Types</option>
                    <?php foreach ($propertyModel->getAllowedTypes() as $type): ?>
                        <option value="<?php echo htmlspecialchars($type); ?>" <?php echo $search_type === $type ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($type); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="margin:0;">
                <label>Price Range</label>
                <select name="price" class="form-control">
                    <option value="">Any Price</option>
                    <option value="0-20M" <?php echo $search_price === '0-20M' ? 'selected' : ''; ?>>Under 20M TZS</option>
                    <option value="20M-40M" <?php echo $search_price === '20M-40M' ? 'selected' : ''; ?>>20M–40M TZS</option>
                    <option value="40M-60M" <?php echo $search_price === '40M-60M' ? 'selected' : ''; ?>>40M–60M TZS</option>
                    <option value="60M-80M" <?php echo $search_price === '60M-80M' ? 'selected' : ''; ?>>60M–80M TZS</option>
                    <option value="80M+" <?php echo $search_price === '80M+' ? 'selected' : ''; ?>>Above 80M TZS</option>
                </select>
            </div>
            <div style="display:flex;gap:0.75rem;">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Filter</button>
                <a href="agent_properties.php" class="btn btn-secondary btn-sm">Clear</a>
            </div>
        </form>
    </div>
</div>

<!-- Properties Table -->
<div class="card">
    <div class="card-header">
        <h3>My Listings <span style="font-size:0.9rem;font-weight:500;color:#64748b;">(<?php echo count($properties); ?> found)</span></h3>
        <a href="agent_property_form.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Property</a>
    </div>

    <?php if ($success_msg): ?>
        <div class="alert alert-success" style="margin:1rem 1.5rem;"><i class="fas fa-check-circle"></i> <?php echo $success_msg; ?></div>
    <?php endif; ?>
    <?php if ($error_msg): ?>
        <div class="alert alert-danger" style="margin:1rem 1.5rem;"><i class="fas fa-exclamation-circle"></i> <?php echo $error_msg; ?></div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Property Name</th>
                    <th>Location</th>
                    <th>Type</th>
                    <th>Price (TZS)</th>
                    <th>Listed On</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($properties as $property): ?>
                    <tr>
                        <td>
                            <img src="<?php echo htmlspecialchars($property['image_url']); ?>"
                                 style="width:70px;height:50px;object-fit:cover;border-radius:8px;border:1px solid #e2e8f0;"
                                 onerror="this.src='https://via.placeholder.com/70x50'">
                        </td>
                        <td style="font-weight:700;"><?php echo htmlspecialchars($property['name']); ?></td>
                        <td><i class="fas fa-map-marker-alt" style="color:var(--primary);"></i> <?php echo htmlspecialchars($property['location']); ?></td>
                        <td>
                            <span class="type-badge"><?php echo htmlspecialchars($property['property_type']); ?></span>
                        </td>
                        <td style="font-weight:700;color:var(--primary);">
                            <?php echo number_format($property['price']); ?>
                        </td>
                        <td style="color:#64748b;font-size:0.9rem;">
                            <?php echo date('M d, Y', strtotime($property['created_at'])); ?>
                        </td>
                        <td>
                            <div style="display:flex;gap:0.5rem;">
                                <a href="agent_property_form.php?id=<?php echo $property['id']; ?>" class="btn btn-secondary btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" style="display:inline;"
                                      onsubmit="return confirm('Delete \'<?php echo htmlspecialchars($property['name'], ENT_QUOTES); ?>\'? This cannot be undone.');">
                                    <input type="hidden" name="delete_id" value="<?php echo $property['id']; ?>">
                                    <button type="submit" class="btn btn-sm" style="background:#ef4444;color:white;border:none;cursor:pointer;" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($properties)): ?>
                    <tr>
                        <td colspan="7" style="text-align:center;padding:3rem;color:#64748b;">
                            <i class="fas fa-home" style="font-size:2rem;opacity:0.4;display:block;margin-bottom:1rem;"></i>
                            No properties found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
