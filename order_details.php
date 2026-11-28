<?php
// -----------------------------------
// Enable errors
// -----------------------------------
error_reporting(E_ALL);
ini_set('display_errors',1);

session_start();
include "db.php";

// -----------------------------------
// Check login
// -----------------------------------
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// -----------------------------------
// Validate order id
// -----------------------------------
if(!isset($_GET['id'])){
    die("Invalid Order");
}

$order_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// -----------------------------------
// Fetch order from database
// -----------------------------------
$query = "
SELECT 
orders.*,
products.name AS product_name,
products.image AS product_image,
products.quantity AS current_stock
FROM orders
LEFT JOIN products ON orders.product_id = products.id
WHERE orders.id=? AND orders.user_id=?
";

$stmt = $conn->prepare($query);
$stmt->bind_param("ii",$order_id,$user_id);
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

<title>Order Details</title>

<style>

/* -----------------------------
Page Background
------------------------------*/

body{
margin:0;
font-family:Poppins,sans-serif;
background-image:url('login-bg.jpg');
background-size:cover;
background-position:center;
}

/* -----------------------------
Main Container
------------------------------*/

.container{
width:900px;
margin:140px auto;
background:white;
border-radius:25px;
padding:40px;
box-shadow:0 15px 35px rgba(0,0,0,0.15);
}

/* -----------------------------
Title
------------------------------*/

.page-title{
text-align:center;
font-family:'Cormorant Garamond', serif;
font-size:42px;
letter-spacing:4px;
margin-bottom:40px;
}

/* -----------------------------
Product Section
------------------------------*/

.product-section{
display:flex;
gap:30px;
align-items:center;
border-bottom:1px solid #eee;
padding-bottom:25px;
}

.product-section img{
width:160px;
height:160px;
object-fit:cover;
border-radius:20px;
border:2px solid #333;
}

.product-info h2{
margin:0;
font-size:22px;
}

.meta{
margin-top:8px;
color:#666;
font-size:14px;
}

.price{
font-size:20px;
font-weight:600;
margin-top:10px;
}

/* -----------------------------
Timeline Section
------------------------------*/

.timeline{
margin-top:40px;
}

.section-title{
font-size:20px;
font-weight:600;
margin-bottom:20px;
}

.timeline-step{
display:flex;
align-items:center;
margin-bottom:15px;
}

.circle{
width:22px;
height:22px;
border-radius:50%;
border:2px solid #bbb;
display:flex;
align-items:center;
justify-content:center;
font-size:12px;
color:white;
margin-right:10px;
background:white;
}

.step-text{
font-size:14px;
}

/* -----------------------------
Address Section
------------------------------*/

.address-box{
margin-top:35px;
padding:20px;
background:#f8f8f8;
border-radius:12px;
font-size:14px;
line-height:1.6;
}

.address-title{
font-weight:600;
margin-bottom:8px;
}

/* -----------------------------
Buttons
------------------------------*/

.back-btn{
margin-top:30px;
display:inline-block;
padding:10px 18px;
background:#2874f0;
color:white;
border-radius:8px;
text-decoration:none;
font-size:14px;
}

.back-btn:hover{
background:#1f5fd1;
}

.timeline-step.active .circle{
background:#28a745;
border-color:#28a745;
}

.timeline-step.active .step-text{
font-weight:600;
}

.cancel-btn{
margin-top:12px;
padding:10px 18px;
background:#e53935;
color:white;
border:none;
border-radius:8px;
cursor:pointer;
font-size:14px;
}

.cancel-btn:hover{
background:#c62828;
}

.buy-again-btn{
margin-top:12px;
padding:10px 18px;
background:#ff9800;
color:white;
border:none;
border-radius:8px;
cursor:pointer;
font-size:14px;
}

.buy-again-btn:hover{
background:#fb8c00;
}

</style>
</head>
<body>

<?php include "navbar.php"; ?>

<div class="container">

<h1 class="page-title">Order Details</h1>

<div class="product-section">

<img src="PICS/<?php echo htmlspecialchars($order['product_image']); ?>">

<div class="product-info">

<h2><?php echo htmlspecialchars($order['product_name']); ?></h2>

<div class="meta">
Quantity: <?php echo $order['quantity']; ?>
</div>

<div class="meta">
Order Date: <?php echo date("d M Y",strtotime($order['order_date'])); ?>
</div>

<div class="price">
₹<?php echo $order['price']; ?>
</div>

<?php
// Determine if Cancel Order is allowed
$cancel_allowed = ($status == "Placed" || $status == "Confirmed");
?>

<?php if($cancel_allowed){ ?>
<form action="cancel_order.php" method="POST">
<input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
<button class="cancel-btn">Cancel Order</button>
</form>
<?php } ?>

<?php if($status == "Cancelled" || $status == "Delivered"){ ?>
    <?php if(isset($order['current_stock']) && $order['current_stock'] > 0){ ?>
        <form action="buy_again.php" method="POST">
            <input type="hidden" name="product_id" value="<?php echo $order['product_id']; ?>">
            <button class="buy-again-btn">Buy Again</button>
        </form>
    <?php } else { ?>
        <button class="buy-again-btn" style="background: #999; cursor: not-allowed;" disabled>
            Out of Stock
        </button>
    <?php } ?>
<?php } ?>

</div>
</div>

<div class="timeline">

<div class="section-title">Order Status</div>

<?php
$steps = ["Placed","Confirmed","Shipped","Out for Delivery","Delivered"];

if($status == "Cancelled"){
    echo "<p style='color:red;font-weight:600'>Order Cancelled</p>";
}
else{
    foreach($steps as $step){
        $completed = (array_search($step,$steps) <= array_search($status,$steps));
?>

<div class="timeline-step <?php echo $completed ? 'active' : ''; ?>">

<div class="circle">
<?php if($completed){ echo '✓'; } ?>
</div>

<div class="step-text">
<?php echo $step; ?>
</div>

</div>

<?php } } ?>

</div>

<div class="address-box">

<div class="address-title">Delivery Address</div>

<strong><?php echo htmlspecialchars($order['recipient_name']); ?></strong><br>
<?php echo htmlspecialchars($order['house_no']); ?>, <?php echo htmlspecialchars($order['street_name']); ?>
<?php echo !empty($order['landmark']) ? ', ' . htmlspecialchars($order['landmark']) : ''; ?><br>
<?php echo htmlspecialchars($order['city']); ?>, <?php echo htmlspecialchars($order['state']); ?> - <?php echo htmlspecialchars($order['pincode']); ?><br>
<strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?>

</div>

<a href="orders.php" class="back-btn">← Back to Orders</a>

</div>

</body>
</html>