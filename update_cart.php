<?php
// ==========================================
// UPDATE CART QUANTITY LOGIC (+ / - Buttons)
// ==========================================
session_start();
include "db.php";

// 1. Security check: must be logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$id = intval($_POST['cart_id']);
$requested_qty = intval($_POST['quantity']);
$qty = $requested_qty;

// Define a default success message for the redirect
$redirect_msg = "updated"; 

// 2. Fetch the live stock limit for this specific product
$check_stmt = $conn->prepare("
    SELECT carts.product_id, products.quantity AS available_stock 
    FROM carts 
    JOIN products ON carts.product_id = products.id 
    WHERE carts.id = ? AND carts.user_id = ?
");
$check_stmt->bind_param("ii", $id, $user_id);
$check_stmt->execute();
$res = $check_stmt->get_result();

if($res->num_rows > 0) {
    $row = $res->fetch_assoc();
    $stock = $row['available_stock'];

    // 3. Cap the quantity at the available stock first
    if($qty > $stock) {
        $qty = $stock; 
        $redirect_msg = "stock_limit"; // Update the message
    }
    
    // 4. CHECK OVERALL CART LIMIT (MAX 10)
    // Find the total quantity of ALL OTHER items in the cart
    $sum_stmt = $conn->prepare("SELECT SUM(quantity) AS other_qty FROM carts WHERE user_id = ? AND id != ?");
    $sum_stmt->bind_param("ii", $user_id, $id);
    $sum_stmt->execute();
    $sum_res = $sum_stmt->get_result()->fetch_assoc();
    $other_qty = intval($sum_res['other_qty']);

    // If other items + the requested new quantity > 10, cap it
    if(($other_qty + $qty) > 10) {
        $qty = 10 - $other_qty; 
        $redirect_msg = "cart_limit"; // Update the message
    }
    
    // 5. Final Check: Update or Delete based on the calculated safe quantity
    if($qty <= 0){
        // If they clicked '-' down to 0, OR if the stock cap forced it to 0, delete it safely
        $stmt = $conn->prepare("DELETE FROM carts WHERE id=? AND user_id=?");
        $stmt->bind_param("ii", $id, $user_id);
        $stmt->execute();
        $redirect_msg = "removed";
    } else {
        // Update the cart with the valid, safe quantity
        $stmt = $conn->prepare("UPDATE carts SET quantity=? WHERE id=? AND user_id=?");
        $stmt->bind_param("iii", $qty, $id, $user_id);
        $stmt->execute();
    }
}

// PRG PATTERN: Final server-side redirect with contextual message
header("Location: cart.php?msg=" . $redirect_msg);
exit();
?>