<?php
session_start();
include "db.php";

// Security check: must be logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$cart_id = intval($_POST['cart_id']);

// Delete ONLY if this cart item belongs to the logged-in user
$stmt = $conn->prepare("DELETE FROM carts WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $cart_id, $user_id);
$stmt->execute();

header("Location: cart.php");
exit();
?>