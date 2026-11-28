<?php
// ==========================================
// BULK PRODUCT DELETE PROCESSOR
// ==========================================
session_start();
include "db.php";

// Security Check: Only admins can perform this action
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['product_ids'])){
    $ids = $_POST['product_ids']; // Array of product IDs to delete
    
    // Prepare the SQL: DELETE FROM products WHERE id IN (?, ?, ?)
    // This is safer and faster than deleting one by one
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $conn->prepare("DELETE FROM products WHERE id IN ($placeholders)");
    
    // Bind the IDs dynamically ('i' for each integer ID)
    $types = str_repeat('i', count($ids));
    $stmt->bind_param($types, ...$ids);
    
    if($stmt->execute()){
        $count = count($ids);
        echo "<script>
                alert('Successfully deleted $count product(s).');
                window.location.href = 'admin_dashboard.php';
              </script>";
    } else {
        echo "<script>
                alert('Database Error: " . $conn->error . "');
                window.location.href = 'admin_dashboard.php';
              </script>";
    }
    $stmt->close();
} else {
    // Redirect back if no IDs were sent or if accessed directly
    header("Location: admin_dashboard.php");
    exit();
}
?>