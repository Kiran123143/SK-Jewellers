<?php
session_start();
include "db.php";

// 1. Check if an admin is logged in
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

// 2. Process the deletion request
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['review_id'])){
    $review_id = intval($_POST['review_id']);

    // First, fetch the review to see if there is a photo we need to delete from the server
    $fetch_stmt = $conn->prepare("SELECT photo FROM reviews WHERE id = ?");
    $fetch_stmt->bind_param("i", $review_id);
    $fetch_stmt->execute();
    $res = $fetch_stmt->get_result();

    if($res->num_rows > 0){
        $review = $res->fetch_assoc();
        
        // If a photo exists, delete the actual file from the PICS folder
        if(!empty($review['photo'])){
            $file_path = "PICS/" . $review['photo'];
            if(file_exists($file_path)){
                unlink($file_path); // This deletes the physical file
            }
        }

        // Now, safely delete the review record from the database
        $del_stmt = $conn->prepare("DELETE FROM reviews WHERE id = ?");
        $del_stmt->bind_param("i", $review_id);
        $del_stmt->execute();
    }
}

// 3. Redirect seamlessly back to the admin dashboard
header("Location: admin_dashboard.php");
exit();
?>