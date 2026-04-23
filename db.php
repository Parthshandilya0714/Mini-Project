<?php
/**
 * AeroMart Platinum | Smart Node Configuration
 * Automatically switches between Localhost and InfinityFree Cloud
 */

// --- 1. Smart Environment Detection ---
$is_local = ($_SERVER['HTTP_HOST'] == 'localhost' || $_SERVER['REMOTE_ADDR'] == '127.0.0.1');

if ($is_local) {
    // LOCALHOST SETTINGS (XAMPP)
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "aeromart_db"; // Make sure this matches your local phpMyAdmin
} else {
    // CLOUD SETTINGS (InfinityFree)
    $host = "sql100.infinityfree.com"; 
    $user = "if0_41729565"; 
    $pass = "YOUR_INFINITYFREE_PASSWORD"; // <--- APNA ACTUAL PASSWORD YAHA DALO
    $db   = "if0_41729565_aeromart_db";
}

// --- 2. Initialize Connection ---
$conn = new mysqli($host, $user, $pass, $db);

// --- 3. Critical Error Handling ---
if ($conn->connect_error) {
    $env = $is_local ? "Local Node" : "Cloud Node";
    die("Critical Error: $env synchronization failed. " . $conn->connect_error);
}

// --- 4. Optimization Nodes ---
$conn->set_charset("utf8mb4"); // For ₹ symbol and metadata
date_default_timezone_set('Asia/Kolkata'); // Standard India Time

/**
 * AeroMart Re-connection Logic
 * Keeps the session alive during heavy marketplace browsing
 */
if (!$conn->ping()) {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset("utf8mb4");
}

// Debugging (Remove // to test connection)
// echo $is_local ? "Running on Localhost" : "Running on Cloud Hub";
?>