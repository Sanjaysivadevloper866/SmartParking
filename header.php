<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Parking System</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">SmartParking</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link text-white text-decoration-none" href="index.php">Home</a>
                </li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li class="nav-item"><a class="nav-link text-white text-decoration-none" href="admin_dashboard.php">Admin Panel</a></li>
                    <?php
    else: ?>
                        <li class="nav-item"><a class="nav-link text-white text-decoration-none" href="dashboard.php">My Bookings</a></li>
                    <?php
    endif; ?>
                    <li class="nav-item">
                        <a class="nav-link text-white bg-danger rounded px-3 py-1 ms-2" href="logout.php">Logout</a>
                    </li>
                <?php
else: ?>
                    <li class="nav-item">
                        <a class="nav-link text-white text-decoration-none" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark bg-warning rounded fw-bold px-3 py-1 ms-2" href="register.php">Register</a>
                    </li>
                <?php
endif; ?>
            </ul>
        </div>
    </div>
</nav>
<div class="container main-container py-3">
