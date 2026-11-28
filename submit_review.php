<?php
session_start();
include "db.php";

// 1. Security Check
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $user_id = $_SESSION['user_id'];
    
    // Safely grab the required fields
    $product_id = intval($_POST['product_id'] ?? 0);
    $order_id = intval($_POST['order_id'] ?? 0);
    $rating = intval($_POST['rating'] ?? 0);
    
    // Safely grab optional text (defaults to empty string if left blank)
    $review_text = isset($_POST['review_text']) ? trim($_POST['review_text']) : "";
    
    // ==========================================
    // STRICT "ONE REVIEW PER ORDER" CHECK
    // ==========================================
    $check_stmt = $conn->prepare("SELECT id FROM reviews WHERE order_id = ? AND user_id = ?");
    $check_stmt->bind_param("ii", $order_id, $user_id);
    $check_stmt->execute();
    if($check_stmt->get_result()->num_rows > 0){
        // PRG Redirect: Prevent duplicate insertion
        header("Location: orders.php?error=already_reviewed");
        exit();
    }

    // Fallback security: cap text at 500 characters
    if(strlen($review_text) > 500) {
        $review_text = substr($review_text, 0, 500);
    }

    // Default to empty if no photo is uploaded
    $photo_name = "";

    // Handle Photo Upload ONLY if a file was actually uploaded (error == 0 / UPLOAD_ERR_OK)
    if(isset($_FILES['review_photo']) && $_FILES['review_photo']['error'] == UPLOAD_ERR_OK){
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $file_name = $_FILES['review_photo']['name'];
        $file_tmp = $_FILES['review_photo']['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        if(in_array($file_ext, $allowed_extensions)){
            $new_name = "rev_" . time() . "_" . rand(1000, 9999) . "." . $file_ext;
            $upload_path = "PICS/" . $new_name;
            if(move_uploaded_file($file_tmp, $upload_path)){
                $photo_name = $new_name;
            }
        } else {
            // PRG Redirect: User uploaded a file, but wrong format
            header("Location: review_product.php?product_id=$product_id&order_id=$order_id&error=invalid_format");
            exit();
        }
    }

    // Insert Data into Database (Empty text or empty photo name will insert perfectly here)
    $stmt = $conn->prepare("INSERT INTO reviews (user_id, product_id, order_id, rating, review_text, photo) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiiss", $user_id, $product_id, $order_id, $rating, $review_text, $photo_name);
    
    if($stmt->execute()){
        // PRG Redirect: Success!
        header("Location: orders.php?msg=review_submitted");
        exit();
    } else {
        // PRG Redirect: Database failure
        header("Location: orders.php?error=db_fail");
        exit();
    }
} else {
    // PRG Redirect: Kick out anyone trying to load this page via GET request
    header("Location: orders.php");
    exit();
}
?>