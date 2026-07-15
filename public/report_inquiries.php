<?php
// public/report_inquiries.php — Printable and CSV-exportable inquiries report.

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

require_admin();

$inquiryModel = new Inquiry();
$inquiries    = $inquiryModel->findAll(); // Decrypts name, email, message

// CSV Export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="inquiries_report_' . date('Y-m-d') . '.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['#', 'Client Name', 'Email', 'Property', 'Message', 'Date Received']);

    foreach ($inquiries as $i => $inq) {
        fputcsv($output, [
            $i + 1,
            $inq['name'],
            $inq['email'],
            $inq['property_name'] ?? 'N/A',
            $inq['message'],
            date('Y-m-d H:i', strtotime($inq['created_at'])),
        ]);
    }

    fclose($output);
    exit();
}

$page_title = 'Inquiries Report';
include __DIR__ . '/../includes/header.php';
?>

<div style="max-width:1100px;margin:0 auto;">

    <!-- Report Header -->
    <div class="card" style="margin-bottom:2rem;">
        <div class="card-header" style="background:linear-gradient(135deg,#7c3aed,var(--secondary));color:white;padding:2rem;">
            <div>
                <h2 style="color:white;margin:0;font-size:1.75rem;">
                    <i class="fas fa-envelope-open-text"></i> Client Inquiries Report
                </h2>
                <p style="color:rgba(255,255,255,0.8);margin:0.5rem 0 0;">
                    Generated on <?php echo date('F d, Y \a\t H:i'); ?> &nbsp;|&nbsp; Prime Estates Management System
                </p>
            </div>
            <div style="display:flex;gap:0.75rem;">
                <a href="report_inquiries.php?export=csv" class="btn" style="background:rgba(255,255,255,0.15);color:white;border:1px solid rgba(255,255,255,0.4);">
                    <i class="fas fa-file-csv"></i> Export CSV
                </a>
                <button onclick="window.print()" class="btn" style="background:rgba(255,255,255,0.15);color:white;border:1px solid rgba(255,255,255,0.4);">
                    <i class="fas fa-print"></i> Print
                </button>
                <a href="admin_inquiries.php" class="btn" style="background:rgba(255,255,255,0.1);color:white;border:1px solid rgba(255,255,255,0.3);">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </div>

        <!-- Summary Stats -->
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1.5rem;padding:2rem;background:#f8fafc;">
            <div style="text-align:center;">
                <div style="font-size:2.5rem;font-weight:800;color:#7c3aed;"><?php echo count($inquiries); ?></div>
                <div style="color:#64748b;font-weight:600;text-transform:uppercase;font-size:0.85rem;">Total Inquiries</div>
            </div>
            <div style="text-align:center;">
                <div style="font-size:2.5rem;font-weight:800;color:var(--primary);">
                    <?php echo count(array_unique(array_column($inquiries, 'email'))); ?>
                </div>
                <div style="color:#64748b;font-weight:600;text-transform:uppercase;font-size:0.85rem;">Unique Clients</div>
            </div>
            <div style="text-align:center;">
                <div style="font-size:2.5rem;font-weight:800;color:var(--accent);">
                    <?php echo count(array_unique(array_column($inquiries, 'property_id'))); ?>
                </div>
                <div style="color:#64748b;font-weight:600;text-transform:uppercase;font-size:0.85rem;">Properties Enquired</div>
            </div>
        </div>
    </div>

    <!-- Inquiries Table -->
    <div class="card">
        <div class="card-header">
            <h3>Detailed Inquiry Report</h3>
            <small style="color:#64748b;">All client records are verified and kept secure under strict privacy compliance.</small>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Client Name</th>
                        <th>Email</th>
                        <th>Property</th>
                        <th>Message</th>
                        <th>Date Received</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($inquiries as $i => $inq): ?>
                        <tr>
                            <td style="color:#64748b;font-weight:600;"><?php echo $i + 1; ?></td>
                            <td style="font-weight:700;"><?php echo htmlspecialchars($inq['name']); ?></td>
                            <td><?php echo htmlspecialchars($inq['email']); ?></td>
                            <td><?php echo htmlspecialchars($inq['property_name'] ?? 'N/A'); ?></td>
                            <td style="color:#4b5563;font-size:0.95rem;max-width:280px;">
                                <?php echo htmlspecialchars($inq['message']); ?>
                            </td>
                            <td style="color:#64748b;white-space:nowrap;">
                                <?php echo date('M d, Y H:i', strtotime($inq['created_at'])); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($inquiries)): ?>
                        <tr>
                            <td colspan="6" style="text-align:center;padding:3rem;color:#64748b;">No inquiries to report.</td>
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
