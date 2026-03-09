<?php
require 'db.php';
include 'header.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$area_id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM parking_areas WHERE id = ?");
$stmt->execute([$area_id]);
$area = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$area) {
    echo "<div class='alert alert-danger'>Invalid Parking Area</div>";
    include 'footer.php';
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM parking_bays WHERE area_id = ?");
$stmt->execute([$area_id]);
$bays = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold text-center">
            <?php echo htmlspecialchars($area['name']); ?> 
            <span class="badge bg-success shadow-sm align-middle fs-6">$<?php echo $area['price_per_hour']; ?>/hr</span>
        </h2>
        <p class="text-center text-muted"><?php echo htmlspecialchars($area['location']); ?></p>
    </div>
</div>

<div class="row g-3">
    <?php foreach ($bays as $bay): ?>
        <div class="col-md-3 col-6">
            <?php if ($bay['status'] === 'Available'): ?>
                <a href="book.php?bay_id=<?php echo $bay['id']; ?>" class="text-decoration-none">
                    <div class="card bay-card bay-available shadow-sm">
                        <h5>Slot <?php echo htmlspecialchars($bay['bay_number']); ?></h5>
                        <p class="mb-0 small fw-bold">Available</p>
                    </div>
                </a>
            <?php
    else: ?>
                <div class="card bay-card bay-occupied shadow-sm">
                    <h5>Slot <?php echo htmlspecialchars($bay['bay_number']); ?></h5>
                    <p class="mb-0 small fw-bold">Occupied</p>
                </div>
            <?php
    endif; ?>
        </div>
    <?php
endforeach; ?>
</div>

<div class="mt-4 text-center">
    <p class="text-muted"><small>Click on any available slot to book it.</small></p>
</div>

<?php include 'footer.php'; ?>
