<?php
// ==========================================
// BULK USER DELETE PROCESSOR
// ==========================================
session_start();
include "db.php";

// Security Check: Only admins can perform this action
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['user_ids'])){
    $ids = $_POST['user_ids']; // Array of user IDs to delete
    
    // SAFETY FEATURE: Prevent the logged-in admin from deleting themselves
    $logged_in_admin = $_SESSION['admin_id'];
    $ids = array_diff($ids, [$logged_in_admin]);
    
    if(empty($ids)){
        echo "<script>alert('Error: You cannot delete yourself or no users were selected.'); window.location.href='admin_dashboard.php';</script>";
        exit();
    }

    // Prepare the SQL: DELETE FROM users WHERE id IN (?, ?, ?)
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $conn->prepare("DELETE FROM users WHERE id IN ($placeholders)");
    
    // Bind the IDs dynamically
    $types = str_repeat('i', count($ids));
    $stmt->bind_param($types, ...$ids);
    
    if($stmt->execute()){
        $count = count($ids);
        echo "<script>
                alert('Successfully deleted $count user(s).');
                window.location.href = 'admin_dashboard.php';
              </script>";
    } else {
        echo "<script>
                alert('Database Error: " . $conn->error . "');
                window.location.href = 'admin_dashboard.php';
              </script>";
    }
    $stmt->close();
} else {
    // If someone tries to access this file directly without POST data
    header("Location: admin_dashboard.php");
    exit();
}
?>