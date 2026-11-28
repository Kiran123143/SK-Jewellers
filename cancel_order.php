<?php
session_start();
include "db.php";

// 1. Security Check
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// 2. Strict PRG Pattern: Only process POST requests
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    
    if(!isset($_POST['order_id'])){
        header("Location: orders.php?error=invalid_request");
        exit();
    }

    $order_id = intval($_POST['order_id']);
    $user_id = $_SESSION['user_id'];

    /* -------------------------
    Check current status, product, and quantity
    ------------------------- */
    $query = "SELECT order_status, product_id, quantity FROM orders WHERE id=? AND user_id=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $order_id, $user_id);
    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows == 0){
        // PRG Redirect: Order not found
        header("Location: orders.php?error=not_found");
        exit();
    }

    $order = $result->fetch_assoc();
    $status = $order['order_status'];
    $product_id = $order['product_id'];
    $quantity = $order['quantity'];

    /* -------------------------
    Allow cancel only before shipping
    ------------------------- */
    if($status == "Placed" || $status == "Confirmed"){

        // 1. Update order status to Cancelled
        $update = "UPDATE orders SET order_status='Cancelled', cancelled_date=NOW() WHERE id=?";
        $stmt_update = $conn->prepare($update);
        $stmt_update->bind_param("i", $order_id);
        
        if($stmt_update->execute()){
            // 2. Restore the stock in the products table
            $restore_stock = "UPDATE products SET quantity = quantity + ? WHERE id=?";
            $stmt_stock = $conn->prepare($restore_stock);
            $stmt_stock->bind_param("ii", $quantity, $product_id);
            $stmt_stock->execute();
            
            // PRG Redirect: Success!
            header("Location: order_details.php?id=" . $order_id . "&success=cancelled");
            exit();
        } else {
            // PRG Redirect: Database failed to update
            header("Location: order_details.php?id=" . $order_id . "&error=db_fail");
            exit();
        }
        
    } else {
        // PRG Redirect: Order is already shipped or delivered and cannot be cancelled
        header("Location: order_details.php?id=" . $order_id . "&error=cannot_cancel");
        exit();
    }

} else {
    // PRG Redirect: Kick out stray GET requests
    header("Location: orders.php");
    exit();
}
?>