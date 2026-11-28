<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(!isset($_POST['product_id'])){
    // PRG: Redirect instead of using die()
    header("Location: orders.php"); 
    exit();
}

$user_id = $_SESSION['user_id'];
$product_id = intval($_POST['product_id']);

// ==========================================
// CHECK TOTAL CART CAPACITY (MAX 10)
// ==========================================
$qty_check = $conn->prepare("SELECT SUM(quantity) AS total_qty FROM carts WHERE user_id = ?");
$qty_check->bind_param("i", $user_id);
$qty_check->execute();
$current_cart_qty = intval($qty_check->get_result()->fetch_assoc()['total_qty']);

if($current_cart_qty >= 10) {
    // PRG IMPLEMENTATION: Redirect with error query string
    header("Location: cart.php?error=cart_full");
    exit();
}

// ==========================================
// FETCH LIVE STOCK & STRICT ZERO CHECK
// ==========================================
$stock_stmt = $conn->prepare("SELECT quantity FROM products WHERE id = ?");
$stock_stmt->bind_param("i", $product_id);
$stock_stmt->execute();
$product_data = $stock_stmt->get_result()->fetch_assoc();

// If product was deleted or stock is 0
if(!$product_data || $product_data['quantity'] <= 0) {
    // PRG IMPLEMENTATION
    header("Location: cart.php?error=out_of_stock");
    exit();
}

$available_stock = intval($product_data['quantity']);

// ==========================================
// CHECK EXISTING CART & UPDATE/INSERT
// ==========================================
$stmt = $conn->prepare("SELECT id, quantity FROM carts WHERE user_id=? AND product_id=?");
$stmt->bind_param("ii", $user_id, $product_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){
    $row = $result->fetch_assoc();
    
    // PREVENT EXCEEDING AVAILABLE STOCK
    if ($row['quantity'] >= $available_stock) {
        // PRG IMPLEMENTATION
        header("Location: cart.php?error=stock_limit");
        exit();
    }

    // Increment quantity if already in cart and stock allows
    $new_qty = $row['quantity'] + 1;
    $update = $conn->prepare("UPDATE carts SET quantity=? WHERE id=?");
    $update->bind_param("ii", $new_qty, $row['id']);
    $update->execute();
} else {
    // Add product as new entry
    $insert = $conn->prepare("INSERT INTO carts (user_id, product_id, quantity) VALUES (?, ?, 1)");
    $insert->bind_param("ii", $user_id, $product_id);
    $insert->execute();
}

// PRG PATTERN: Redirect user to cart page (GET request)
header("Location: cart.php?msg=added");
exit();
?>