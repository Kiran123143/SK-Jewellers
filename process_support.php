<?php
session_start();
include 'db.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $user_id = !empty($_POST['user_id']) ? $_POST['user_id'] : NULL;
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = $_POST['subject'];
    $message = trim($_POST['message']);

    $stmt = $conn->prepare("INSERT INTO support_tickets (user_id, name, email, subject, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $user_id, $name, $email, $subject, $message);
    
    if($stmt->execute()){
        if (isset($_SESSION['user_id'])) {
            // Logged in user returns to home
            header("Location: home.php?msg=Sent");
        } else {
            // Guest/Deactivated user returns to index with a Success flag
            header("Location: index.php?support_success=Your support request has been sent successfully!");
        }
    } else {
        header("Location: index.php?login_error=Failed to send request. Please try again.");
    }
    exit();
}
?>