<?php
// public/report_properties.php — Printable and CSV-exportable property report.
// Demonstrates the Reporting feature requirement.

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

require_admin();

require_once __DIR__ . '/../classes/Payment.php';

$propertyModel = new Property();
$properties    = $propertyModel->findAll();

$paymentModel = new Payment();
$sold_properties = $paymentModel->findAllSoldProperties();
$sold_map = [];
foreach ($sold_properties as $sp) {
    $sold_map[$sp['property_id']] = $sp;
}

$total_value = array_sum(array_column($properties, 'price'));

// Calculate stats
$sold_count = 0;
$total_sales_revenue = 0;
foreach ($properties as $p) {
    if (($p['status'] ?? 'available') === 'sold') {
        $sold_count++;
        $total_sales_revenue += $p['price'];
    }
}

// CSV Export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="properties_report_' . date('Y-m-d') . '.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['#', 'Property Name', 'Location', 'Type', 'Price (TZS)', 'Status', 'Purchaser', 'Sold On', 'Listed On']);

    foreach ($properties as $i => $p) {
        $status = strtoupper($p['status'] ?? 'available');
        $purchaser = '';
        $sold_on = '';
        if ($status === 'SOLD' && isset($sold_map[$p['id']])) {
            $purchaser = $sold_map[$p['id']]['client_name'];
            $sold_on = date('Y-m-d', strtotime($sold_map[$p['id']]['paid_at']));
        }

        fputcsv($output, [
            $i + 1,
            $p['name'],
            $p['location'],
            $p['property_type'],
            number_format($p['price'], 2),
            $status,
            $purchaser,
            $sold_on,
            date('Y-m-d', strtotime($p['created_at'])),
        ]);
    }

    fclose($output);
    exit();
}

$page_title = 'Properties Report';
include __DIR__ . '/../includes/header.php';
?>

<div style="max-width:1100px;margin:0 auto;">

    <!-- Report Header -->
    <div class="card" style="margin-bottom:2rem;">
        <div class="card-header" style="background:linear-gradient(135deg,var(--primary),var(--secondary));color:white;padding:2rem;">
            <div>
                <h2 style="color:white;margin:0;font-size:1.75rem;">
                    <i class="fas fa-chart-bar"></i> Properties Report
                </h2>
                <p style="color:rgba(255,255,255,0.8);margin:0.5rem 0 0;">
                    Generated on <?php echo date('F d, Y \a\t H:i'); ?> &nbsp;|&nbsp; Prime Estates Management System
                </p>
            </div>
            <div style="display:flex;gap:0.75rem;">
                <a href="report_properties.php?export=csv" class="btn" style="background:rgba(255,255,255,0.15);color:white;border:1px solid rgba(255,255,255,0.4);">
                    <i class="fas fa-file-csv"></i> Export CSV
                </a>
                <button onclick="window.print()" class="btn" style="background:rgba(255,255,255,0.15);color:white;border:1px solid rgba(255,255,255,0.4);">
                    <i class="fas fa-print"></i> Print
                </button>
                <a href="admin_properties.php" class="btn" style="background:rgba(255,255,255,0.1);color:white;border:1px solid rgba(255,255,255,0.3);">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </div>

        <!-- Summary Stats -->
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1.5rem;padding:2rem;background:#f8fafc;">
            <div style="text-align:center;">
                <div style="font-size:2.5rem;font-weight:800;color:var(--primary);"><?php echo count($properties); ?></div>
                <div style="color:#64748b;font-weight:600;text-transform:uppercase;font-size:0.85rem;">Total Listings</div>
            </div>
            <div style="text-align:center;">
                <div style="font-size:2.5rem;font-weight:800;color:var(--accent);">
                    <?php echo number_format($total_value / 1000000, 1); ?>M
                </div>
                <div style="color:#64748b;font-weight:600;text-transform:uppercase;font-size:0.85rem;">Total Portfolio Value (TZS)</div>
            </div>
            <div style="text-align:center;">
                <div style="font-size:2.5rem;font-weight:800;color:#10b981;"><?php echo $sold_count; ?></div>
                <div style="color:#64748b;font-weight:600;text-transform:uppercase;font-size:0.85rem;">Properties Sold</div>
            </div>
            <div style="text-align:center;">
                <div style="font-size:2.5rem;font-weight:800;color:#0ea5e9;">
                    <?php echo number_format($total_sales_revenue / 1000000, 1); ?>M
                </div>
                <div style="color:#64748b;font-weight:600;text-transform:uppercase;font-size:0.85rem;">Total Sales Revenue</div>
            </div>
        </div>
    </div>

    <!-- Properties Table -->
    <div class="card">
        <div class="card-header">
            <h3>Detailed Listing Report</h3>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Property Name</th>
                        <th>Location</th>
                        <th>Type</th>
                        <th>Price (TZS)</th>
                        <th>Status</th>
                        <th>Purchaser</th>
                        <th>Sold On</th>
                        <th>Listed On</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($properties as $i => $p): ?>
                        <?php
                        $status = strtoupper($p['status'] ?? 'available');
                        $purchaser = '-';
                        $sold_on = '-';
                        if ($status === 'SOLD' && isset($sold_map[$p['id']])) {
                            $purchaser = $sold_map[$p['id']]['client_name'];
                            $sold_on = date('M d, Y', strtotime($sold_map[$p['id']]['paid_at']));
                        }
                        ?>
                        <tr>
                            <td style="color:#64748b;font-weight:600;"><?php echo $i + 1; ?></td>
                            <td style="font-weight:700;"><?php echo htmlspecialchars($p['name']); ?></td>
                            <td><i class="fas fa-map-marker-alt" style="color:var(--primary);"></i> <?php echo htmlspecialchars($p['location']); ?></td>
                            <td>
                                <span class="type-badge"><?php echo htmlspecialchars($p['property_type']); ?></span>
                            </td>
                            <td style="font-weight:700;color:var(--primary);"><?php echo number_format($p['price']); ?></td>
                            <td>
                                <?php if ($status === 'SOLD'): ?>
                                    <span class="badge" style="background:#fee2e2;color:#ef4444;font-size:0.75rem;padding:2px 8px;border-radius:20px;font-weight:700;">SOLD</span>
                                <?php else: ?>
                                    <span class="badge" style="background:#e6f4ea;color:#137333;font-size:0.75rem;padding:2px 8px;border-radius:20px;font-weight:700;">AVAILABLE</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($status === 'SOLD'): ?>
                                    <i class="fas fa-user-circle" style="color:var(--primary);margin-right:0.25rem;"></i> <?php echo htmlspecialchars($purchaser); ?>
                                <?php else: ?>
                                    <span style="color:#94a3b8;">-</span>
                                <?php endif; ?>
                            </td>
                            <td style="color:#64748b;"><?php echo $sold_on; ?></td>
                            <td style="color:#64748b;"><?php echo date('M d, Y', strtotime($p['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="background:#f8fafc;font-weight:800;">
                        <td colspan="4" style="padding:1rem 1.5rem;text-align:right;color:var(--secondary);">TOTAL PORTFOLIO VALUE:</td>
                        <td style="padding:1rem 1.5rem;color:var(--primary);font-size:1.1rem;">TZS <?php echo number_format($total_value); ?></td>
                        <td colspan="4"></td>
                    </tr>
                    <tr style="background:#f8fafc;font-weight:800;border-top:1px solid #e2e8f0;">
                        <td colspan="4" style="padding:1rem 1.5rem;text-align:right;color:var(--secondary);">TOTAL SALES REVENUE:</td>
                        <td style="padding:1rem 1.5rem;color:#0ea5e9;font-size:1.1rem;">TZS <?php echo number_format($total_sales_revenue); ?></td>
                        <td colspan="4"></td>
                    </tr>
                </tfoot>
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
