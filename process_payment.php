<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$product_id      = intval($_POST['product_id']);
$amount          = floatval($_POST['amount']);
$quantity        = intval($_POST['quantity']);
$recipient_name  = trim($_POST['recipient_name']);
$phone           = trim($_POST['phone']);
$address         = trim($_POST['address']);
$city            = trim($_POST['city']);
$state           = trim($_POST['state']);
$pincode         = trim($_POST['pincode']);

$status = "Paid";

/* Save payment */
$stmt = $conn->prepare("INSERT INTO payments(user_id, product_id, amount, status) VALUES(?,?,?,?)");
if(!$stmt){
    die("Prepare failed for payments: " . $conn->error);
}
$stmt->bind_param("iids", $user_id, $product_id, $amount, $status);
$stmt->execute();

/* Create order */
$stmt2 = $conn->prepare("INSERT INTO orders(user_id, product_id, quantity, price, recipient_name, phone, address, city, state, pincode) VALUES(?,?,?,?,?,?,?,?,?,?)");
if(!$stmt2){
    die("Prepare failed for orders: " . $conn->error);
}
$stmt2->bind_param(
    "iiisssssss",
    $user_id,
    $product_id,
    $quantity,
    $amount,
    $recipient_name,
    $phone,
    $address,
    $city,
    $state,
    $pincode
);
$stmt2->execute();

header("Location: orders.php");
exit();
?>