<?php
require 'db.php';
include 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// Add new bay
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_bay') {
    $area_id = $_POST['area_id'];
    $bay_number = $_POST['bay_number'];

    $stmt = $pdo->prepare("INSERT INTO parking_bays (area_id, bay_number, status) VALUES (?, ?, 'Available')");
    $stmt->execute([$area_id, $bay_number]);
    header("Location: admin_bays.php?added=1");
    exit;
}

// Edit or Delete bay
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit_bay') {
    $bay_id = $_POST['bay_id'];
    if (isset($_POST['delete'])) {
        $stmt = $pdo->prepare("DELETE FROM parking_bays WHERE id = ?");
        $stmt->execute([$bay_id]);
    }
    else {
        $bay_number = $_POST['bay_number'];
        $status = $_POST['status'];
        $stmt = $pdo->prepare("UPDATE parking_bays SET bay_number = ?, status = ? WHERE id = ?");
        $stmt->execute([$bay_number, $status, $bay_id]);
    }
    header("Location: admin_bays.php?updated=1");
    exit;
}

$stmt = $pdo->query("SELECT pb.*, pa.name as area_name FROM parking_bays pb JOIN parking_areas pa ON pb.area_id = pa.id ORDER BY area_name, bay_number");
$bays = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query("SELECT * FROM parking_areas");
$areas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold text-dark mb-0">Manage Parking Bays</h2>
            <p class="text-muted">Add, edit, or delete parking slots across all areas.</p>
        </div>
        <a href="admin_dashboard.php" class="btn btn-outline-primary shadow-sm rounded-pill fw-bold">Back to Dashboard</a>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow border-0 p-4">
            <h4 class="fw-bold text-success mb-3">Add New Bay</h4>
            <form method="POST">
                <input type="hidden" name="action" value="add_bay">
                <div class="mb-3">
                    <label class="form-label fw-bold">Select Area</label>
                    <select name="area_id" class="form-select bg-light" required>
                        <?php foreach ($areas as $area): ?>
                            <option value="<?php echo $area['id']; ?>"><?php echo htmlspecialchars($area['name']); ?></option>
                        <?php
endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Slot Number</label>
                    <input type="text" name="bay_number" class="form-control bg-light" required placeholder="e.g. C1">
                </div>
                <button type="submit" class="btn btn-success w-100 fw-bold shadow-sm">Save Slot</button>
            </form>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card shadow border-0 p-4">
            <h4 class="fw-bold text-primary mb-3">Existing Bays</h4>
            <div class="table-responsive">
                <table class="table table-hover align-middle border text-center">
                    <thead class="bg-light">
                        <tr>
                            <th>Area</th>
                            <th>Slot Number</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bays as $bay): ?>
                        <tr>
                            <form method="POST">
                                <input type="hidden" name="action" value="edit_bay">
                                <input type="hidden" name="bay_id" value="<?php echo $bay['id']; ?>">
                                <td><?php echo htmlspecialchars($bay['area_name']); ?></td>
                                <td><input type="text" name="bay_number" value="<?php echo htmlspecialchars($bay['bay_number']); ?>" class="form-control form-control-sm text-center"></td>
                                <td>
                                    <select name="status" class="form-select form-select-sm">
                                        <option value="Available" <?php echo $bay['status'] === 'Available' ? 'selected' : ''; ?>>Available</option>
                                        <option value="Occupied" <?php echo $bay['status'] === 'Occupied' ? 'selected' : ''; ?>>Occupied</option>
                                    </select>
                                </td>
                                <td>
                                    <button type="submit" class="btn btn-sm btn-primary shadow-sm">Update</button>
                                    <button type="submit" name="delete" class="btn btn-sm btn-danger shadow-sm" onclick="return confirm('Delete this slot?')">Delete</button>
                                </td>
                            </form>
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
