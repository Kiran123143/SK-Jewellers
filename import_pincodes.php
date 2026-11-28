<?php
// ==========================================
// OPTIMIZED BATCH CSV IMPORT SCRIPT
// ==========================================
include "db.php";

// Boost server limits for this heavy task
set_time_limit(0); 
ini_set('memory_limit', '512M'); 

// 1. Rename your CSV file to 'pincodes.csv' for safety
$filename = "pincodes.csv"; 

if (($handle = fopen($filename, "r")) !== FALSE) {
    fgetcsv($handle); // Skip header
    
    $conn->query("TRUNCATE TABLE pincodes_master");
    
    $stmt = $conn->prepare("INSERT INTO pincodes_master (pincode, city, state) VALUES (?, ?, ?)");
    
    $count = 0;
    
    // Start a transaction for massive speed boost
    $conn->begin_transaction(); 

    while (($data = fgetcsv($handle, 10000, ",")) !== FALSE) {
        $pincode = trim($data[4] ?? '');
        $city    = trim($data[7] ?? '');
        $state   = trim($data[8] ?? '');

        if (!empty($pincode) && !empty($city) && strtolower($city) !== 'na') {
            $stmt->bind_param("sss", $pincode, $city, $state);
            $stmt->execute();
            $count++;
            
            // Commit to database every 5,000 rows to save memory
            if ($count % 5000 == 0) {
                $conn->commit();
                $conn->begin_transaction();
            }
        }
    }
    
    $conn->commit(); // Commit any remaining rows
    fclose($handle);
    
    echo "<h1>Success!</h1>";
    echo "Imported <strong>$count</strong> pincodes perfectly!<br>";
    echo "You can now safely delete the CSV file and this import script.";
} else {
    echo "<h1>Error</h1>";
    echo "Could not find <b>pincodes.csv</b>. Make sure you renamed the file and put it in the same folder as this script.";
}
?>