<?php
require 'db.php';
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['bay_id'])) {
    header('Location: index.php');
    exit;
}

$bay_id = $_GET['bay_id'];

// Get Bay and Area info
$stmt = $pdo->prepare("
    SELECT pb.*, pa.name as area_name, pa.location, pa.price_per_hour 
    FROM parking_bays pb 
    JOIN parking_areas pa ON pb.area_id = pa.id 
    WHERE pb.id = ? AND pb.status = 'Available'
");
$stmt->execute([$bay_id]);
$bay = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$bay) {
    echo "<div class='container mt-5 alert alert-danger text-center shadow-sm'><h3>This slot is not available or does not exist.</h3><a href='index.php' class='btn btn-primary mt-3'>Go Back</a></div>";
    include 'footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $duration = (int)$_POST['duration'];
    $amount = $duration * $bay['price_per_hour'];

    // Create pending booking
    $stmt = $pdo->prepare("INSERT INTO bookings (user_id, bay_id, duration, amount, payment_status) VALUES (?, ?, ?, ?, 'Pending')");
    $stmt->execute([$_SESSION['user_id'], $bay['id'], $duration, $amount]);
    $booking_id = $pdo->lastInsertId();

    header("Location: pay.php?booking_id=$booking_id");
    exit;
}

?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow p-4 border-0">
            <h3 class="text-center fw-bold mb-4 text-primary">Book Parking Slot</h3>
            
            <div class="mb-3 p-3 bg-light rounded text-center border">
                <h5 class="fw-bold m-0"><?php echo htmlspecialchars($bay['area_name']); ?></h5>
                <p class="text-muted mb-1"><?php echo htmlspecialchars($bay['location']); ?></p>
                <div class="badge bg-dark fs-5 mt-2">Slot: <?php echo htmlspecialchars($bay['bay_number']); ?></div>
            </div>

            <form method="POST" id="bookingForm">
                <div class="mb-3">
                    <label class="form-label fw-bold">Select Duration (Hours)</label>
                    <select name="duration" id="duration" class="form-select form-select-lg bg-light" required>
                        <option value="1">1 Hour</option>
                        <option value="2">2 Hours</option>
                        <option value="3">3 Hours</option>
                        <option value="4">4 Hours</option>
                        <option value="5">5 Hours</option>
                        <option value="12">12 Hours</option>
                        <option value="24">24 Hours (Full Day)</option>
                    </select>
                </div>
                
                <div class="mb-4 d-flex justify-content-between align-items-center p-3 border rounded bg-white shadow-sm">
                    <h5 class="m-0 text-muted">Total Price</h5>
                    <h3 class="m-0 text-success fw-bold" id="totalPrice">$<?php echo number_format($bay['price_per_hour'], 2); ?></h3>
                </div>

                <button type="submit" class="btn btn-success btn-lg w-100 fw-bold shadow-sm">Proceed to Payment</button>
            </form>
        </div>
    </div>
</div>

<script>
    const pricePerHour = <?php echo $bay['price_per_hour']; ?>;
    document.getElementById('duration').addEventListener('change', function() {
        const total = this.value * pricePerHour;
        document.getElementById('totalPrice').innerText = '$' + total.toFixed(2);
    });
</script>

<?php include 'footer.php'; ?>
