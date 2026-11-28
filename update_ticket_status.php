<?php
session_start();
include "db.php";

// 1. Security Check: Make sure an admin is making this change
if(!isset($_SESSION['admin_id'])){
    // PRG Redirect: Send them back to login instead of showing a blank screen
    header("Location: admin_login.php");
    exit();
}

// 2. Strict PRG Pattern: Only process POST requests with the correct data
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ticket_id']) && isset($_POST['status'])){
    
    $ticket_id = intval($_POST['ticket_id']);
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE support_tickets SET status = ? WHERE id = ?");
    
    if ($stmt) {
        $stmt->bind_param("si", $status, $ticket_id);
        
        if($stmt->execute()){
            // PRG Redirect: Success!
            header("Location: admin_support.php?success=status_updated");
            exit();
        } else {
            // PRG Redirect: Database update failed
            header("Location: admin_support.php?error=db_update_failed");
            exit();
        }
    } else {
        // PRG Redirect: Database prepare failed
        header("Location: admin_support.php?error=db_prepare_failed");
        exit();
    }
    
} else {
    // PRG Redirect: Kick out stray GET requests or missing POST data
    header("Location: admin_support.php");
    exit();
}
?>