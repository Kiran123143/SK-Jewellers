<?php
session_start();
include 'db.php';

// 1. Check Login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. Fetch Data
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// 3. LOCK IN THE VARIABLES
$db_name   = $user['name'] ?? '';
$db_email  = $user['email'] ?? '';
$db_gender = $user['gender'] ?? '';
$db_phone  = $user['phone'] ?? '+91 ';

// Split phone for your update logic
$phone_parts = explode(' ', $db_phone, 2);
$db_ccode = $phone_parts[0] ?? '+91';
$db_pnum  = $phone_parts[1] ?? '';

// Create the visual format for the input box (e.g., "+91 9876543210")
$display_phone = !empty($db_pnum) ? "+91 " . $db_pnum : "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | SK Jewellers</title>
    
    <style>
        body {
            background-image: url('login-bg.jpg'); /* Replace this with the image link from your home.php */
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            margin: 0;
            padding: 0;
        }

        .sk-prof-container { max-width: 850px; margin: 50px auto; padding: 0 20px; font-family: inherit; }
        
        .sk-prof-card { 
            background: #fff; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.05); 
            padding: 40px; 
            border-radius: 4px; 
            border-top: 4px solid #d4af37; 
        }
        
        .sk-prof-section { margin-bottom: 35px; padding-bottom: 25px; border-bottom: 1px solid #eee; }
        .sk-prof-section:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
        
        .sk-prof-header { display: flex; align-items: center; margin-bottom: 20px; }
        .sk-prof-title { font-size: 16px; font-weight: 700; padding-right: 20px; color: #000; text-transform: uppercase; letter-spacing: 1px; }
        
        .sk-edit-btn { color: #d4af37; font-weight: 600; cursor: pointer; font-size: 14px; user-select: none; transition: 0.2s; }
        .sk-edit-btn:hover { color: #000; }
        
        .sk-prof-input { 
            width: 280px; height: 45px; padding: 10px 15px; 
            border: 1px solid #e0e0e0; border-radius: 4px; 
            font-size: 15px; color: #000; 
            background-color: #f9f9f9; 
            cursor: not-allowed; 
            font-family: inherit; 
            transition: all 0.3s ease; outline: none; margin-bottom: 15px; display: block;
        }
        
        .sk-prof-input.editing { background-color: #fff; border-color: #d4af37; cursor: text; box-shadow: 0 0 5px rgba(212, 175, 55, 0.2); }
        
        /* Error styles */
        .sk-prof-input.input-error { border-color: #ff4d4f !important; box-shadow: 0 0 5px rgba(255, 77, 79, 0.2) !important; }
        .inline-error { color: #ff4d4f; font-size: 13px; margin-top: -10px; margin-bottom: 15px; display: none; }
        
        .sk-prof-label { font-size: 13px; font-weight: 600; color: #666; margin-bottom: 8px; display: block; }
        
        .sk-radio-group { display: flex; gap: 30px; margin-bottom: 20px; margin-top: 10px; }
        .sk-radio-label { font-size: 15px; color: #666; display: flex; align-items: center; gap: 8px; cursor: not-allowed; }
        .sk-radio-label:has(input:enabled) { cursor: pointer; color: #000; }
        
        .sk-save-btn { 
            background: #000; color: #d4af37; 
            border: 2px solid #d4af37; 
            padding: 10px 35px; font-size: 14px; font-weight: 700; text-transform: uppercase;
            border-radius: 4px; cursor: pointer; display: none; margin-top: 10px; transition: 0.3s;
            font-family: inherit; 
        }
        .sk-save-btn:hover { background: #d4af37; color: #000; }
        
        .sk-faq-title { font-size: 16px; font-weight: 700; margin-bottom: 20px; color: #000; text-transform: uppercase; }
        .sk-faq-item { margin-bottom: 20px; }
        .sk-faq-q { font-weight: 600; font-size: 14px; margin-bottom: 6px; display: block; color: #333; }
        .sk-faq-a { font-size: 13.5px; color: #666; line-height: 1.6; margin: 0; }
        
        .sk-danger { margin-top: 30px; display: flex; gap: 20px; }
        .sk-danger a { color: #e74c3c; font-size: 14px; text-decoration: none; font-weight: 600; }
        .sk-danger a:hover { text-decoration: underline; }
        
        .alert-success { background: #d4edda; color: #155724; padding: 12px; margin-bottom: 25px; border-radius: 4px; border: 1px solid #c3e6cb; font-size: 14px; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 12px; margin-bottom: 25px; border-radius: 4px; border: 1px solid #f5c6cb; font-size: 14px; }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <form action="update_profile.php" method="POST" class="sk-prof-container" onsubmit="prepareSubmit()">
        
        <input type="hidden" name="username" value="<?php echo htmlspecialchars($user['username'] ?? ''); ?>">
        <input type="hidden" name="country_code" value="+91">
        <input type="hidden" name="house_no" value="<?php echo htmlspecialchars($user['house_no'] ?? ''); ?>">
        <input type="hidden" name="street_name" value="<?php echo htmlspecialchars($user['street_name'] ?? ''); ?>">
        <input type="hidden" name="locality" value="<?php echo htmlspecialchars($user['locality'] ?? ''); ?>">
        <input type="hidden" name="landmark" value="<?php echo htmlspecialchars($user['landmark'] ?? ''); ?>">
        <input type="hidden" name="city" value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>">
        <input type="hidden" name="state" value="<?php echo htmlspecialchars($user['state'] ?? ''); ?>">
        <input type="hidden" name="pincode" value="<?php echo htmlspecialchars($user['pincode'] ?? ''); ?>">
        <input type="hidden" name="password" value="">

        <div class="sk-prof-card">
            
            <?php if(isset($_GET['success'])): ?>
                <div class="alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
            <?php endif; ?>
            <?php if(isset($_GET['error'])): ?>
                <div class="alert-error"><?php echo htmlspecialchars($_GET['error']); ?></div>
            <?php endif; ?>

            <div class="sk-prof-section" id="sec-personal">
                <div class="sk-prof-header">
                    <span class="sk-prof-title">Personal Information</span>
                    <span class="sk-edit-btn" onclick="toggleEdit('sec-personal')">Edit</span>
                </div>
                
                <input type="hidden" id="hidden_gender" value="<?php echo htmlspecialchars($db_gender); ?>">

                <span class="sk-prof-label">Full Name</span>
                <input type="text" name="name" id="display_name" class="sk-prof-input" value="<?php echo htmlspecialchars($db_name); ?>" data-original="<?php echo htmlspecialchars($db_name); ?>" oninput="clearError('display_name', 'personal_error')" readonly>
                
                <div class="sk-radio-group">
                    <label class="sk-radio-label">
                        <input type="radio" name="gender" value="Male" <?php if($db_gender == 'Male') echo 'checked'; ?> onchange="clearError('display_name', 'personal_error')" disabled>
                        <span>Male</span>
                    </label>
                    <label class="sk-radio-label">
                        <input type="radio" name="gender" value="Female" <?php if($db_gender == 'Female') echo 'checked'; ?> onchange="clearError('display_name', 'personal_error')" disabled>
                        <span>Female</span>
                    </label>
                </div>

                <div id="personal_error" class="inline-error">Personal Information is same as existing Information</div>
                <button type="submit" class="sk-save-btn" onclick="return validatePersonalOnSave(event)">SAVE</button>
            </div>

            <div class="sk-prof-section" id="sec-email">
                <div class="sk-prof-header">
                    <span class="sk-prof-title">Email Address</span>
                    <span class="sk-edit-btn" onclick="toggleEdit('sec-email')">Edit</span>
                </div>
                
                <input type="email" name="email" id="display_email" class="sk-prof-input" value="<?php echo htmlspecialchars($db_email); ?>" data-original="<?php echo htmlspecialchars($db_email); ?>" oninput="clearError('display_email', 'email_error')" readonly>
                
                <div id="email_error" class="inline-error">Email Address is same as existing Email Address</div>
                <button type="submit" class="sk-save-btn" onclick="return validateEmailOnSave(event)">SAVE</button>
            </div>

            <div class="sk-prof-section" id="sec-mobile">
                <div class="sk-prof-header">
                    <span class="sk-prof-title">Mobile Number</span>
                    <span class="sk-edit-btn" onclick="toggleEdit('sec-mobile')">Edit</span>
                </div>
                
                <input type="hidden" name="phone_number" id="hidden_phone" value="<?php echo htmlspecialchars($db_pnum); ?>">

                <input type="text" id="display_phone" class="sk-prof-input" value="<?php echo htmlspecialchars($display_phone); ?>" data-original="<?php echo htmlspecialchars($db_pnum); ?>" oninput="formatPhone(this)" placeholder="e.g. 9876543210" readonly>
                
                <div id="phone_error" class="inline-error">Mobile Number is same as existing Mobile Number</div>
                <button type="submit" class="sk-save-btn" onclick="return validateMobileOnSave(event)">SAVE</button>
            </div>

            <div class="sk-prof-section">
                <h3 class="sk-faq-title">FAQ's</h3>
                <div class="sk-faq-item">
                    <span class="sk-faq-q">What happens when I update my contact details?</span>
                    <p class="sk-faq-a">Your account login details will update immediately. All future order confirmations, jewelry dispatch tracking, and digital invoices will be sent to your new email or mobile number.</p>
                </div>
                <div class="sk-faq-item">
                    <span class="sk-faq-q">Will changing my details affect my past jewelry orders?</span>
                    <p class="sk-faq-a">Not at all. Your previous order history, saved delivery addresses, and wishlist items remain completely secure and linked to your SK Jewellers account.</p>
                </div>
                <div class="sk-faq-item">
                    <span class="sk-faq-q">Are my details secure?</span>
                    <p class="sk-faq-a">Yes. SK Jewellers uses encrypted protocols to ensure your personal information and contact details are kept strictly confidential.</p>
                </div>
            </div>

            <div class="sk-danger">
                <a href="deactivate.php">Deactivate Account</a>
                <a href="delete_account.php">Delete Account</a>
            </div>

        </div>
    </form>

    <script>
        function toggleEdit(sectionId) {
            const section = document.getElementById(sectionId);
            const textInputs = section.querySelectorAll('input[type="text"], input[type="email"]');
            const radioInputs = section.querySelectorAll('input[type="radio"]');
            const saveBtn = section.querySelector('.sk-save-btn');
            const editBtn = section.querySelector('.sk-edit-btn');

            if (editBtn.innerText === 'Edit') {
                textInputs.forEach(input => {
                    input.readOnly = false;
                    input.classList.add('editing');
                });
                radioInputs.forEach(radio => radio.disabled = false);
                saveBtn.style.display = 'block';
                editBtn.innerText = 'Cancel';
            } else {
                textInputs.forEach(input => {
                    input.readOnly = true;
                    input.classList.remove('editing');
                });
                radioInputs.forEach(radio => radio.disabled = true);
                saveBtn.style.display = 'none';
                editBtn.innerText = 'Edit';

                // Revert fields and hide errors on Cancel
                if (sectionId === 'sec-personal') {
                    const nameInput = document.getElementById('display_name');
                    nameInput.value = nameInput.getAttribute('data-original');
                    clearError('display_name', 'personal_error');

                    const originalGender = document.getElementById('hidden_gender').value;
                    radioInputs.forEach(r => {
                        r.checked = (r.value === originalGender);
                    });
                }
                if (sectionId === 'sec-email') {
                    const emailInput = document.getElementById('display_email');
                    emailInput.value = emailInput.getAttribute('data-original');
                    clearError('display_email', 'email_error');
                }
                if (sectionId === 'sec-mobile') {
                    const displayInput = document.getElementById('display_phone');
                    const hiddenInput = document.getElementById('hidden_phone');
                    const originalPhone = displayInput.getAttribute('data-original');
                    
                    hiddenInput.value = originalPhone;
                    displayInput.value = originalPhone ? '+91 ' + originalPhone : '';
                    clearError('display_phone', 'phone_error');
                }
            }
        }

        function clearError(inputId, errorId) {
            document.getElementById(inputId).classList.remove('input-error');
            document.getElementById(errorId).style.display = 'none';
        }

        // --- VALIDATION FUNCTIONS ---
        function validatePersonalOnSave(e) {
            const nameInput = document.getElementById('display_name');
            const originalName = nameInput.getAttribute('data-original');
            const currentName = nameInput.value.trim();

            const originalGender = document.getElementById('hidden_gender').value;
            const checkedGenderObj = document.querySelector('#sec-personal input[name="gender"]:checked');
            const currentGender = checkedGenderObj ? checkedGenderObj.value : '';

            const errorSpan = document.getElementById('personal_error');

            if (currentName === originalName && currentGender === originalGender) {
                e.preventDefault(); 
                nameInput.classList.add('input-error');
                errorSpan.style.display = 'block';
                return false;
            }
            return true;
        }

        function validateEmailOnSave(e) {
            const emailInput = document.getElementById('display_email');
            const originalEmail = emailInput.getAttribute('data-original');
            const currentEmail = emailInput.value.trim();
            const errorSpan = document.getElementById('email_error');

            if (currentEmail === originalEmail) {
                e.preventDefault(); 
                emailInput.classList.add('input-error');
                errorSpan.style.display = 'block';
                return false;
            }
            return true;
        }

        function validateMobileOnSave(e) {
            const displayInput = document.getElementById('display_phone');
            const originalPhone = displayInput.getAttribute('data-original');
            const currentPhone = document.getElementById('hidden_phone').value;
            const errorSpan = document.getElementById('phone_error');

            if (currentPhone === originalPhone) {
                e.preventDefault(); 
                displayInput.classList.add('input-error');
                errorSpan.style.display = 'block';
                return false;
            }
            return true;
        }

        // --- PHONE FORMATTING LOGIC ---
        function formatPhone(inputElement) {
            if (inputElement.readOnly) return;
            
            clearError('display_phone', 'phone_error');

            let currentVal = inputElement.value;

            if (currentVal.startsWith('+91 ')) {
                currentVal = currentVal.substring(4);
            } else if (currentVal.startsWith('+91')) {
                currentVal = currentVal.substring(3);
            }

            let rawNumbers = currentVal.replace(/\D/g, '');
            rawNumbers = rawNumbers.substring(0, 10);

            if (rawNumbers.length > 0) {
                inputElement.value = '+91 ' + rawNumbers;
                document.getElementById('hidden_phone').value = rawNumbers;
            } else {
                inputElement.value = ''; 
                document.getElementById('hidden_phone').value = '';
            }
        }

        function prepareSubmit() {
            document.querySelectorAll('input').forEach(input => {
                input.readOnly = false;
                input.disabled = false;
            });
        }
    </script>
</body>
</html>