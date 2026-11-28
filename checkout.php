<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// --- STEP 1: Handle Details Submission (Proceed to Payment) ---
if(isset($_POST['proceed_to_payment'])){
    $_SESSION['checkout_temp'] = $_POST;
    $phone = trim($_POST['country_code']) . ' ' . trim($_POST['phone_number']);
    $_SESSION['checkout_temp']['combined_phone'] = $phone;
    header("Location: checkout.php?step=payment");
    exit();
}

// --- STEP 2: Handle Final Order Submission (Confirm & Pay) ---
if(isset($_POST['place_order']) && isset($_SESSION['checkout_temp'])){
    $data = $_SESSION['checkout_temp'];
    $stmt3 = $conn->prepare("INSERT INTO orders 
    (user_id, product_id, quantity, price, order_date, recipient_name, phone, house_no, street_name, locality, landmark, city, state, pincode, order_status)
    VALUES (?, ?, ?, ?, NOW(), ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Placed')");
    $stmt_stock = $conn->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ?");
    $all_success = true;
    $is_cart_submit = ($data['from_cart'] == '1');
    $locality_val = $data['locality'] ?? '';
    $landmark_val = $data['landmark'] ?? '';

    if($is_cart_submit) {
        $stmt_cart = $conn->prepare("SELECT carts.product_id, carts.quantity, products.price FROM carts JOIN products ON carts.product_id = products.id WHERE carts.user_id = ?");
        $stmt_cart->bind_param("i", $user_id);
        $stmt_cart->execute();
        $res_cart = $stmt_cart->get_result();
        while($row = $res_cart->fetch_assoc()){
            $stmt3->bind_param("iiidsssssssss", $user_id, $row['product_id'], $row['quantity'], $row['price'], $data['recipient_name'], $data['combined_phone'], $data['house_no'], $data['street_name'], $locality_val, $landmark_val, $data['city'], $data['state'], $data['pincode']);
            if($stmt3->execute()) {
                $stmt_stock->bind_param("ii", $row['quantity'], $row['product_id']);
                $stmt_stock->execute();
            } else { $all_success = false; }
        }
        $clear_cart = $conn->prepare("DELETE FROM carts WHERE user_id=?");
        $clear_cart->bind_param("i", $user_id);
        $clear_cart->execute();
    } else {
        $stmt3->bind_param("iiidsssssssss", $user_id, $data['product_id'], $data['quantity'], $data['single_price'], $data['recipient_name'], $data['combined_phone'], $data['house_no'], $data['street_name'], $locality_val, $landmark_val, $data['city'], $data['state'], $data['pincode']);
        if($stmt3->execute()) {
            $stmt_stock->bind_param("ii", $data['quantity'], $data['product_id']);
            $stmt_stock->execute();
        } else { $all_success = false; }
    }

    if($all_success){
        unset($_SESSION['checkout_temp']);
        header("Location: checkout.php?step=success");
        exit();
    }
}

$current_step = $_GET['step'] ?? 'details';
if($current_step == 'details'){
    $is_cart = (isset($_POST['from_cart']) && $_POST['from_cart'] == '1') || (isset($_GET['from_cart']) && $_GET['from_cart'] == '1');
    $product_id = intval($_GET['product_id'] ?? 0);
    $quantity = intval($_GET['quantity'] ?? 1);
    if($is_cart){
        $stmt = $conn->prepare("SELECT SUM(products.price * carts.quantity) as total FROM carts JOIN products ON carts.product_id = products.id WHERE carts.user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $total = $stmt->get_result()->fetch_assoc()['total'];
        $single_price = 0;
    } else {
        $stmt = $conn->prepare("SELECT price FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $single_price = $stmt->get_result()->fetch_assoc()['price'] ?? 0;
        $total = $single_price * $quantity;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { margin:0; font-family: 'Poppins', sans-serif; background-image:url('login-bg.jpg'); background-size:cover; background-position:center; background-attachment: fixed; }
        
        /* WIDER CONTAINER AND SPACE FOR BACK BUTTON */
        .checkout-container { width:600px; margin: 120px auto 50px auto; background:rgba(255,255,255,0.95); padding:70px 40px 40px 40px; border-radius:20px; box-shadow:0 12px 30px rgba(0,0,0,0.15); animation: scaleIn 0.4s ease forwards; position: relative; }
        
        @keyframes scaleIn { from { opacity:0; transform: scale(0.9); } to { opacity:1; transform: scale(1); } }
        .progress-bar { display: flex; justify-content: space-between; margin-bottom: 30px; position: relative; }
        .step { font-size: 14px; color: #bbb; position: relative; text-align: center; flex: 1; }
        .step::after { content: ''; position: absolute; bottom: -10px; left: 50%; transform: translateX(-50%); width: 80%; height: 3px; background: #eee; border-radius: 2px; }
        .step.active { color: #2E2E2E; font-weight: 600; }
        .step.active::after { background: #2E2E2E; }
        
        input, select { width:100%; padding:12px; margin:8px 0; border-radius:8px; border:1px solid #ccc; font-family: 'Poppins', sans-serif; box-sizing: border-box; font-size: 14px; }
        .phone-group { display: flex; gap: 10px; }
        .country-code { flex: 0.35; }
        .phone-num { flex: 0.65; }
        button { width:100%; padding:14px; background:#C9A45C; color: white; border:none; border-radius:25px; font-weight:600; font-size: 16px; cursor:pointer; margin-top: 20px; transition: 0.3s; box-shadow: 0 5px 15px rgba(201,164,92,0.3); }
        button:hover { background:#B71C1C; transform: translateY(-2px); }
        .order-summary { background: #f9f9f9; padding: 20px; border-radius: 12px; margin-bottom: 25px; border: 1px solid #eee; }
        
        .back-btn { background: #333; color: white; padding: 6px 16px; border-radius: 5px; text-decoration: none; font-size: 13px; position: absolute; top: 20px; left: 20px; }

        /* PROFILE ICON ALIGNMENT FIX */
        .nav-right { align-items: flex-end !important; }
        .nav-icon-link { margin-bottom: 0 !important; }
    </style>
</head>
<body>

<?php include "navbar.php"; ?>

<div class="checkout-container">
    <a href="cart.php" class="back-btn">← Back</a>

    <div class="progress-bar">
        <div class="step <?php echo ($current_step == 'details') ? 'active' : ''; ?>">1. Checkout</div>
        <div class="step <?php echo ($current_step == 'payment') ? 'active' : ''; ?>">2. Payment</div>
        <div class="step <?php echo ($current_step == 'success') ? 'active' : ''; ?>">3. Placed</div>
    </div>

    <?php if($current_step == 'details'): ?>
        <h2 style="font-family:'Cormorant Garamond'; text-align:center; font-size:32px; margin-top:0;">Shipping Details</h2>
        <form method="POST">
            <input type="text" name="recipient_name" placeholder="Full Name" required>
            <div class="phone-group">
                <input type="text" name="country_code" class="country-code" list="country-code-suggestions" placeholder="+" pattern="^\+[0-9]{1,4}$" required>
                <datalist id="country-code-suggestions">
                    <option value="+91">India</option>
                    <option value="+1">USA / Canada</option>
                    <option value="+44">UK</option>
                    <option value="+61">Australia</option>
                    <option value="+81">Japan</option>
                </datalist>
                <input type="tel" name="phone_number" class="phone-num" placeholder="10-digit mobile number" pattern="^[0-9]{10}$" required>
            </div>
            <input type="text" name="house_no" placeholder="House No. / Flat No. (max 5)" maxlength="5" pattern="^[A-Z0-9#]{1,5}$" required>
            <input type="text" name="street_name" placeholder="Street Name / Area" required>
            <input type="text" name="locality" placeholder="Locality (Optional)">
            <input type="text" name="landmark" placeholder="Landmark (Optional)">
            <input type="text" id="pincode-input" name="pincode" placeholder="6-digit Pincode" maxlength="6" pattern="^[0-9]{6}$" required>
            <input type="text" id="city-input" name="city" placeholder="City" required>
            <input type="text" id="state-input" name="state" list="state-suggestions" placeholder="State" required>
            <datalist id="state-suggestions">
                <option value="Kerala"><option value="Karnataka"><option value="Tamil Nadu"><option value="Andhra Pradesh">
            </datalist>

            <input type="hidden" name="from_cart" value="<?php echo $is_cart ? '1' : '0'; ?>">
            <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
            <input type="hidden" name="quantity" value="<?php echo $quantity; ?>">
            <input type="hidden" name="single_price" value="<?php echo $single_price; ?>">
            <input type="hidden" name="total_amount" value="<?php echo $total; ?>">
            <button type="submit" name="proceed_to_payment">Proceed to Payment</button>
        </form>

    <?php elseif($current_step == 'payment'): 
        $d = $_SESSION['checkout_temp']; ?>
        <h2 style="font-family:'Cormorant Garamond'; text-align:center; font-size:32px; margin-top:0;">Payment</h2>
        <div class="order-summary">
            <h4 style="margin-top:0; font-family:'Cormorant Garamond'; font-size:20px;">Order Summary</h4>
            <p><strong>Recipient:</strong> <?php echo htmlspecialchars($d['recipient_name']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($d['combined_phone']); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($d['house_no'].", ".$d['street_name'].", ".($d['locality'] ? $d['locality'].", " : "").$d['city']." - ".$d['pincode']); ?></p>
            <p style="font-size: 18px; margin-bottom: 0;"><strong>Total Amount:</strong> ₹<?php echo htmlspecialchars($d['total_amount']); ?></p>
        </div>
        <form method="POST">
            <h4 style="font-family:'Cormorant Garamond'; font-size:20px;">Payment Mode</h4>
            <div style="padding: 10px; background: #f9f9f9; border-radius: 8px; border: 1px solid #eee;">
                <label style="display: flex; align-items: center; cursor: pointer;">
                    <input type="radio" name="payment_mode" value="cod" checked style="width:auto; margin:0 10px 0 0;">
                    <span>Cash on Delivery</span>
                </label>
            </div>
            <button type="submit" name="place_order">Place Order</button>
        </form>

    <?php elseif($current_step == 'success'): ?>
        <div style="text-align:center;">
            <div style="font-size: 60px; color: #2e7d32; margin-bottom: 20px;">🎉</div>
            <h2 style="font-family:'Cormorant Garamond'; font-size:36px; margin-top:0;">Order Placed!</h2>
            <p style="font-size: 16px; color: #555;">Thank you for your purchase.</p>
            <a href="home.php"><button style="margin-top: 30px;">Continue Shopping</button></a>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // --- MASKED INPUT VALIDATION START ---
    const phoneInput = document.querySelector('input[name="phone_number"]');
    const pincodeInput = document.getElementById('pincode-input');

    // This function strips out any character that is not a digit (0-9)
    function enforceNumericMask(e) {
        e.target.value = e.target.value.replace(/\D/g, '');
    }

    // Apply the mask as the user types
    if(phoneInput) {
        phoneInput.addEventListener('input', enforceNumericMask);
    }
    if(pincodeInput) {
        pincodeInput.addEventListener('input', enforceNumericMask);
    }
    // --- MASKED INPUT VALIDATION END ---


    // Your existing pincode location fetcher
    const cityInput = document.getElementById('city-input');
    const stateInput = document.getElementById('state-input');
    
    if(pincodeInput) {
        pincodeInput.addEventListener('input', function(e) {
            let pincode = e.target.value.trim();
            if (pincode.length === 6) {
                fetch('get_location.php?pincode=' + pincode)
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            cityInput.value = data.city;
                            stateInput.value = data.state;
                        }
                    });
            }
        });
    }
});
</script>
</body>
</html>