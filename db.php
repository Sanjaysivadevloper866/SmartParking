<?php
$host = 'localhost';
$dbname = 'smart_parking';
$username = 'root'; // Default XAMPP username
$password = ''; // Default XAMPP password is empty

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch (PDOException $e) {
    die("Database Connection failed: " . $e->getMessage() . " <br><br><b>Did you import the database.sql file in phpMyAdmin?</b>");
}
?>
