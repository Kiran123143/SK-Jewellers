<?php
session_start();
include "db.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if product ID is provided
if (isset($_GET['id'])) {
    $user_id = $_SESSION['user_id'];
    $product_id = $_GET['id'];

    // Delete the specific item from the wishlist table
    $stmt = $conn->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $user_id, $product_id);

    if ($stmt->execute()) {
        // Redirect back to wishlist with a success message
        header("Location: wishlist.php?msg=removed");
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    header("Location: wishlist.php");
}
exit();
?>