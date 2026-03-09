<?php
require 'db.php';
include 'header.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['booking_id'])) {
    header('Location: index.php');
    exit;
}

$booking_id = $_GET['booking_id'];
$stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ? AND user_id = ? AND payment_status = 'Pending'");
$stmt->execute([$booking_id, $_SESSION['user_id']]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    echo "<div class='alert alert-danger'>Invalid or already paid booking.</div>";
    include 'footer.php';
    exit;
}

// Generate transaction ID logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $txn_id = 'TXN' . strtoupper(uniqid());

    // Update booking status
    $stmt = $pdo->prepare("UPDATE bookings SET payment_status = 'Completed', transaction_id = ? WHERE id = ?");
    $stmt->execute([$txn_id, $booking_id]);

    // Update bay status
    $stmt = $pdo->prepare("UPDATE parking_bays SET status = 'Occupied' WHERE id = ?");
    $stmt->execute([$booking['bay_id']]);

    header("Location: confirm.php?booking_id=$booking_id");
    exit;
}

// Simulate UPI Link
$upi_id = "merchant@gpay";
$amount = $booking['amount'];
$upi_link = "upi://pay?pa=$upi_id&pn=SmartParking&am=$amount&cu=USD&tn=Booking_$booking_id";
$qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($upi_link);

?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow border-0 text-center p-4">
            <h3 class="fw-bold mb-3 text-dark">Payment Verification</h3>
            <p class="text-muted">Pay securely using Google Pay or any UPI app.</p>
            
            <div class="bg-light p-3 rounded mb-4 shadow-inner">
                <h4 class="text-success fw-bold m-0">Amount: $<?php echo number_format($amount, 2); ?></h4>
            </div>

            <div class="qr-container mb-4">
                <img src="<?php echo $qr_url; ?>" alt="Google Pay QR">
            </div>

            <form method="POST">
                <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm">
                    Simulate Payment Success
                </button>
            </form>
            <p class="mt-3 text-muted small"><i class="text-danger">Click the button above to simulate a successful GPay payment.</i></p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
