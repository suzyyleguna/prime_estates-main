<?php
// public/index.php — Homepage with property search and featured listings
// Uses the Property OOP class (Inheritance, Polymorphism, Encapsulation)

require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';

// Use Property class (OOP)
$propertyModel = new Property();

// Get search parameters
$search_location   = trim($_GET['location'] ?? '');
$search_type       = trim($_GET['type'] ?? '');
$search_price      = trim($_GET['price'] ?? '');

// Search properties using the Property class method (Polymorphism)
$all_found = $propertyModel->search($search_location, $search_type, $search_price);

// Filter to Admin Listed for the featured section
$featured_properties = array_filter($all_found, function($p) {
    return ($p['owner_type'] ?? 'admin') === 'admin';
});
$featured_properties = array_slice($featured_properties, 0, 6);

// Get Agent Listings separately
$agent_listings = array_filter($all_found, function($p) {
    return ($p['owner_type'] ?? 'admin') === 'agent';
});
$agent_listings = array_slice($agent_listings, 0, 6);

// Get distinct locations and types for filters (via OOP method)
$regions        = $propertyModel->getDistinctLocations();
$property_types = $propertyModel->getAllowedTypes();

$page_title   = '';
$plain_layout = true;
$body_class   = 'landing-page';
include __DIR__ . '/../includes/header.php';
?>

<!-- Hero / Search Section -->
<section class="search-section">
    <div class="search-container">
        <h1>Discover Premium Living</h1>
        <p>Exclusive access to Tanzania's finest real estate portfolio.</p>

        <form class="search-form" action="index.php" method="GET">
            <div class="form-group">
                <label>Region</label>
                <select name="location">
                    <option value="">Any Region</option>
                    <?php foreach ($regions as $region): ?>
                        <option value="<?php echo htmlspecialchars($region); ?>"
                            <?php echo $search_location === $region ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($region); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Property Type</label>
                <select name="type">
                    <option value="">Any Type</option>
                    <?php foreach ($property_types as $type): ?>
                        <option value="<?php echo htmlspecialchars($type); ?>"
                            <?php echo $search_type === $type ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($type); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Price Range (TZS)</label>
                <select name="price">
                    <option value="">Any Price</option>
                    <option value="0-20M"   <?php echo $search_price === '0-20M'   ? 'selected' : ''; ?>>Under 20 Million</option>
                    <option value="20M-40M" <?php echo $search_price === '20M-40M' ? 'selected' : ''; ?>>20M – 40 Million</option>
                    <option value="40M-60M" <?php echo $search_price === '40M-60M' ? 'selected' : ''; ?>>40M – 60 Million</option>
                    <option value="60M-80M" <?php echo $search_price === '60M-80M' ? 'selected' : ''; ?>>60M – 80 Million</option>
                    <option value="80M+"    <?php echo $search_price === '80M+'    ? 'selected' : ''; ?>>Above 80 Million</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i> Search
            </button>
        </form>
    </div>
</section>

<!-- Featured Properties -->
<section id="featured" class="featured-properties">
    <div class="section-header">
        <h2><?php echo (!empty($search_location) || !empty($search_type) || !empty($search_price)) ? 'Search Results' : 'Featured Properties'; ?></h2>
        <p>Handpicked luxury residences for the discerning buyer.</p>
    </div>

    <div class="property-grid">
        <?php foreach ($featured_properties as $property): ?>
            <div class="property-card" onclick="window.location.href='property.php?id=<?php echo $property['id']; ?>'" style="cursor: pointer;">
                <div class="property-image" style="position:relative;">
                    <?php if (($property['status'] ?? 'available') === 'sold'): ?>
                        <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.55); display: flex; align-items: center; justify-content: center; z-index: 2; border-radius: 12px 12px 0 0;">
                            <span style="background: #ef4444; color: white; padding: 0.5rem 1.5rem; border-radius: 4px; font-weight: 800; font-size: 1.15rem; letter-spacing: 0.1em; transform: rotate(-5deg); box-shadow: 0 4px 6px rgba(0,0,0,0.2);">SOLD</span>
                        </div>
                    <?php endif; ?>
                    <img src="<?php echo htmlspecialchars($property['image_url']); ?>"
                         alt="<?php echo htmlspecialchars($property['name']); ?>"
                         onerror="this.src='https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&q=80&w=800'">
                    <div class="property-badge"><?php echo htmlspecialchars($property['property_type']); ?></div>
                    <div class="property-price">
                        <?php echo number_format($property['price'] / 1000000, 1); ?>M TZS
                    </div>
                </div>
                <div class="property-details">
                    <h3><?php echo htmlspecialchars($property['name']); ?></h3>
                    <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($property['location']); ?></p>
                    <div class="property-meta">
                        <span><i class="fas fa-bed"></i> 3 Beds</span>
                        <span><i class="fas fa-bath"></i> 2 Baths</span>
                        <span><i class="fas fa-ruler-combined"></i> 1,200 sqft</span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (empty($featured_properties)): ?>
            <div class="no-results">
                <i class="fas fa-search"></i>
                <p>No properties found matching your criteria.</p>
                <a href="index.php" class="btn btn-secondary">Clear Filters</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Agent Listings -->
<section id="agent-listings" class="featured-properties" style="background:#f8fafc;padding-top:4rem;padding-bottom:4rem;border-top:1px solid #e2e8f0;border-bottom:1px solid #e2e8f0;">
    <div class="section-header">
        <h2>Affordable Agent Listings</h2>
        <p>Budget-friendly properties listed directly by our verified agents.</p>
    </div>

    <div class="property-grid">
        <?php foreach ($agent_listings as $property): ?>
            <div class="property-card" onclick="window.location.href='property.php?id=<?php echo $property['id']; ?>'" style="cursor: pointer;">
                <div class="property-image" style="position:relative;">
                    <?php if (($property['status'] ?? 'available') === 'sold'): ?>
                        <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.55); display: flex; align-items: center; justify-content: center; z-index: 2; border-radius: 12px 12px 0 0;">
                            <span style="background: #ef4444; color: white; padding: 0.5rem 1.5rem; border-radius: 4px; font-weight: 800; font-size: 1.15rem; letter-spacing: 0.1em; transform: rotate(-5deg); box-shadow: 0 4px 6px rgba(0,0,0,0.2);">SOLD</span>
                        </div>
                    <?php endif; ?>
                    <img src="<?php echo htmlspecialchars($property['image_url']); ?>"
                         alt="<?php echo htmlspecialchars($property['name']); ?>"
                         onerror="this.src='https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&q=80&w=800'">
                    <div class="property-badge" style="background:var(--accent);"><?php echo htmlspecialchars($property['property_type']); ?></div>
                    <div class="property-price" style="background:#059669;">
                        <?php echo number_format($property['price'] / 1000000, 1); ?>M TZS
                    </div>
                </div>
                <div class="property-details">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.25rem;">
                        <span class="badge" style="background:#e0f2fe;color:#0369a1;padding:2px 8px;border-radius:20px;font-size:0.75rem;font-weight:700;">Agent Listed</span>
                    </div>
                    <h3><?php echo htmlspecialchars($property['name']); ?></h3>
                    <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($property['location']); ?></p>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (empty($agent_listings)): ?>
            <div style="text-align:center;grid-column: 1 / -1;padding:3rem;color:#64748b;width:100%;">
                <i class="fas fa-home" style="font-size:2rem;opacity:0.4;display:block;margin-bottom:1rem;"></i>
                <p>No agent properties listed at the moment.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="features">
    <div class="section-header">
        <h2>Features Designed for Real Estate</h2>
        <p>A complete solution for agencies, agents, and property managers.</p>
    </div>
    <div class="features-grid">
        <div class="feature-card">
            <i class="fas fa-home"></i>
            <h3>Property Listings</h3>
            <p>Showcase properties with high-res photos and detailed descriptions.</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-users"></i>
            <h3>Agent Management</h3>
            <p>Track agent performance, leads, and commissions easily.</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-map-marked-alt"></i>
            <h3>Regional Search</h3>
            <p>Let clients search properties by Tanzania region and budget.</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-lock"></i>
            <h3>Secured Communications</h3>
            <p>Your client inquiries and personal data are kept strictly confidential.</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-chart-line"></i>
            <h3>Premium Catalogues</h3>
            <p>Generate clean, printable property brochures and reports instantly.</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-mobile-alt"></i>
            <h3>Mobile Ready</h3>
            <p>Fully responsive design for agents and clients on the go.</p>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="contact-section">
    <div class="section-header">
        <h2>Contact Us</h2>
        <p>Have questions? Our team is here to help you find your perfect property.</p>
    </div>
    <div class="contact-container">
        <div class="contact-info">
            <div class="info-item">
                <i class="fas fa-envelope"></i>
                <p><?php echo htmlspecialchars(get_setting('contact_email', 'support@primeestates.ac.tz')); ?></p>
            </div>
            <div class="info-item">
                <i class="fas fa-phone"></i>
                <p>+255 622 628 675</p>
            </div>
            <div class="info-item">
                <i class="fas fa-map-marker-alt"></i>
                <p>Dar es Salaam, Tanzania</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Banner -->
<section class="cta-banner">
    <h2>Ready to find your dream property?</h2>
    <p>Join thousands of satisfied clients across Tanzania.</p>
    <a href="<?php echo url('register.php'); ?>" class="btn btn-primary" style="width: auto; margin-top: 1rem;">
        Create Free Account
    </a>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>