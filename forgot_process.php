<?php
include "db.php";

if(!isset($_POST['email'])){ die("Email required"); }

$email = $_POST['email'];

// check if user exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
$stmt->bind_param("s",$email);
$stmt->execute();
$stmt->store_result();

if($stmt->num_rows == 0){
    echo "If the email exists, a reset link has been sent.";
    exit();
}

// generate token
$token = bin2hex(random_bytes(32));
$expires = date("Y-m-d H:i:s", strtotime("+30 minutes"));

// store token
$stmt2 = $conn->prepare("INSERT INTO password_resets (email, token, expires) VALUES (?, ?, ?)");
$stmt2->bind_param("sss",$email,$token,$expires);
$stmt2->execute();

// send email (for local testing, echo link)
$resetLink = "http://localhost/project/reset.php?token=$token";
// mail($email, "Password Reset", "Click here: $resetLink");
echo "Reset link: <a href='$resetLink'>$resetLink</a>";
?>
