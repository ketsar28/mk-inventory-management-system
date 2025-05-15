<?php
// Database validation script for inventory system
session_start();
include 'includes/config.php';

echo "<h2>Inventory System Validation</h2>";
echo "<p>Checking database structure...</p>";

$sql = "SHOW TABLES LIKE 'tb_inventory'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "<p style='color:red'>Error: Main inventory table not found. Please run init_db.php first.</p>";
    exit();
}

echo "<p style='color:green'>Database structure validated successfully!</p>";
echo "<p><a href='index.php'>Return to Inventory Dashboard</a></p>";

header("refresh:2;url=index.php");
