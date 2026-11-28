<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// PRG Pattern: Only process if it's a POST request
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $user_id = $_SESSION['user_id'];
    
    $name   = trim($_POST['name'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    
    $country_code = trim($_POST['country_code'] ?? '+91');
    $phone_number = trim($_POST['phone_number'] ?? '');
    
    if(empty($name)){
        header("Location: profile.php?error=" . urlencode("Name cannot be empty."));
        exit();
    }

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        header("Location: profile.php?error=" . urlencode("Invalid email format."));
        exit();
    }
    
    $full_phone = '';
    if (!empty($phone_number)) {
        if (!preg_match('/^\+[1-9]\d{0,2}$/', $country_code)) {
            header("Location: profile.php?error=" . urlencode("Invalid country code."));
            exit();
        }
        if (!preg_match('/^[0-9]{10}$/', $phone_number)) {
            header("Location: profile.php?error=" . urlencode("Mobile number must be exactly 10 digits."));
            exit();
        }
        $full_phone = $country_code . ' ' . $phone_number;
    }

    $stmt = $conn->prepare("UPDATE users SET name=?, gender=?, email=?, phone=? WHERE id=?");
    $stmt->bind_param("ssssi", $name, $gender, $email, $full_phone, $user_id);
    
    if($stmt->execute()){
        // PRG Redirect: Success
        header("Location: profile.php?success=" . urlencode("Profile updated successfully."));
        exit();
    } else {
        // PRG Redirect: Database Error
        header("Location: profile.php?error=" . urlencode("Error updating profile."));
        exit();
    }

} else {
    // PRG Redirect: Kick out anyone trying to access this file via GET directly
    header("Location: profile.php");
    exit();
}
?>