<?php
// Database fix script for inventory system
session_start();
include 'includes/config.php';

echo "<h2>Inventory System Database Fix</h2>";
echo "<p>Checking and fixing database structure...</p>";

$sql = "SHOW TABLES LIKE 'tb_inventory'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "<p style='color:red'>Error: Main inventory table not found. Please run init_db.php first.</p>";
    exit();
}

echo "<p style='color:green'>Inventory table exists.</p>";

$sql = "SHOW TABLES LIKE 'tb_activity_log'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    echo "<p>Dropping unnecessary activity_log table...</p>";
    $sql = "DROP TABLE tb_activity_log";
    if (mysqli_query($conn, $sql)) {
        echo "<p style='color:green'>Activity log table removed.</p>";
    }
}

$sql = "SHOW TABLES LIKE 'tb_settings'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    echo "<p>Dropping unnecessary settings table...</p>";
    $sql = "DROP TABLE tb_settings";
    if (mysqli_query($conn, $sql)) {
        echo "<p style='color:green'>Settings table removed.</p>";
    }
}

echo "<p>Checking inventory table structure...</p>";

$result = mysqli_query($conn, "SHOW COLUMNS FROM tb_inventory");
$columns = [];
while ($row = mysqli_fetch_assoc($result)) {
    $columns[$row['Field']] = $row['Type'];
}

$required_columns = [
    'id_barang' => 'Required primary key',
    'kode_barang' => 'Required item code',
    'nama_barang' => 'Required item name',
    'jumlah_barang' => 'Required quantity',
    'satuan_barang' => 'Required unit',
    'harga_beli' => 'Required price',
    'status_barang' => 'Required status'
];

$missing_columns = [];
foreach ($required_columns as $column => $desc) {
    if (!isset($columns[$column])) {
        $missing_columns[$column] = $desc;
    }
}

if (count($missing_columns) > 0) {
    echo "<p style='color:red'>Missing required columns in tb_inventory:</p>";
    echo "<ul>";
    foreach ($missing_columns as $column => $desc) {
        echo "<li>$column - $desc</li>";
    }
    echo "</ul>";
    echo "<p>Please run the database initialization script again.</p>";
    exit();
}

if (isset($columns['min_stock'])) {
    echo "<p>Removing min_stock column from inventory table...</p>";
    $sql = "ALTER TABLE tb_inventory DROP COLUMN min_stock";
    if (mysqli_query($conn, $sql)) {
        echo "<p style='color:green'>Removed min_stock column.</p>";
    } else {
        echo "<p style='color:red'>Error removing min_stock column: " . mysqli_error($conn) . "</p>";
    }
}

echo "<p style='color:green'>Database check and fix completed successfully!</p>";
echo "<p><a href='index.php'>Return to Inventory Dashboard</a></p>";
