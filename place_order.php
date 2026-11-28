<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Updated Shipping Details
$recipient_name = trim($_POST['recipient_name']);
$phone          = trim($_POST['phone']);
$house_no       = trim($_POST['house_no']);
$street_name    = trim($_POST['street_name']);
$landmark       = trim($_POST['landmark'] ?? ''); // Optional
$city           = trim($_POST['city']);
$state          = trim($_POST['state']);
$pincode        = trim($_POST['pincode']);

$product_ids = $_POST['product_id'];
$quantities = $_POST['quantity'];
$prices = $_POST['price'];

// PRG FIX: Redirect instead of using die()
if(empty($recipient_name) || empty($phone) || empty($house_no) || empty($street_name) || empty($city) || empty($state) || empty($pincode)){
    header("Location: cart.php?error=missing_fields");
    exit();
}

$stmt = $conn->prepare("INSERT INTO orders(user_id, product_id, quantity, price, recipient_name, phone, house_no, street_name, landmark, city, state, pincode) VALUES(?,?,?,?,?,?,?,?,?,?,?,?)");

for($i=0; $i<count($product_ids); $i++){
    // Updated bind_param: 12 parameters (iiisssssssss)
    $stmt->bind_param("iiisssssssss", 
        $user_id,
        $product_ids[$i],
        $quantities[$i],
        $prices[$i],
        $recipient_name,
        $phone,
        $house_no,
        $street_name,
        $landmark,
        $city,
        $state,
        $pincode
    );
    $stmt->execute();

    // -------------------------
    // Deduct Stock
    // -------------------------
    $update_stock = $conn->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ?");
    $update_stock->bind_param("ii", $quantities[$i], $product_ids[$i]);
    $update_stock->execute();
}

// Clear Cart
$clear_cart = $conn->prepare("DELETE FROM carts WHERE user_id=?");
$clear_cart->bind_param("i", $user_id);
$clear_cart->execute();

// PRG FIX: Pure server-side redirect to the Orders page
header("Location: orders.php?msg=order_placed");
exit();
?>