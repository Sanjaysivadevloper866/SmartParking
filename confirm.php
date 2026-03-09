<?php
require 'db.php';
include 'header.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['booking_id'])) {
    header('Location: index.php');
    exit;
}

$booking_id = $_GET['booking_id'];
$stmt = $pdo->prepare("
    SELECT b.*, pb.bay_number, pa.name as area_name 
    FROM bookings b 
    JOIN parking_bays pb ON b.bay_id = pb.id 
    JOIN parking_areas pa ON pb.area_id = pa.id 
    WHERE b.id = ? AND b.user_id = ?
");
$stmt->execute([$booking_id, $_SESSION['user_id']]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    echo "<div class='alert alert-danger'>Booking not found.</div>";
    include 'footer.php';
    exit;
}

?>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card shadow border-0 p-5 text-center bg-white rounded-4">
            <div class="text-success mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                  <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                </svg>
            </div>
            <h2 class="fw-bold text-dark mb-4">Booking Confirmed!</h2>
            
            <div class="border rounded p-4 bg-light text-start shadow-sm mb-4">
                <div class="row mb-2">
                    <div class="col-6 text-muted fw-bold">Transaction ID:</div>
                    <div class="col-6 text-end fw-bold"><?php echo htmlspecialchars($booking['transaction_id']); ?></div>
                </div>
                <div class="row mb-2">
                    <div class="col-6 text-muted fw-bold">Parking Area:</div>
                    <div class="col-6 text-end fw-bold"><?php echo htmlspecialchars($booking['area_name']); ?></div>
                </div>
                <div class="row mb-2">
                    <div class="col-6 text-muted fw-bold">Slot Number:</div>
                    <div class="col-6 text-end fw-bold"><span class="badge bg-dark fs-6"><?php echo htmlspecialchars($booking['bay_number']); ?></span></div>
                </div>
                <div class="row mb-2">
                    <div class="col-6 text-muted fw-bold">Duration:</div>
                    <div class="col-6 text-end fw-bold"><?php echo $booking['duration']; ?> Hour(s)</div>
                </div>
                <div class="row mb-2">
                    <div class="col-6 text-muted fw-bold">Amount Paid:</div>
                    <div class="col-6 text-end text-success fw-bold fs-5">$<?php echo number_format($booking['amount'], 2); ?></div>
                </div>
            </div>

            <a href="dashboard.php" class="btn btn-outline-primary btn-lg rounded-pill px-5 fw-bold w-100">View My Bookings</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
