<?php
// SQL Server Database Configuration
$host = 'localhost\\SQLEXPRESS,1433';  // Update with your SQL Server instance
$dbname = 'medical_booking';
$username = 'sa';  // Update with your SQL Server username
$password = 'YourStrongPassword123';  // Update with your SQL Server password

try {
    $pdo = new PDO("sqlsrv:Server=$host;Database=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("SET ANSI_NULLS ON");
    $pdo->exec("SET QUOTED_IDENTIFIER ON");
    $pdo->exec("SET ARITHABORT ON");
    $pdo->exec("SET NUMERIC_ROUNDABORT OFF");
    $pdo->exec("SET CONCAT_NULL_YIELDS_NULL ON");
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage() . "\nUpdate config.php with correct SQL Server details.");
}

// Helper functions for API
function fetch($pdo, $sql, $params = []) {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function fetchAll($pdo, $sql, $params = []) {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function execute($pdo, $sql, $params = []) {
    $stmt = $pdo->prepare($sql);
    return $stmt->execute($params);
}

// User registration
function registerUser($pdo, $name, $email, $phone, $password) {
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, 'patient')";
    return execute($pdo, $sql, [$name, $email, $phone, $hashed]);
}

// User login
function loginUser($pdo, $email, $password) {
    $user = fetch($pdo, "SELECT * FROM users WHERE email = ?", [$email]);
    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}

// Book appointment
function bookAppointment($pdo, $patient_id, $doctor_id, $hospital_id, $date, $time) {
    $sql = "INSERT INTO appointments (patient_id, doctor_id, hospital_id, appointment_date, appointment_time, status) VALUES (?, ?, ?, ?, ?, 'pending')";
    return execute($pdo, $sql, [$patient_id, $doctor_id, $hospital_id, $date, $time]);
}

// Add review (simplified)
function addReview($pdo, $patient_id, $doctor_id, $rating, $comment) {
    $sql = "INSERT INTO reviews (patient_id, doctor_id, rating, comment) VALUES (?, ?, ?, ?)";
    return execute($pdo, $sql, [$patient_id, $doctor_id, $rating, $comment]);
}
?>

