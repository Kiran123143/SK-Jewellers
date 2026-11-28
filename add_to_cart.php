<?php
session_start();
include "db.php";

$is_ajax = isset($_POST['ajax']) ? true : false;

if(!isset($_SESSION['user_id'])){
    if($is_ajax) {
        echo json_encode(['status' => 'login_required']);
    } else {
        header("Location: login.php");
    }
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])){
    $user_id = $_SESSION['user_id'];
    $product_id = intval($_POST['product_id']);
    
    // CHECK TOTAL CART CAPACITY (MAX 10)
    $qty_check = $conn->prepare("SELECT SUM(quantity) AS total_qty FROM carts WHERE user_id = ?");
    $qty_check->bind_param("i", $user_id);
    $qty_check->execute();
    $current_cart_qty = intval($qty_check->get_result()->fetch_assoc()['total_qty']);

    if($current_cart_qty >= 10) {
        if($is_ajax) {
            echo json_encode(['status' => 'cart_full']);
            exit();
        } else {
            // PRG IMPLEMENTATION: Redirect instead of JS back
            header("Location: cart.php?error=cart_full");
            exit();
        }
    }

    // Fetch live stock
    $stock_stmt = $conn->prepare("SELECT quantity FROM products WHERE id = ?");
    $stock_stmt->bind_param("i", $product_id);
    $stock_stmt->execute();
    $product_data = $stock_stmt->get_result()->fetch_assoc();
    $available_stock = intval($product_data['quantity']);

    // STRICT ZERO STOCK CHECK
    if($available_stock <= 0) {
        if($is_ajax) {
            echo json_encode(['status' => 'out_of_stock']);
            exit();
        } else {
            // PRG IMPLEMENTATION: Redirect instead of JS back
            header("Location: home.php?error=out_of_stock");
            exit();
        }
    }

    // Check existing cart
    $check_stmt = $conn->prepare("SELECT id, quantity FROM carts WHERE user_id = ? AND product_id = ?");
    $check_stmt->bind_param("ii", $user_id, $product_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();

    if($result->num_rows > 0){
        $cart_row = $result->fetch_assoc();
        
        // PREVENT EXCEEDING AVAILABLE STOCK
        if ($cart_row['quantity'] >= $available_stock) {
             if($is_ajax) {
                echo json_encode(['status' => 'stock_limit_reached']);
                exit();
            } else {
                header("Location: cart.php?error=stock_limit");
                exit();
            }
        }

        $new_quantity = $cart_row['quantity'] + 1;
        $update_stmt = $conn->prepare("UPDATE carts SET quantity = ? WHERE id = ?");
        $update_stmt->bind_param("ii", $new_quantity, $cart_row['id']);
        $update_stmt->execute();
    } else {
        $insert_stmt = $conn->prepare("INSERT INTO carts (user_id, product_id, quantity) VALUES (?, ?, 1)");
        $insert_stmt->bind_param("ii", $user_id, $product_id);
        $insert_stmt->execute();
    }

    // WISHLIST REMOVAL LOGIC
    if(isset($_POST['from_wishlist']) && $_POST['from_wishlist'] == '1') {
        $del_wish = $conn->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
        $del_wish->bind_param("ii", $user_id, $product_id);
        $del_wish->execute();
    }

    if($is_ajax) {
        $count_stmt = $conn->prepare("SELECT COUNT(*) AS total FROM carts WHERE user_id = ?");
        $count_stmt->bind_param("i", $user_id);
        $count_stmt->execute();
        $count_res = $count_stmt->get_result()->fetch_assoc();

        echo json_encode([
            'status' => 'success',
            'new_count' => $count_res['total']
        ]);
        exit();
    } else {
        // PRG PATTERN: Final redirect to Cart page (GET)
        header("Location: cart.php?msg=added");
        exit();
    }
} else {
    header("Location: home.php");
    exit();
}
?>