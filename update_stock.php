<?php
// ==========================================
// STOCK MANAGEMENT LOGIC
// ==========================================
session_start();
include "db.php";

// 1. Security Check: Make sure an admin is making this change
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

// 2. Strict PRG Pattern: Only process POST requests with the correct data
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id']) && isset($_POST['new_quantity'])){
    
    $product_id = intval($_POST['product_id']);
    $new_quantity = intval($_POST['new_quantity']);
    
    // Safety check: Don't allow negative inventory!
    if($new_quantity >= 0){
        $stmt = $conn->prepare("UPDATE products SET quantity = ? WHERE id = ?");
        
        if ($stmt) {
            $stmt->bind_param("ii", $new_quantity, $product_id);
            if ($stmt->execute()) {
                // PRG Redirect: Success!
                header("Location: admin_dashboard.php?success=stock_updated");
                exit();
            } else {
                // PRG Redirect: Database update failed
                header("Location: admin_dashboard.php?error=db_update_failed");
                exit();
            }
        } else {
            // PRG Redirect: Database prepare failed
            header("Location: admin_dashboard.php?error=db_prepare_failed");
            exit();
        }
    } else {
        // PRG Redirect: Tried to enter a negative number
        header("Location: admin_dashboard.php?error=invalid_quantity");
        exit();
    }
    
} else {
    // PRG Redirect: Kick out stray GET requests or missing POST data
    header("Location: admin_dashboard.php");
    exit();
}
?>