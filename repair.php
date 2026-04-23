<?php
include('db.php');

// 1. Password column ki length 255 karna zaroori hai
$sql1 = "ALTER TABLE users MODIFY COLUMN password VARCHAR(255) NOT NULL";

// 2. Ensure karo ki ye columns table mein hain
$sql2 = "ALTER TABLE users ADD COLUMN IF NOT EXISTS erp_id VARCHAR(20), 
                             ADD COLUMN IF NOT EXISTS branch VARCHAR(50), 
                             ADD COLUMN IF NOT EXISTS year VARCHAR(10),
                             ADD COLUMN IF NOT EXISTS wallet_balance DECIMAL(10,2) DEFAULT 500.00";

if ($conn->query($sql1) && $conn->query($sql2)) {
    echo "<h1>Database Repaired!</h1>";
    echo "<p>Ab purane users delete karke naya registration karo, 100% login hoga.</p>";
} else {
    echo "Error: " . $conn->error;
}
?>