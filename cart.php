<?php include "navbar.php"; ?>
<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "
SELECT carts.id as cart_id, products.name, products.description, products.price, products.image, carts.quantity, products.quantity AS available_stock, products.id AS product_id,
       (SELECT IFNULL(AVG(rating), 0) FROM reviews WHERE product_id = products.id) AS avg_rating,
       (SELECT COUNT(id) FROM reviews WHERE product_id = products.id) AS review_count
FROM carts
JOIN products ON carts.product_id = products.id
WHERE carts.user_id = ?
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i",$user_id);
$stmt->execute();
$result = $stmt->get_result();

$total = 0;
$can_checkout = true;
?>

<!DOCTYPE html>
<html>
<head>
<title>Cart</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body{ margin:0; font-family:'Poppins',sans-serif; background-image:url('login-bg.jpg'); background-size:cover; background-position:center; }
.page-title{ text-align:center; margin-top:100px; font-family:'Cormorant Garamond',serif; font-size:64px; letter-spacing:6px; }
.cart-wrapper{ width: calc(100vw - 150px); margin: 60px auto; display: grid; grid-template-columns: repeat(4, 1fr); gap: 40px; justify-items: center; }
.cart-item{ width: 320px; display:flex; flex-direction:column; align-items:center; background:white; border-radius:30px; padding:25px; box-shadow:0 12px 30px rgba(0,0,0,0.15); transition: transform .3s ease; box-sizing: border-box; }
.cart-item:hover{ transform:translateY(-10px) scale(1.02); }
.product-image{ width:280px; height:280px; object-fit:cover; border-radius:20px; border:2px solid #3a3a3a; }
.stats-badge { position: absolute; bottom: 12px; left: 12px; background: rgba(255, 255, 255, 0.95); padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; color: #222; display: flex; align-items: center; gap: 6px; box-shadow: 0 4px 10px rgba(0,0,0,0.15); pointer-events: none; }
.product-name{ font-family:'Cormorant Garamond',serif; font-size:24px; letter-spacing:2px; margin:15px 0 10px 0; text-align: center; }

.description-box { text-align: center; max-width: 270px; margin-bottom: 15px; }
.description { font-size: 13px; color: #666; line-height: 1.5; transition: 0.3s; margin: 0; }
.short { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.more-btn { display: none; background: none; border: none; color: #B71C1C; cursor: pointer; font-size: 12px; font-weight: 600; margin-top: 5px; }

/* NEW PRICING CSS FOR CARDS */
.card-pricing-container { text-align: center; margin-bottom: 15px; width: 100%; }
.card-mrp-row { font-size: 13px; color: #888; margin-bottom: 2px; }
.card-price { font-size: 22px; color: #222; font-weight: 700; }
.card-savings { color: #388e3c; font-size: 12px; font-weight: 600; }

.quantity{ display:flex; align-items:center; gap:15px; margin-bottom: 15px; }
.quantity button{ background:#2E2E2E; color:white; border:none; width:32px; height:32px; border-radius:50%; cursor:pointer; font-weight: bold; }

.remove-btn{ background:#2E2E2E; color:white; border:none; padding:12px 30px; border-radius:25px; cursor:pointer; margin-top: 10px; font-size: 14px; transition: 0.3s; }
.remove-btn:hover{ background:black; }

.total-box{ text-align:center; margin-bottom:60px; font-size:24px; font-weight:500; }
.buy-now-btn{ margin-top:20px; background:#C9A45C; color:white; border:none; padding:16px 50px; font-size:18px; border-radius:30px; cursor:pointer; transition:0.3s; box-shadow: 0 5px 15px rgba(201,164,92,0.3); }
.buy-now-btn:hover{ background:#B71C1C; transform: translateY(-2px); }
</style>
</head>

<body>

<h1 class="page-title">Your Cart</h1>

<div class="cart-wrapper">
<?php if($result->num_rows == 0){ ?>
    <div style=\"font-size:22px;text-align:center;width:100%; grid-column: 1/-1;\">Your cart is empty</div>
<?php } ?> 

<?php
 while($row=$result->fetch_assoc()){ 
    $item_total = $row['price'] * $row['quantity'];
    $total += $item_total;

    // MATH FOR PRICING
    $discount_pct = 15 + ($row['product_id'] % 25); 
    $selling_price = $row['price'];
    $mrp = round($selling_price / (1 - ($discount_pct / 100)));
    $savings = $mrp - $selling_price;
?>
<div class="cart-item" <?php if($row['available_stock'] <= 0) echo 'style="opacity: 0.6;"'; ?>>
    
    <a href="product_details.php?id=<?php echo $row['product_id']; ?>" style="text-decoration: none; color: inherit; display: flex; flex-direction: column; align-items: center; width: 100%;">
        <div style="position: relative;">
            <img class="product-image" src="PICS/<?php echo htmlspecialchars($row['image']); ?>">
            
            <div class="stats-badge">
                <?php echo $row['avg_rating'] > 0 ? number_format($row['avg_rating'], 1) : 'New'; ?> 
                <i class="fa-solid fa-star" style="color: #FFD700; font-size: 10px;"></i> 
                <span style="color: #ccc;">|</span> 
                <?php echo $row['review_count']; ?>
            </div>
        </div>

        <h3 class="product-name"><?php echo htmlspecialchars($row['name']); ?></h3>
    </a>

    <div class="description-box">
        <p class="description short desc-text" id="desc<?php echo $row['cart_id']; ?>">
            <?php echo htmlspecialchars($row['description']); ?>
        </p>
        <button class="more-btn" id="btn<?php echo $row['cart_id']; ?>" onclick="toggleDesc(<?php echo $row['cart_id']; ?>)">More...</button>
    </div>

    <div class="card-pricing-container">
        <div class="card-mrp-row">
            <del>₹<?php echo number_format($mrp, 2); ?></del> 
            <span style="color: #388e3c; font-weight: 700; margin-left: 5px;"><?php echo $discount_pct; ?>% off</span>
        </div>
        <div class="card-price">₹<?php echo number_format($selling_price, 2); ?></div>
        <div class="card-savings">Save ₹<?php echo number_format($savings, 2); ?>!</div>
    </div>

    <?php if($row['available_stock'] > 0): ?>
        <form action="update_cart.php" method="POST" class="quantity">
            <input type="hidden" name="cart_id" value="<?php echo $row['cart_id']; ?>">
            
            <button type="submit" name="quantity" value="<?php echo $row['quantity']-1; ?>">-</button>
            
            <span style="font-weight:600; <?php if($row['quantity'] > $row['available_stock']) echo 'color: red;'; ?>">
                <?php echo $row['quantity']; ?>
            </span>
            
            <button type="submit" name="quantity" value="<?php echo $row['quantity']+1; ?>" 
                    <?php if($row['quantity'] >= $row['available_stock']) echo 'disabled style="background: #999; cursor: not-allowed;"'; ?>>
                +
            </button>
        </form>
        
        <?php if($row['quantity'] > $row['available_stock']): ?>
            <div style="color: #B71C1C; font-size: 12px; margin-bottom: 10px; font-weight: 600; text-align: center;">
                Only <?php echo $row['available_stock']; ?> left in stock! Please reduce quantity.
            </div>
            <?php $can_checkout = false; ?>
        <?php else: ?>
            <div style="font-size: 15px; color: #888; margin-bottom: 5px;">Item Total: ₹<?php echo $item_total; ?></div>
        <?php endif; ?>

    <?php else: ?>
        <div style="color: #B71C1C; font-size: 16px; font-weight: bold; margin-bottom: 15px;">
            Out of Stock
        </div>
        <?php $can_checkout = false; ?>
    <?php endif; ?>

    <form action="remove_from_cart.php" method="POST">
        <input type="hidden" name="cart_id" value="<?php echo $row['cart_id']; ?>">
        <button class="remove-btn">Remove</button>
    </form>
</div>
<?php } ?>
</div>

<div class="total-box">
    <div style="font-family:'Cormorant Garamond'; font-size: 32px; font-weight: 700;">Grand Total : ₹<?php echo $total; ?></div>
    
    <?php if($total > 0 && $can_checkout): ?>
        <form action="checkout.php" method="POST">
            <input type="hidden" name="from_cart" value="1"> 
            <button class="buy-now-btn">Proceed to Checkout</button>
        </form>
    <?php elseif($total > 0 && !$can_checkout): ?>
        <div style="color: #B71C1C; font-size: 18px; margin-top: 20px; font-weight: 600;">
            Please resolve inventory issues before checking out.
        </div>
    <?php endif; ?>
</div>

<script>
function toggleDesc(id){
    let desc = document.getElementById("desc" + id);
    let btn = document.getElementById("btn" + id);
    if(desc.classList.contains("short")){ 
        desc.classList.remove("short"); 
        btn.innerText = "Less...";
    } else { 
        desc.classList.add("short"); 
        btn.innerText = "More...";
    }
}

document.addEventListener("DOMContentLoaded", function() {
    let descriptions = document.querySelectorAll('.desc-text');
    descriptions.forEach(function(desc) {
        let id = desc.id.replace('desc', '');
        let btn = document.getElementById('btn' + id);
        if (desc.scrollHeight > desc.clientHeight) {
            btn.style.display = "inline-block";
        }
    });
});
</script>

</body>
</html>