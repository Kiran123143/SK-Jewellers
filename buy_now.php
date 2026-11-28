<?php
// ==========================================
// BUY NOW LOGIC (Single Item Checkout)
// ==========================================
session_start();

// 1. SECURITY CHECK: Ensure the user is logged in
// We can't let a guest try to buy something without an account!
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// 2. VALIDATE THE REQUEST
// Check if the form was actually submitted with a product ID
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])){
    
    $product_id = intval($_POST['product_id']);
    
    // 3. REDIRECT TO CHECKOUT
    // Since we upgraded checkout.php earlier to accept a product_id via the URL,
    // we can securely send the user straight there!
    header("Location: checkout.php?product_id=" . $product_id);
    exit();
    
} else {
    // Fallback: If someone just types 'buy_now.php' into their browser without clicking a button
    header("Location: home.php");
    exit();
}
?>