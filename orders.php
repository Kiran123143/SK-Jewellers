<?php
// ----------------------------
// Enable error reporting
// ----------------------------
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ----------------------------
// Start session and DB
// ----------------------------
session_start();
include "db.php";

// ----------------------------
// Redirect if not logged in
// ----------------------------
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// ----------------------------
// Fetch orders for this user 
// ----------------------------
// NEW: Added LEFT JOIN for reviews to get review_id and existing_rating
$query = "
SELECT 
    orders.id,
    orders.product_id,
    orders.price,
    orders.quantity,
    orders.order_date,
    orders.delivered_date,
    orders.cancelled_date,
    orders.recipient_name,
    orders.phone,
    orders.house_no,
    orders.street_name,
    orders.landmark,
    orders.city,
    orders.state,
    orders.pincode,
    products.name AS product_name,
    products.image AS product_image,
    products.quantity AS current_stock,
    orders.order_status,
    reviews.id AS review_id,
    reviews.rating AS existing_rating
FROM orders
LEFT JOIN products ON orders.product_id = products.id
LEFT JOIN reviews ON orders.id = reviews.order_id
WHERE orders.user_id = ?
ORDER BY orders.id DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$stmt->bind_result(
    $id,
    $product_id,
    $price,
    $quantity,
    $order_date,
    $delivered_date,
    $cancelled_date,
    $recipient_name,
    $phone,
    $house_no,
    $street_name,
    $landmark,
    $city,
    $state,
    $pincode,
    $product_name,
    $product_image,
    $current_stock,
    $order_status,
    $review_id,
    $existing_rating
);

// ----------------------------
// Store orders in array
// ----------------------------
$orders = [];

while($stmt->fetch()){
    $orders[]=[
        "id" => $id,
        "product_id" => $product_id,
        "price" => $price,
        "quantity" => $quantity,
        "order_date" => $order_date,
        "delivered_date" => $delivered_date,
        "cancelled_date" => $cancelled_date,
        "recipient_name" => $recipient_name,
        "phone" => $phone,
        "house_no" => $house_no,
        "street_name" => $street_name,
        "landmark" => $landmark,
        "city" => $city,
        "state" => $state,
        "pincode" => $pincode,
        "product_name" => $product_name,
        "product_image" => $product_image,
        "current_stock" => $current_stock,
        "order_status" => $order_status,
        "review_id" => $review_id,
        "existing_rating" => $existing_rating
    ];
}

$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
<title>My Orders</title>

<style>

/* ----------------------------
Page Styling
---------------------------- */

body{
    margin:0;
    font-family:Poppins,sans-serif;
    background-image:url('login-bg.jpg');
    background-size:cover;
    background-position:center;
}

.page-title{
    text-align:center;
    margin-top:120px;
    font-family:'Cormorant Garamond', serif;
    font-size:64px;
    letter-spacing:6px;
}

/* ----------------------------
Orders Container
---------------------------- */

.orders-wrapper{
    width:90%;
    margin:60px auto;
    display:flex;
    flex-direction:column;
    gap:25px;
}

/* ----------------------------
Single Order Row
---------------------------- */

.order-card{
    background:white;
    border-radius:15px;
    padding:20px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
    transition:.3s;
}

.order-card:hover{
    transform:translateY(-5px);
}

/* ----------------------------
Product Image
---------------------------- */

.product-image{
    width:120px;
    height:120px;
    object-fit:cover;
    border-radius:12px;
    border:2px solid #333;
}

/* ----------------------------
Middle Section (product info)
---------------------------- */

.order-info{
    flex:1;
    margin-left:20px;
}

.product-name{
    font-size:18px;
    font-weight:600;
    margin-bottom:6px;
}

.order-meta{
    font-size:14px;
    color:#666;
    margin-top:4px;
}

/* ----------------------------
Star Rating & Review Styles
---------------------------- */
.rating-container {
    margin-top: 8px;
}

.star {
    font-size: 24px;
    color: #ddd; 
    cursor: pointer;
    transition: color 0.2s;
    line-height: 1;
}

.star.active {
    color: #FFD700; 
}

.write-review-btn {
    display: none; 
    margin-top: 5px;
    font-size: 13px;
    color: #B71C1C;
    font-weight: 600;
    text-decoration: none;
}

.write-review-btn:hover {
    text-decoration: underline;
}

/* ----------------------------
Right Section
---------------------------- */

.order-right{
    text-align:right;
}

.price{
    font-size:18px;
    font-weight:600;
    margin-bottom:10px;
}

/* ----------------------------
Buttons
---------------------------- */

.track-btn{
    padding:8px 14px;
    border:none;
    border-radius:8px;
    background:#2874f0;
    color:white;
    cursor:pointer;
    font-size:13px;
}

.track-btn:hover{
    background:#1f5fd1;
}

/* ----------------------------
No Orders
---------------------------- */

.no-orders{
    text-align:center;
    font-size:22px;
    margin-top:100px;
}

</style>
</head>

<body>

<?php include "navbar.php"; ?>

<h1 class="page-title">My Orders</h1>

<div class="orders-wrapper">

<?php if(count($orders)>0){ ?>

    <?php foreach($orders as $row){ ?>

    <div class="order-card">

        <img class="product-image" src="PICS/<?php echo htmlspecialchars($row['product_image']); ?>">

        <div class="order-info">

            <div class="product-name">
                <?php echo htmlspecialchars($row['product_name']); ?>
            </div>

            <div class="order-meta">
                Quantity: <?php echo $row['quantity']; ?>
            </div>

            <?php if(isset($row['order_status']) && $row['order_status'] == 'Delivered'): ?>
                
                <div class="order-meta" style="color: #28a745; font-weight: 600;">
                    Delivered on: <?php echo !empty($row['delivered_date']) ? date("d M Y", strtotime($row['delivered_date'])) : 'Recently'; ?>
                </div>
                
                <?php if(!empty($row['review_id'])): ?>
                    <div class="rating-container">
                        <div class="order-meta" style="margin-bottom: 2px;">Your Rating:</div>
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <span class="star <?php echo ($i <= $row['existing_rating']) ? 'active' : ''; ?>" style="cursor: default;">&#9733;</span>
                        <?php endfor; ?>
                    </div>
                <?php else: ?>
                    <div class="rating-container" id="rating-<?php echo $row['id']; ?>">
                        <span class="star" onclick="rateProduct(<?php echo $row['id']; ?>, 1)">&#9733;</span>
                        <span class="star" onclick="rateProduct(<?php echo $row['id']; ?>, 2)">&#9733;</span>
                        <span class="star" onclick="rateProduct(<?php echo $row['id']; ?>, 3)">&#9733;</span>
                        <span class="star" onclick="rateProduct(<?php echo $row['id']; ?>, 4)">&#9733;</span>
                        <span class="star" onclick="rateProduct(<?php echo $row['id']; ?>, 5)">&#9733;</span>
                        <br>
                        <a href="review_product.php?product_id=<?php echo $row['product_id']; ?>&order_id=<?php echo $row['id']; ?>" 
                           class="write-review-btn" id="review-link-<?php echo $row['id']; ?>">
                            Write a Review
                        </a>
                    </div>
                <?php endif; ?>

            <?php elseif(isset($row['order_status']) && $row['order_status'] == 'Cancelled'): ?>

                <div class="order-meta" style="color: red; font-weight: 600; font-size: 16px;">
                    Cancelled
                </div>
                <div class="order-meta" style="color: grey;">
                    Delivery was unsuccessful on <?php echo !empty($row['cancelled_date']) ? date("d M Y", strtotime($row['cancelled_date'])) : date("d M Y", strtotime($row['order_date'])); ?>
                </div>

            <?php else: ?>
                
                <div class="order-meta">
                    Order Date: <?php echo date("d M Y", strtotime($row['order_date'])); ?>
                </div>
                <div class="order-meta">
                    Status: <?php echo htmlspecialchars($row['order_status'] ?? 'Placed'); ?>
                </div>

            <?php endif; ?>

        </div>

        <div class="order-right">

            <div class="price">
                ₹<?php echo $row['price']; ?>
            </div>

            <a href="order_details.php?id=<?php echo $row['id']; ?>">
                <button class="track-btn">Track Order</button>
            </a>

        </div>

    </div>

    <?php } ?>

<?php } else { ?>

    <div class="no-orders">
        No Orders Found
    </div>

<?php } ?>

</div>

<script>
function rateProduct(orderId, rating) {
    let container = document.getElementById('rating-' + orderId);
    let stars = container.getElementsByClassName('star');
    
    for (let i = 0; i < stars.length; i++) {
        if (i < rating) {
            stars[i].classList.add('active');
        } else {
            stars[i].classList.remove('active');
        }
    }
    
    let reviewLink = document.getElementById('review-link-' + orderId);
    let baseUrl = reviewLink.getAttribute('href').split('&rating=')[0];
    reviewLink.setAttribute('href', baseUrl + '&rating=' + rating);
    
    reviewLink.style.display = 'inline-block';
}
</script>

</body>
</html>