<?php
session_start();
include "db.php";

// ------------------ ADMIN AUTH CHECK ------------------
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

/* ---------- DELETE PRODUCT ---------- */
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])){

    $product_id = intval($_POST['product_id']);

    /* Get product image first to delete file from folder */
    $stmt = $conn->prepare("SELECT image FROM products WHERE id=?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if($product){
        $imagePath = "PICS/" . $product['image'];

        /* Delete physical image file if exists */
        if(file_exists($imagePath) && !empty($product['image'])){
            unlink($imagePath);
        }

        /* Delete record from database */
        $deleteStmt = $conn->prepare("DELETE FROM products WHERE id=?");
        $deleteStmt->bind_param("i", $product_id);
        
        if($deleteStmt->execute()){
            header("Location: admin_dashboard.php?msg=deleted");
            exit();
        } else {
            echo "Error deleting record: " . $conn->error;
        }
    }
} else {
    header("Location: admin_dashboard.php");
}
?>