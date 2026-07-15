<?php
// public/about.php — About page explaining the system and OOP architecture.
$page_title   = 'About';
$plain_layout = true;
$body_class   = 'about-page';
include __DIR__ . '/../includes/header.php';
?>

<!-- About Hero -->
<section class="about-hero">
    <div class="container" style="max-width:800px;">
        <div style="display:inline-flex;align-items:center;gap:0.75rem;margin-bottom:1.5rem;">
            <i class="fas fa-layer-group" style="font-size:2.5rem;color:rgba(255,255,255,0.8);transform:rotate(-10deg);"></i>
            <h1 style="font-size:2.75rem;font-weight:800;margin:0;letter-spacing:-1px;">
                About <span style="color:var(--accent);">Prime Estates</span>
            </h1>
        </div>
        <p style="font-size:1.2rem;opacity:0.85;line-height:1.8;margin:0;">
            A premium property management solution designed to connect buyers, tenants, and real estate 
            professionals seamlessly across Tanzania, prioritizing privacy, security, and exceptional service.
        </p>
    </div>
</section>

<!-- System Description -->
<section style="padding:5rem 2rem;background:white;">
    <div style="max-width:1100px;margin:0 auto;">
        <div class="section-header">
            <h2>System Overview</h2>
            <p>Prime Estates is a premier digital property solution tailored to address Tanzania's modern housing and real estate challenges.</p>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:2rem;margin-top:3rem;">
            <div style="padding:2rem;background:#f8fafc;border-radius:16px;border:1px solid #e2e8f0;">
                <i class="fas fa-bullseye" style="font-size:2rem;color:var(--primary);margin-bottom:1rem;display:block;"></i>
                <h3 style="color:var(--secondary);margin-bottom:0.75rem;">Problem Statement</h3>
                <p style="color:#4b5563;line-height:1.7;">
                    Tanzania's real estate sector lacks centralized, digital property management tools.
                    Buyers and agents rely on scattered phone calls and paper listings, causing inefficiencies
                    and lack of transparency.
                </p>
            </div>
            <div style="padding:2rem;background:#f8fafc;border-radius:16px;border:1px solid #e2e8f0;">
                <i class="fas fa-lightbulb" style="font-size:2rem;color:var(--accent);margin-bottom:1rem;display:block;"></i>
                <h3 style="color:var(--secondary);margin-bottom:0.75rem;">Our Solution</h3>
                <p style="color:#4b5563;line-height:1.7;">
                    Prime Estates provides a secure, web-based platform where property managers oversee listings,
                    prospective clients submit direct inquiries, and administrators track platform activity with state-of-the-art security and authorization controls.
                </p>
            </div>
            <div style="padding:2rem;background:#f8fafc;border-radius:16px;border:1px solid #e2e8f0;">
                <i class="fas fa-shield-alt" style="font-size:2rem;color:#7c3aed;margin-bottom:1rem;display:block;"></i>
                <h3 style="color:var(--secondary);margin-bottom:0.75rem;">Security First</h3>
                <p style="color:#4b5563;line-height:1.7;">
                    Client communications and property listings are safeguarded using enterprise-grade security protocols. 
                    Passwords utilize robust hashing mechanisms to keep user credentials fully confidential and private.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- OOP Architecture -->
<section style="padding:5rem 2rem;background:#f8fafc;">
    <div style="max-width:1100px;margin:0 auto;">
        <div class="section-header">
            <h2>Platform Highlights</h2>
            <p>Key structural features designed for reliability, scalability, and premium performance.</p>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1.5rem;margin-top:3rem;">
            <?php
            $oop_concepts = [
                ['icon'=>'fas fa-cube',         'color'=>'#047857', 'title'=>'Property Portfolios',  'desc'=>'Detailed listing profiles with property tags: Houses, Apartments, Villas, Commercial, and Land.'],
                ['icon'=>'fas fa-tools',        'color'=>'#7c3aed', 'title'=>'Direct Inquiries',    'desc'=>'Instant client contact forms linked directly to each property profile for seamless lead generation.'],
                ['icon'=>'fas fa-lock',         'color'=>'#b45309', 'title'=>'Secure Access',       'desc'=>'Strict privilege division ensuring agents and administrators only access authorized features.'],
                ['icon'=>'fas fa-sitemap',      'color'=>'#0891b2', 'title'=>'Dynamic Search',         'desc'=>'Robust search filtering by location, type, and price range to quickly find matching listings.'],
                ['icon'=>'fas fa-shapes',       'color'=>'#dc2626', 'title'=>'Exportable Catalogues','desc'=>'Clean, printer-friendly reports of listings and client inquiries for offline business reviews.'],
                ['icon'=>'fas fa-drafting-compass','color'=>'#16a34a','title'=>'Verified Content',   'desc'=>'Standardized templates ensuring high-resolution media, pricing, and descriptions for all properties.'],
                ['icon'=>'fas fa-user-lock',    'color'=>'#4f46e5', 'title'=>'Manager Profiles',      'desc'=>'Secure, individualized login credentials for real estate professionals and agents.'],
                ['icon'=>'fas fa-database',     'color'=>'#d97706', 'title'=>'Listing Integrity',     'desc'=>'Real-time listing creations, updates, and removals to prevent duplicate or out-of-date postings.'],
                ['icon'=>'fas fa-key',          'color'=>'#047857', 'title'=>'Client Privacy',  'desc'=>'Bank-grade privacy standards ensuring client emails, names, and messages remain secure.'],
            ];
            foreach ($oop_concepts as $concept): ?>
                <div style="background:white;padding:1.5rem;border-radius:12px;border:1px solid #e2e8f0;border-left:4px solid <?php echo $concept['color']; ?>;">
                    <i class="<?php echo $concept['icon']; ?>" style="color:<?php echo $concept['color']; ?>;font-size:1.5rem;margin-bottom:0.75rem;display:block;"></i>
                    <h4 style="color:var(--secondary);margin:0 0 0.5rem;"><?php echo $concept['title']; ?></h4>
                    <p style="color:#64748b;font-size:0.9rem;line-height:1.6;margin:0;"><?php echo $concept['desc']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Platform Registry Structure -->
<section style="padding:5rem 2rem;background:white;">
    <div style="max-width:900px;margin:0 auto;">
        <div class="section-header">
            <h2>Platform Registry Structure</h2>
            <p>A high-performance, structured relational design built for maximum reliability and search speeds.</p>
        </div>
        <div style="background:#020617;color:#e2e8f0;border-radius:16px;padding:2.5rem;font-size:0.95rem;line-height:1.8;margin-top:2rem;overflow-x:auto;font-family:'Outfit', sans-serif;">
            <span style="color:#a5b4fc;font-weight:bold;">• Properties Catalog:</span> Verified name, price, region, description, type, and visuals of every listing.<br>
            <span style="color:#a5b4fc;font-weight:bold;">• Inquiries Inbox:</span> Secured communications and client contact details linked to listings.<br>
            <span style="color:#a5b4fc;font-weight:bold;">• Staff Registry & Roles:</span> Authorized agent profiles and access level configurations.<br>
            <span style="color:#a5b4fc;font-weight:bold;">• Activity Log:</span> Chronological audit trail of system and listing updates.<br>
            <span style="color:#a5b4fc;font-weight:bold;">• Platform Preferences:</span> Configuration settings for site-wide contacts and branding parameters.<br>
        </div>
    </div>
</section>

<!-- Platform Core Vision -->
<section style="padding:4rem 2rem;background:#f8fafc;text-align:center;">
    <div style="max-width:600px;margin:0 auto;">
        <i class="fas fa-star" style="font-size:3rem;color:var(--primary);margin-bottom:1rem;display:block;"></i>
        <h2 style="color:var(--secondary);margin-bottom:1rem;">Prime Estates Core Vision</h2>
        <p style="color:#4b5563;line-height:1.8;">
            Engineered to deliver a secure, robust, and highly-optimized real estate search and management experience in Tanzania. <br><br>
            Providing: Verified listings, professional client contact management, state-of-the-art security, 
            tailored search options, and printable catalog reports.
        </p>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
