<?php
session_start();
include "db.php";

// Make sure an admin is doing this
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

// PRG Pattern: Only process if it's a POST request with the required data
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order_id']) && isset($_POST['order_status'])) {
    
    // Capture the exact order ID and the new status from the form
    $order_id = intval($_POST['order_id']);
    $new_status = $_POST['order_status'];
    $stmt = null;

    // Prepare the correct query based on the new status
    if ($new_status === 'Delivered') {
        $stmt = $conn->prepare("UPDATE orders SET order_status = ?, delivered_date = NOW() WHERE id = ?");
    } elseif ($new_status === 'Cancelled') {
        // Stamp the current time for cancellations
        $stmt = $conn->prepare("UPDATE orders SET order_status = ?, cancelled_date = NOW() WHERE id = ?");
    } else {
        // Otherwise, just update the status normally
        $stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE id = ?");
    }

    if ($stmt) {
        $stmt->bind_param("si", $new_status, $order_id);
        
        if ($stmt->execute()) {
            // PRG Redirect: Success!
            header("Location: admin_dashboard.php?success=status_updated");
            exit();
        } else {
            // PRG Redirect: Database execution failed
            header("Location: admin_dashboard.php?error=db_update_failed");
            exit();
        }
    } else {
        // PRG Redirect: Database prepare failed
        header("Location: admin_dashboard.php?error=db_prepare_failed");
        exit();
    }

} else {
    // PRG Redirect: Kick out stray GET requests or missing POST data
    header("Location: admin_dashboard.php");
    exit();
}
?>