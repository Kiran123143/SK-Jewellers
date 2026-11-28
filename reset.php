<?php
include "db.php";

if(!isset($_GET['token'])){
    die("Invalid request");
}

$token = $_GET['token'];
$target_user = null;
$table_name = "";

// 1. Check users table for the token
$stmt = $conn->prepare("SELECT id, reset_expires FROM users WHERE reset_token=?");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 1){
    $target_user = $result->fetch_assoc();
    $table_name = "users";
} else {
    // 2. Check admin table for the token
    $stmt_admin = $conn->prepare("SELECT id, reset_expires FROM admin WHERE reset_token=?");
    $stmt_admin->bind_param("s", $token);
    $stmt_admin->execute();
    $result_admin = $stmt_admin->get_result();
    
    if($result_admin->num_rows == 1){
        $target_user = $result_admin->fetch_assoc();
        $table_name = "admin";
    }
}

// Check if token exists in either table
if(!$target_user){
    die("Invalid or expired token");
}

// Check expiry
if(strtotime($target_user['reset_expires']) < time()){
    die("Token expired. Please request a new reset link.");
}

// Handle password submission
if(isset($_POST['password'])){
    $password = trim($_POST['password']);

    if(strlen($password) < 8 || 
       !preg_match('/[A-Z]/', $password) || 
       !preg_match('/[0-9]/', $password) || 
       !preg_match('/[\W]/', $password)){
        die("Password must be at least 8 characters and include uppercase, number & special character");
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Update the correct table dynamically
    $update_stmt = $conn->prepare("UPDATE $table_name SET password=?, reset_token=NULL, reset_expires=NULL WHERE id=?");
    $update_stmt->bind_param("si", $hashedPassword, $target_user['id']);
    
    if($update_stmt->execute()){
        echo "<div style='text-align:center; margin-top:50px; font-family:sans-serif;'>
                <h2>Password Updated Successfully!</h2>
                <a href='index.php' style='padding:10px 20px; background:#C9A45C; color:#fff; text-decoration:none; border-radius:5px;'>Go to Login</a>
              </div>";
        exit();
    } else {
        die("Error updating password.");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reset Password</title>

<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

body {
    margin: 0;
    min-height: 100vh;
    background-image: url('login-bg.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    font-family: 'Poppins', sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Card */

.container {
    background: rgba(255,255,255,0.96);
    padding: 45px 40px;
    width: 380px;
    border-radius: 22px;
    box-shadow: 0 25px 60px rgba(0,0,0,0.18);
    text-align: center;
    animation: scaleIn 0.4s ease forwards;
}

/* Title */

h2 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 32px;
    margin-bottom: 25px;
}

/* Inputs */

input {
    width: 100%;
    padding: 14px 16px;
    margin: 12px 0;
    border-radius: 10px;
    border: 1px solid #E0D3CB;
    font-size: 15px;
    outline: none;
}

input:focus {
    border-color: #C9A45C;
}

/* Button */

button {
    width: 100%;
    padding: 14px;
    background: #C9A45C;
    color: #2E2E2E;
    border: none;
    border-radius: 30px;
    cursor: pointer;
    margin-top: 20px;
    font-weight: 600;
    letter-spacing: 1px;
}

button:hover {
    transform: scale(1.04);
    box-shadow: 0 10px 25px rgba(201,164,92,0.4);
}

/* Animation */

@keyframes scaleIn {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

</style>
</head>

<body>

<div class="container">

<h2>Reset Password</h2>

<form method="POST">
    <input type="password" name="password" placeholder="Enter new password" required>
    <button type="submit">Update Password</button>
</form>

</div>

</body>
</html>
