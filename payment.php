<?php
session_start();
include "db.php";

$product_id = $_POST['product_id'];
$price = $_POST['price'];
$quantity = $_POST['quantity'];

$total = $price * $quantity;
?>

<!DOCTYPE html>

<html>
<head>
<title>Payment</title>

<style>

body{
margin:0;
font-family:Poppins,sans-serif;
background-image:url('login-bg.jpg');
background-size:cover;
background-position:center;
}

.payment-box{
width:400px;
margin:150px auto;
background:white;
padding:30px;
border-radius:30px;
text-align:center;
box-shadow:0 12px 30px rgba(0,0,0,0.15);
}

.pay-btn{
background:#2E2E2E;
color:white;
border:none;
padding:12px 28px;
border-radius:25px;
cursor:pointer;
}

.pay-btn:hover{
background:black;
}

</style>

</head>

<body>

<?php include "navbar.php"; ?>

<div class="payment-box">

<h2>Payment</h2>

<p>Total Amount : ₹<?php echo $total; ?></p>

<form action="process_payment.php" method="POST">

<input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
<input type="hidden" name="amount" value="<?php echo $total; ?>">
<input type="hidden" name="quantity" value="<?php echo $quantity; ?>">

<button class="pay-btn">Pay Now</button>

</form>

</div>

</body>
</html>
