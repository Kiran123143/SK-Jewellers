<?php
session_start();
include "db.php";

// Admin check
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

if(!isset($_GET['id'])){
    die("Invalid Order");
}

$order_id = intval($_GET['id']);

// Fetch order without the user_id restriction
$query = "
SELECT 
orders.*,
products.name AS product_name,
products.image AS product_image,
users.email AS user_email
FROM orders
LEFT JOIN products ON orders.product_id = products.id
LEFT JOIN users ON orders.user_id = users.id
WHERE orders.id=?
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    die("Order not found");
}

$order = $result->fetch_assoc();
$status = $order['order_status'] ?? "Placed";
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin - Order Details</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
    body{ margin:0; font-family:Poppins,sans-serif; background-image:url('login-bg.jpg'); background-size:cover; background-position:center; }
    .container{ width:900px; margin:80px auto; background:white; border-radius:25px; padding:40px; box-shadow:0 15px 35px rgba(0,0,0,0.15); }
    .page-title{ text-align:center; font-family:'Cormorant Garamond', serif; font-size:42px; letter-spacing:4px; margin-bottom:40px; }
    .product-section{ display:flex; gap:30px; align-items:center; border-bottom:1px solid #eee; padding-bottom:25px; }
    .product-section img{ width:160px; height:160px; object-fit:cover; border-radius:20px; border:2px solid #333; }
    .product-info h2{ margin:0; font-size:22px; }
    .meta{ margin-top:8px; color:#666; font-size:14px; }
    .price{ font-size:20px; font-weight:600; margin-top:10px; }
    .address-box{ margin-top:35px; padding:20px; background:#f8f8f8; border-radius:12px; font-size:14px; line-height:1.6; }
    .address-title{ font-weight:600; margin-bottom:8px; font-size:18px; color:#B71C1C; }
    .back-btn{ margin-top:30px; display:inline-block; padding:10px 18px; background:#C9A45C; color:#2E2E2E; border-radius:25px; text-decoration:none; font-size:14px; font-weight:600; transition:0.3s;}
    .back-btn:hover{ background:#B71C1C; color:white; }
    .status-badge { display:inline-block; padding:6px 12px; border-radius:20px; background:#eee; font-weight:600; font-size:14px; margin-top:10px;}
</style>
</head>
<body>

<div class="container">
    <h1 class="page-title">Admin Order Viewer</h1>

    <div class="product-section">
        <img src="PICS/<?php echo htmlspecialchars($order['product_image'] ?? ''); ?>">
        <div class="product-info">
            <h2><?php echo htmlspecialchars($order['product_name'] ?? 'Unknown'); ?></h2>
            <div class="meta">Order ID: #<?php echo $order['id']; ?></div>
            <div class="meta">Quantity: <?php echo $order['quantity']; ?></div>
            <div class="meta">Date: <?php echo date("d M Y g:i A",strtotime($order['order_date'])); ?></div>
            <div class="price">₹<?php echo $order['price']; ?></div>
            <div class="status-badge">Current Status: <?php echo $status; ?></div>
        </div>
    </div>

    <div class="address-box">
        <div class="address-title">Customer & Shipping Info</div>
        <strong>Account Email:</strong> <?php echo htmlspecialchars($order['user_email'] ?? 'N/A'); ?><br><br>
        <strong>Recipient:</strong> <?php echo htmlspecialchars($order['recipient_name']); ?><br>
        <strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?><br>
        <strong>Address:</strong><br>
        <?php echo htmlspecialchars($order['house_no']); ?>, <?php echo htmlspecialchars($order['street_name']); ?>
        <?php echo !empty($order['landmark']) ? ', ' . htmlspecialchars($order['landmark']) : ''; ?><br>
        <?php echo htmlspecialchars($order['city']); ?>, <?php echo htmlspecialchars($order['state']); ?> - <?php echo htmlspecialchars($order['pincode']); ?>
    </div>

    <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>

</body>
</html>