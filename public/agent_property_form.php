<?php
// public/agent_property_form.php — Create/Edit property form (Agent only).
// Uses Property OOP class for CRUD with encryption.

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../classes/Agent.php';
require_once __DIR__ . '/../classes/Property.php';

require_agent();

$agentModel = new Agent();
$agent = $agentModel->findByUserId($_SESSION['user_id']);
$agentId = $agent ? $agent['id'] : 0;

$propertyModel = new Property();

$id       = isset($_GET['id']) ? (int)$_GET['id'] : null;
$property = null;
$errors   = [];
$page_title = 'Add New Property';

if ($id) {
    $property = $propertyModel->findById($id); // Decrypts fields automatically
    if ($property) {
        // Security check: ensure this property belongs to this agent
        if ((int)($property['agent_id'] ?? 0) !== (int)$agentId || ($property['owner_type'] ?? '') !== 'agent') {
            header('Location: agent_properties.php?error=unauthorized');
            exit();
        }
        $page_title = 'Edit Property';
    } else {
        $page_title = 'Property Not Found';
    }
}

// Handle Form Submission (CREATE or UPDATE)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $location    = trim($_POST['location'] ?? '');
    $price       = trim($_POST['price'] ?? '');
    $type        = trim($_POST['property_type'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $image_url   = trim($_POST['existing_image'] ?? '');

    // Validate using Property class method (Encapsulation)
    $errors = $propertyModel->validate([
        'name'          => $name,
        'location'      => $location,
        'price'         => $price,
        'property_type' => $type,
        'description'   => $description,
    ]);

    // Handle Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        $fileMime     = mime_content_type($_FILES['image']['tmp_name']);

        if (!in_array($fileMime, $allowedTypes)) {
            $errors[] = 'Only JPEG, PNG, WEBP, and GIF images are allowed.';
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $errors[] = 'Image must be smaller than 5 MB.';
        } else {
            $uploadDir = __DIR__ . '/assets/uploads/properties/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $ext      = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = 'prop_' . uniqid() . '.' . strtolower($ext);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename)) {
                $image_url = 'assets/uploads/properties/' . $filename;
            } else {
                $errors[] = 'Failed to upload image. Please try again.';
            }
        }
    } elseif (!$id && empty($image_url)) {
        $errors[] = 'An image is required for new properties.';
    }

    if (empty($errors)) {
        $data = [
            'name'          => $name,
            'location'      => $location,
            'price'         => $price,
            'property_type' => $type,
            'description'   => $description,
            'image_url'     => $image_url,
            'owner_type'    => 'agent',
            'agent_id'      => $agentId,
        ];

        if ($id) {
            // UPDATE — Property class will re-encrypt fields
            $propertyModel->update($id, $data);
        } else {
            // CREATE — Property class will encrypt fields before INSERT
            $propertyModel->create($data);
        }

        header("Location: agent_properties.php?saved=1");
        exit;
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="card" style="max-width:860px;margin:0 auto;">
    <div class="card-header" style="background:linear-gradient(135deg,var(--primary),var(--secondary));color:white;">
        <h3 style="color:white;margin:0;"><i class="fas fa-<?php echo $id ? 'edit' : 'plus-circle'; ?>"></i> <?php echo htmlspecialchars($page_title); ?></h3>
        <a href="agent_properties.php" class="btn btn-secondary btn-sm" style="background:rgba(255,255,255,0.15);color:white;border:1px solid rgba(255,255,255,0.3);">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger" style="margin:1.5rem 2rem 0;">
            <i class="fas fa-exclamation-triangle"></i>
            <ul style="margin:0.5rem 0 0 1rem;padding:0;">
                <?php foreach ($errors as $err): ?>
                    <li><?php echo htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data" style="padding:2rem;">
        <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($property['image_url'] ?? ''); ?>">

        <!-- Property Name -->
        <div class="form-group">
            <label>Property Name *</label>
            <input type="text" name="name" class="form-control"
                   value="<?php echo htmlspecialchars($property['name'] ?? $_POST['name'] ?? ''); ?>"
                   placeholder="e.g. Cheap Urban Apartment" required>
        </div>

        <div class="form-row-grid">
            <div class="form-group">
                <label>Location *</label>
                <select name="location" class="form-control" required>
                    <option value="">-- Select Location --</option>
                    <?php foreach ($propertyModel->getAllowedLocations() as $loc): ?>
                        <?php $selected = ($property['location'] ?? $_POST['location'] ?? '') === $loc ? 'selected' : ''; ?>
                        <option value="<?php echo htmlspecialchars($loc); ?>" <?php echo $selected; ?>>
                            <?php echo htmlspecialchars($loc); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Property Type *</label>
                <select name="property_type" class="form-control" required>
                    <option value="">-- Select Type --</option>
                    <?php foreach ($propertyModel->getAllowedTypes() as $type): ?>
                        <?php $selected = ($property['property_type'] ?? $_POST['property_type'] ?? '') === $type ? 'selected' : ''; ?>
                        <option value="<?php echo htmlspecialchars($type); ?>" <?php echo $selected; ?>>
                            <?php echo htmlspecialchars($type); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Price -->
        <div class="form-group">
            <label>Price (TZS) *</label>
            <input type="number" name="price" class="form-control" min="0" step="1000"
                   value="<?php echo htmlspecialchars($property['price'] ?? $_POST['price'] ?? ''); ?>"
                   placeholder="e.g. 15000000" required>
        </div>

        <!-- Description -->
        <div class="form-group">
            <label>Description *</label>
            <textarea name="description" class="form-control" rows="5"
                      placeholder="Describe the property in detail..." required><?php echo htmlspecialchars($property['description'] ?? $_POST['description'] ?? ''); ?></textarea>
        </div>

        <!-- Image Upload -->
        <div class="form-group">
            <label>Property Image <?php echo $id ? '(leave empty to keep current)' : '*'; ?></label>
            <?php if (!empty($property['image_url'])): ?>
                <div style="margin-bottom:1rem;">
                    <img src="<?php echo htmlspecialchars($property['image_url']); ?>"
                         style="width:220px;height:140px;object-fit:cover;border-radius:12px;border:2px solid #e2e8f0;">
                    <p style="font-size:0.85rem;color:#64748b;margin-top:0.5rem;"><i class="fas fa-image"></i> Current image</p>
                </div>
            <?php endif; ?>
            <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
            <small style="color:#64748b;">Max 5MB. Accepted: JPEG, PNG, WEBP, GIF</small>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;padding:1rem;font-size:1.1rem;cursor:pointer;">
            <i class="fas fa-save"></i> <?php echo $id ? 'Update Property' : 'Save Property'; ?>
        </button>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
