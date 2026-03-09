<?php
require 'db.php';
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT b.*, pb.bay_number, pa.name as area_name 
    FROM bookings b 
    JOIN parking_bays pb ON b.bay_id = pb.id 
    JOIN parking_areas pa ON pb.area_id = pa.id 
    WHERE b.user_id = ?
    ORDER BY b.booking_time DESC
");
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="row mb-4">
    <div class="col-12 text-center">
        <h2 class="fw-bold text-dark">My Bookings</h2>
        <p class="text-muted">Manage all your recent bookings.</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-10">
        <?php if (count($bookings) > 0): ?>
            <div class="table-responsive shadow-sm rounded-3">
                <table class="table table-hover align-middle mb-0 bg-white">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>Transaction ID</th>
                            <th>Area</th>
                            <th>Bay</th>
                            <th>Time</th>
                            <th>Duration</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($b['transaction_id'] ?? 'Pending'); ?></strong></td>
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
                        </tr>
                        <?php
    endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php
else: ?>
            <div class="text-center mt-5">
                <p class="text-muted mb-4 fs-5">You have no bookings yet.</p>
                <a href="index.php" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow">Book a slot now</a>
            </div>
        <?php
endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
