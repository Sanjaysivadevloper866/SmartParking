<?php
require 'db.php';
include 'header.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $error = "Email already registered.";
    }
    else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $phone, $hashed])) {
            $success = "Registration successful. You can now login.";
        }
        else {
            $error = "Error during registration.";
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4 mt-2 shadow border-0">
            <h3 class="text-center fw-bold mb-4">Register</h3>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php
endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?> <a href="login.php">Login here</a></div>
            <?php
endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold">Full Name</label>
                    <input type="text" name="name" class="form-control bg-light" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Email Address</label>
                    <input type="email" name="email" class="form-control bg-light" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Phone Number</label>
                    <input type="text" name="phone" class="form-control bg-light" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold">Password</label>
                    <input type="password" name="password" class="form-control bg-light" required>
                </div>
                <button type="submit" class="btn btn-warning btn-lg w-100 fw-bold">Register Account</button>
            </form>
            <p class="text-center mt-3 mb-0">Already have an account? <a href="login.php" class="text-decoration-none fw-bold">Login</a></p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
