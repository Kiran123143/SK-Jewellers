<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'login_required']);
    exit();
}

if (isset($_POST['product_id'])) {
    $user_id = $_SESSION['user_id'];
    $product_id = intval($_POST['product_id']);

    // Check if the item is already in the wishlist (Toggle logic)
    $check = $conn->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
    $check->bind_param("ii", $user_id, $product_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        // Item exists: REMOVE IT
        $delete = $conn->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
        $delete->bind_param("ii", $user_id, $product_id);
        $delete->execute();
        $action = 'removed';
    } else {
        // Item does NOT exist: Check capacity limit before ADDING
        $limit_check = $conn->prepare("SELECT COUNT(*) AS total_items FROM wishlist WHERE user_id = ?");
        $limit_check->bind_param("i", $user_id);
        $limit_check->execute();
        $current_count = $limit_check->get_result()->fetch_assoc()['total_items'];

        if ($current_count >= 8) {
            // Block addition and send 'wishlist_full' status
            echo json_encode(['status' => 'wishlist_full']);
            exit();
        }

        // Capacity is fine, insert the new item
        $insert = $conn->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
        $insert->bind_param("ii", $user_id, $product_id);
        $insert->execute();
        $action = 'added';
    }

    // Get fresh count to update the navbar badge
    $count_stmt = $conn->prepare("SELECT COUNT(*) AS total FROM wishlist WHERE user_id = ?");
    $count_stmt->bind_param("i", $user_id);
    $count_stmt->execute();
    $count_res = $count_stmt->get_result()->fetch_assoc();

    echo json_encode([
        'status' => 'success',
        'action' => $action,
        'new_count' => $count_res['total']
    ]);
}
?>