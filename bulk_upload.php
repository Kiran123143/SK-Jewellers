<?php
// ==========================================
// CSV BULK UPLOAD PROCESSOR (SMART AUTO-MAPPING)
// ==========================================
session_start();
include "db.php";

// 1. Get the Admin ID from the session to satisfy the foreign key constraint
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}
$current_admin_id = $_SESSION['admin_id'];

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['csv_file'])){
    
    $file = $_FILES['csv_file']['tmp_name'];
    
    if($_FILES['csv_file']['size'] > 0){
        $handle = fopen($file, "r");
        
        // 1. READ THE HEADERS AND MAKE THEM LOWERCASE FOR EASY MATCHING
        $headers = fgetcsv($handle);
        if ($headers === false) { die("Empty or invalid CSV file."); }
        $headers = array_map('trim', $headers);
        $headers = array_map('strtolower', $headers);

        // 2. FIND EXACTLY WHICH COLUMN HAS WHICH DATA (Auto-Mapping!)
        $idx_name    = array_search('name', $headers);
        $idx_cat     = array_search('category', $headers);
        $idx_subcat  = array_search('subcategory', $headers); // Will be 'false' if missing
        $idx_price   = array_search('price', $headers);
        $idx_qty     = array_search('quantity', $headers);
        $idx_desc    = array_search('description', $headers);
        $idx_img     = array_search('image', $headers);
        $idx_spec    = array_search('specification', $headers);

        // Prepare the database insert
        $stmt = $conn->prepare("INSERT INTO products (admin_id, name, category, subcategory, price, quantity, description, image, specification) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if (!$stmt) { die("Statement Failed: " . $conn->error); }

        $success_count = 0;
        $error_count = 0;
        $debug_errors = [];

        while(($data = fgetcsv($handle, 10000, ",")) !== FALSE){
            
            // Skip totally empty rows
            if(count($data) < 2) continue; 

            // 3. EXTRACT DATA SAFELY USING THE SMART INDEXES
            $name        = ($idx_name !== false && isset($data[$idx_name])) ? preg_replace('/[\x00-\x1F\x7F]/u', '', trim($data[$idx_name])) : '';
            $category    = ($idx_cat !== false && isset($data[$idx_cat])) ? preg_replace('/[\x00-\x1F\x7F]/u', '', trim($data[$idx_cat])) : '';
            $subcategory = ($idx_subcat !== false && isset($data[$idx_subcat])) ? preg_replace('/[\x00-\x1F\x7F]/u', '', trim($data[$idx_subcat])) : '';
            $price       = ($idx_price !== false && isset($data[$idx_price])) ? trim($data[$idx_price]) : '0';
            $quantity    = ($idx_qty !== false && isset($data[$idx_qty])) ? trim($data[$idx_qty]) : '0';
            $description = ($idx_desc !== false && isset($data[$idx_desc])) ? trim($data[$idx_desc]) : '';
            $image       = ($idx_img !== false && isset($data[$idx_img])) ? preg_replace('/[\x00-\x1F\x7F]/u', '', trim($data[$idx_img])) : 'no-image.png';
            $specification = ($idx_spec !== false && isset($data[$idx_spec])) ? trim($data[$idx_spec]) : '';
            
            // Only save if it has a real name and price
            if(!empty($name) && floatval($price) > 0){
                // Bind all parameters as strings to prevent crashing
                $stmt->bind_param("sssssssss", $current_admin_id, $name, $category, $subcategory, $price, $quantity, $description, $image, $specification);
                
                if($stmt->execute()){
                    $success_count++;
                } else {
                    $error_count++;
                    $debug_errors[] = "Error on '$name': " . $stmt->error;
                }
            }
        }
        fclose($handle);
        
        // Return Success/Fail Screen
        if ($error_count > 0) {
            echo "<div style='font-family:sans-serif; padding:20px; border:2px solid red; background:#fff5f5;'>";
            echo "<h1>Upload Debugger</h1>";
            echo "<p>Success: $success_count | Failed: $error_count</p>";
            echo "<ul>";
            foreach ($debug_errors as $err) { echo "<li>" . htmlspecialchars($err) . "</li>"; }
            echo "</ul><a href='admin_dashboard.php' style='color:blue; font-weight:bold;'>Go Back</a></div>";
        } else {
            echo "<script>alert('Import Complete: $success_count items added perfectly!'); window.location.href='admin_dashboard.php';</script>";
        }
        exit();
    }
}
?>