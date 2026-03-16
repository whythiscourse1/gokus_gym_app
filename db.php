<?php
// Database Configuration
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "gokus_gym";

// 1. Create connection
$conn = mysqli_connect($host, $user, $pass, $dbname);

// 2. Check if connection works
if (!$conn) {
    die("❌ Database Connection Error: " . mysqli_connect_error());
}

// 3. Set Charset to UTF-8 (Crucial for ₱ symbols and Flutter Integration)
mysqli_set_charset($conn, "utf8mb4");

// 4. Set Timezone to Manila/Philippines
// This ensures your Sales Reports show the correct local time
date_default_timezone_set('Asia/Manila');

// 5. Global helper to prevent SQL Injection
// This is to avoid the "real_escape_index" error you had earlier!
function escape($data) {
    global $conn;
    return mysqli_real_escape_string($conn, $data);
}
?>