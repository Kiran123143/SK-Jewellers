<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = trim($_POST['category_name']);
    
    if(!empty($name)){
        $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->bind_param("s", $name);
        $stmt->execute();
    }
}

// THIS IS THE PRG PATTERN: Redirecting after a POST request
header("Location: admin_dashboard.php");
exit();
?>