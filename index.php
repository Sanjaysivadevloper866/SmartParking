<?php
require 'db.php';
include 'header.php';

$stmt = $pdo->query("SELECT * FROM parking_areas");
$areas = $stmt->fetchAll(PDO::FETCH_ASSOC);

$current_url = "http://$_SERVER[HTTP_HOST]" . dirname($_SERVER['REQUEST_URI']);
?>

<div class="row mb-4">
    <div class="col-12 text-center">
        <h1 class="fw-bold text-dark">Find Your Parking Spot</h1>
        <p class="text-muted">Select an area or scan its QR code to book a slot.</p>
    </div>
</div>

<div class="row g-4">
    <?php foreach ($areas as $area): ?>
    <?php
    $url_to_encode = $current_url . "/area.php?id=" . $area['id'];
    $qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($url_to_encode);
?>
    <div class="col-md-6 col-lg-4">
        <div class="card h-100 p-3 text-center">
            <h4 class="card-title fw-bold text-primary mt-2"><?php echo htmlspecialchars($area['name']); ?></h4>
            <p class="text-muted mb-2"><?php echo htmlspecialchars($area['location']); ?></p>
            <p class="fw-bold text-success mb-3">$<?php echo number_format($area['price_per_hour'], 2); ?> / hour</p>
            <div class="qr-container mb-3">
                <img src="<?php echo $qr_url; ?>" alt="QR Code" class="img-fluid" width="150">
            </div>
            <a href="area.php?id=<?php echo $area['id']; ?>" class="btn btn-outline-primary fw-bold rounded-pill w-100">
                View Bays & Book
            </a>
        </div>
    </div>
    <?php
endforeach; ?>
</div>

<?php include 'footer.php'; ?>
