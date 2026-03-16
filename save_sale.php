<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

if (isset($_GET['amount'])) {
    // Sanitize the inputs
    $clean_amount = floatval($_GET['amount']); 
    
    // Capture the description and item name from the URL
    // We use mysqli_real_escape_string to prevent SQL injection
    $description = isset($_GET['desc']) ? mysqli_real_escape_string($conn, $_GET['desc']) : 'Shop Sale';
    $item_name   = isset($_GET['item_name']) ? mysqli_real_escape_string($conn, $_GET['item_name']) : 'Multiple Items';
    
    // Updated SQL to include description and item_name columns from your table structure
    $sql = "INSERT INTO sales (description, item_name, amount, sale_date, created_at) 
            VALUES ('$description', '$item_name', '$clean_amount', NOW(), NOW())";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: pos.php?sold=success");
        exit();
    } else {
        echo "Error recording sale: " . mysqli_error($conn);
    }
} else {
    header("Location: pos.php");
}
?>