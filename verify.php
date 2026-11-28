<?php
include "db.php";

if(isset($_GET['token'])) {
    $token = $_GET['token'];

    // Find the user with this verification token
    $stmt = $conn->prepare("SELECT id, is_verified FROM users WHERE verification_token=?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if($user['is_verified'] == 1) {
            echo "Your account is already verified. You can <a href='index.php'>login</a> now.";
        } else {
            // Update user to verified
            $stmt2 = $conn->prepare("UPDATE users SET is_verified=1, verification_token=NULL WHERE id=?");
            $stmt2->bind_param("i", $user['id']);
            if($stmt2->execute()) {
                echo "Your account has been verified! You can <a href='index.php'>login</a> now.";
            } else {
                echo "Verification failed. Please try again later.";
            }
        }
    } else {
        echo "Invalid verification link.";
    }

} else {
    echo "No token provided.";
}
?>
