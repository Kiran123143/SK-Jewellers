<?php
session_start();
include "db.php";

if($_SERVER["REQUEST_METHOD"] === "POST"){

    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if(empty($email) || empty($password)){
        die("Missing value in the form!");
    }

    // First check admin table
    $stmt = $conn->prepare("SELECT id,email,password FROM admin WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 1){
        $admin = $result->fetch_assoc();
    } else {
        // Check users table for role='admin'
        $stmt = $conn->prepare("SELECT id,email,password FROM users WHERE email=? AND role='admin'");
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows === 1){
            $admin = $result->fetch_assoc();
        } else {
            die("Admin not found");
        }
    }

    if(!password_verify($password,$admin['password'])){
        die("Wrong password");
    }

    session_regenerate_id(true);
    unset($_SESSION['user_id'], $_SESSION['email'], $_SESSION['name'], $_SESSION['role']);
    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_email'] = $admin['email'];

    header("Location: admin_dashboard.php");
    exit();
}
?>


<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

<style>
body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#f3f3f3;
    font-family:Arial;
}

.box{
    background:white;
    padding:40px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,.2);
    width:320px;
}

input{
    width:100%;
    padding:12px;
    margin:12px 0;
}

button{
    width:100%;
    padding:12px;
    background:#C9A45C;
    border:none;
    font-weight:bold;
}
</style>

</head>

<body>

<div class="box">

<h2>Admin Login</h2>

<form method="POST">

<input type="email" name="email" placeholder="Admin Email" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit">Login</button>

</form>

</div>

</body>
</html>
