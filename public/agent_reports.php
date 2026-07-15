<?php
// public/agent_reports.php — Properties and Sales Report for Agents.
// Demonstrates OOP principles, encapsulation, and reporting capabilities.

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../classes/Agent.php';
require_once __DIR__ . '/../classes/Property.php';
require_once __DIR__ . '/../classes/Payment.php';

require_agent();

$agentModel = new Agent();
$agent = $agentModel->findByUserId($_SESSION['user_id']);
$agentId = $agent ? $agent['id'] : 0;

$propertyModel = new Property();
$paymentModel = new Payment();

// Fetch properties listed by this agent
$properties = $propertyModel->findAll([
    'owner_type' => 'agent',
    'agent_id'   => $agentId
]);

// Fetch successfully sold properties for this agent
$sold_properties = $paymentModel->findSoldPropertiesForAgent($agentId);

// Calculate values
$total_portfolio_value = array_sum(array_column($properties, 'price'));
$total_sales_value = array_sum(array_column($sold_properties, 'amount'));

$page_title = 'My Properties & Sales Report';
include __DIR__ . '/../includes/header.php';
?>

<div style="max-width:1100px;margin:0 auto;">

    <!-- Report Header Card -->
    <div class="card" style="margin-bottom:2rem;">
        <div class="card-header" style="background:linear-gradient(135deg,var(--primary),var(--secondary));color:white;padding:2rem;">
            <div>
                <h2 style="color:white;margin:0;font-size:1.75rem;">
                    <i class="fas fa-chart-line"></i> Properties & Sales Report
                </h2>
                <p style="color:rgba(255,255,255,0.8);margin:0.5rem 0 0;">
                    Generated on <?php echo date('F d, Y \a\t H:i'); ?> &nbsp;|&nbsp; Agent: <?php echo htmlspecialchars($agent['username'] ?? 'Agent'); ?>
                </p>
            </div>
            <div style="display:flex;gap:0.75rem;">
                <button onclick="window.print()" class="btn" style="background:rgba(255,255,255,0.15);color:white;border:1px solid rgba(255,255,255,0.4);cursor:pointer;padding:0.5rem 1rem;border-radius:6px;">
                    <i class="fas fa-print"></i> Print Report
                </button>
                <a href="agent_properties.php" class="btn" style="background:rgba(255,255,255,0.1);color:white;border:1px solid rgba(255,255,255,0.3);text-decoration:none;padding:0.5rem 1rem;border-radius:6px;font-size:0.9rem;">
                    <i class="fas fa-arrow-left"></i> Back to Properties
                </a>
            </div>
        </div>

        <!-- Summary Statistics Grid -->
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1.5rem;padding:2rem;background:#f8fafc;border-top:1px solid #e2e8f0;">
            <div style="text-align:center;">
                <div style="font-size:2.5rem;font-weight:800;color:var(--primary);"><?php echo count($properties); ?></div>
                <div style="color:#64748b;font-weight:600;text-transform:uppercase;font-size:0.85rem;">Total Listings</div>
            </div>
            <div style="text-align:center;">
                <div style="font-size:2.5rem;font-weight:800;color:var(--accent);">
                    <?php echo number_format($total_portfolio_value / 1000000, 1); ?>M
                </div>
                <div style="color:#64748b;font-weight:600;text-transform:uppercase;font-size:0.85rem;">Portfolio Value (TZS)</div>
            </div>
            <div style="text-align:center;">
                <div style="font-size:2.5rem;font-weight:800;color:#10b981;"><?php echo count($sold_properties); ?></div>
                <div style="color:#64748b;font-weight:600;text-transform:uppercase;font-size:0.85rem;">Properties Sold</div>
            </div>
            <div style="text-align:center;">
                <div style="font-size:2.5rem;font-weight:800;color:#0ea5e9;">
                    <?php echo number_format($total_sales_value / 1000000, 1); ?>M
                </div>
                <div style="color:#64748b;font-weight:600;text-transform:uppercase;font-size:0.85rem;">Total Sales Revenue</div>
            </div>
        </div>
    </div>

    <!-- Section 1: Properties List -->
    <div class="card" style="margin-bottom:2.5rem;">
        <div class="card-header" style="background:#f8fafc;padding:1.25rem 2rem;border-bottom:1px solid #e2e8f0;">
            <h3 style="margin:0;font-size:1.2rem;color:var(--secondary);"><i class="fas fa-home" style="color:var(--primary);margin-right:0.5rem;"></i> My Property Listings</h3>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width:8%;">#</th>
                        <th style="width:37%;">Property Name</th>
                        <th style="width:25%;">Location</th>
                        <th style="width:15%;">Price (TZS)</th>
                        <th style="width:15%;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($properties as $index => $prop): ?>
                        <tr>
                            <td style="color:#64748b;font-weight:600;"><?php echo $index + 1; ?></td>
                            <td style="font-weight:700;"><?php echo htmlspecialchars($prop['name']); ?></td>
                            <td><i class="fas fa-map-marker-alt" style="color:var(--primary);margin-right:0.25rem;"></i> <?php echo htmlspecialchars($prop['location']); ?></td>
                            <td style="font-weight:700;color:var(--primary);"><?php echo number_format($prop['price']); ?></td>
                            <td>
                                <?php if (($prop['status'] ?? 'available') === 'sold'): ?>
                                    <span class="badge" style="background:#fee2e2;color:#ef4444;font-size:0.75rem;padding:2px 8px;border-radius:20px;font-weight:700;">SOLD</span>
                                <?php else: ?>
                                    <span class="badge" style="background:#e6f4ea;color:#137333;font-size:0.75rem;padding:2px 8px;border-radius:20px;font-weight:700;">AVAILABLE</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($properties)): ?>
                        <tr>
                            <td colspan="5" style="text-align:center;color:#64748b;padding:3rem;">No properties listed by you yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Section 2: Successful Sales -->
    <div class="card">
        <div class="card-header" style="background:#f8fafc;padding:1.25rem 2rem;border-bottom:1px solid #e2e8f0;">
            <h3 style="margin:0;font-size:1.2rem;color:var(--secondary);"><i class="fas fa-hand-holding-usd" style="color:#10b981;margin-right:0.5rem;"></i> Successful Sales & Transactions</h3>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width:8%;">#</th>
                        <th style="width:37%;">Property Name</th>
                        <th style="width:25%;">Client Name</th>
                        <th style="width:15%;">Price (TZS)</th>
                        <th style="width:15%;">Sold On</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sold_properties as $index => $sold): ?>
                        <tr>
                            <td style="color:#64748b;font-weight:600;"><?php echo $index + 1; ?></td>
                            <td style="font-weight:700;"><?php echo htmlspecialchars($sold['property_name']); ?></td>
                            <td><i class="fas fa-user-circle" style="color:var(--primary);margin-right:0.25rem;"></i> <?php echo htmlspecialchars($sold['client_name']); ?></td>
                            <td style="font-weight:700;color:#059669;"><?php echo number_format($sold['amount']); ?></td>
                            <td style="color:#64748b;"><?php echo date('M d, Y', strtotime($sold['paid_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($sold_properties)): ?>
                        <tr>
                            <td colspan="5" style="text-align:center;color:#64748b;padding:3rem;">No properties sold yet. Once a client completes a payment, it will appear here.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<style>
@media print {
    .sidebar, .top-nav, .btn, a[href] { display: none !important; }
    .card { box-shadow: none; border: 1px solid #ccc; }
    body { background: white; }
}
</style>

<?php include __DIR__ . '/../includes/footer.php'; ?>
