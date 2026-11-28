<?php
// ==========================================
// REGISTRATION PROCESSOR
// ==========================================
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

// 1. Only capture the fields that are actually in your index.php signup form
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if(empty($name) || empty($email) || empty($password)){
    header("Location: index.php?signup_error=" . urlencode("All required fields must be filled"));
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: index.php?signup_error=" . urlencode("Invalid email format"));
    exit();
}

// 2. Check if email already exists
$check = $conn->prepare("SELECT id FROM users WHERE email=?");
if (!$check) {
    die("Database error: " . $conn->error);
}
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if($check->num_rows > 0){
    header("Location: index.php?signup_error=" . urlencode("Email already exists"));
    exit();
}

// 3. Hash password and set default role
$hashed = password_hash($password, PASSWORD_DEFAULT);
$role = "user";

// 4. Insert ONLY the basic fields into the database
$stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");

if (!$stmt) {
    die("Database error on insert: " . $conn->error);
}

// Bind 4 strings ("ssss")
$stmt->bind_param("ssss", $name, $email, $hashed, $role);

if($stmt->execute()){
    // PRG Pattern: Redirect to index on success
    header("Location: index.php?signup=success");
    exit();
} else {
    header("Location: index.php?signup_error=" . urlencode("Registration failed. Please try again."));
    exit();
}
?>


