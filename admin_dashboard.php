<?php
require 'db.php';
include 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// Calculate revenue
$stmt = $pdo->query("SELECT SUM(amount) as revenue FROM bookings WHERE payment_status = 'Completed'");
$revenue = $stmt->fetch(PDO::FETCH_ASSOC)['revenue'] ?? 0;

// Fetch all bookings
$stmt = $pdo->query("
    SELECT b.*, u.name as user_name, pb.bay_number, pa.name as area_name 
    FROM bookings b 
    JOIN users u ON b.user_id = u.id 
    JOIN parking_bays pb ON b.bay_id = pb.id 
    JOIN parking_areas pa ON pb.area_id = pa.id 
    ORDER BY b.booking_time DESC
");
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="row mb-4">
    <div class="col-md-9">
        <h2 class="fw-bold text-dark">Admin Dashboard</h2>
        <p class="text-muted">Manage all bookings and parking details.</p>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white shadow-sm border-0 text-center py-3 h-100">
            <h5 class="fw-bold mb-1">Total Revenue</h5>
            <h2 class="mb-0 fw-bold">$<?php echo number_format($revenue, 2); ?></h2>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
                <h5 class="m-0 fw-bold">Recent Bookings</h5>
                <a href="admin_bays.php" class="btn btn-warning text-dark fw-bold btn-sm rounded-pill shadow-sm">Manage Areas & Bays</a>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 bg-white">
                    <thead class="bg-light text-dark">
                        <tr>
                            <th>User Name</th>
                            <th>Area</th>
                            <th>Bay</th>
                            <th>Date/Time</th>
                            <th>Duration</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Txn ID</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($b['user_name']); ?></td>
                            <td><?php echo htmlspecialchars($b['area_name']); ?></td>
                            <td><span class="badge bg-secondary">Slot <?php echo htmlspecialchars($b['bay_number']); ?></span></td>
                            <td><?php echo date('Y-m-d H:i', strtotime($b['booking_time'])); ?></td>
                            <td><?php echo $b['duration']; ?> Hr(s)</td>
                            <td><strong class="text-success">$<?php echo number_format($b['amount'], 2); ?></strong></td>
                            <td>
                                <?php if ($b['payment_status'] === 'Completed'): ?>
                                    <span class="badge bg-success shadow-sm">Paid</span>
                                <?php
    else: ?>
                                    <span class="badge bg-warning text-dark shadow-sm">Pending</span>
                                <?php
    endif; ?>
                            </td>
                            <td><small class="text-muted fw-bold"><?php echo htmlspecialchars($b['transaction_id'] ?? '-'); ?></small></td>
                        </tr>
                        <?php
endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
