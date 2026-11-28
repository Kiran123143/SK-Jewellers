<?php
session_start();
include "db.php";

// 1. Security Check
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

// 2. Strict PRG Pattern
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['user_id']) && isset($_POST['status'])){
    
    $user_id = intval($_POST['user_id']);
    $status = $_POST['status'];

    // --- NEW: Whitelist Validation ---
    // Make absolutely sure the status is ONLY 'active' or 'deactivated'
    $allowed_statuses = ['active', 'deactivated'];
    if (!in_array($status, $allowed_statuses)) {
        header("Location: admin_dashboard.php?error=invalid_status_value");
        exit();
    }
    // ---------------------------------

    $stmt = $conn->prepare("UPDATE users SET account_status = ? WHERE id = ?");
    
    if ($stmt) {
        $stmt->bind_param("si", $status, $user_id);
        
        if($stmt->execute()){
            header("Location: admin_dashboard.php?success=user_status_updated");
            exit();
        } else {
            header("Location: admin_dashboard.php?error=db_update_failed");
            exit();
        }
    } else {
        header("Location: admin_dashboard.php?error=db_prepare_failed");
        exit();
    }
    
} else {
    header("Location: admin_dashboard.php");
    exit();
}
?>