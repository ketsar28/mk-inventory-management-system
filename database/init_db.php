<?php
$server = "localhost";
$username = "root";
$password = "";

$conn = mysqli_connect($server, $username, $password);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$sql = "CREATE DATABASE IF NOT EXISTS db_inventory";
if (mysqli_query($conn, $sql)) {
    echo "Database created successfully or already exists<br>";
} else {
    echo "Error creating database: " . mysqli_error($conn) . "<br>";
}
mysqli_select_db($conn, "db_inventory");

$sql = "CREATE TABLE IF NOT EXISTS tb_inventory (
    id_barang INT(10) PRIMARY KEY AUTO_INCREMENT,
    kode_barang VARCHAR(20) UNIQUE NOT NULL,
    nama_barang VARCHAR(50) NOT NULL,
    jumlah_barang INT(10) NOT NULL DEFAULT 0,
    satuan_barang VARCHAR(20) NOT NULL,
    harga_beli DOUBLE(20,2) NOT NULL,
    status_barang BOOLEAN NOT NULL DEFAULT 1,
    min_stock INT(10) DEFAULT 5
)";

if (mysqli_query($conn, $sql)) {
    echo "Inventory table created successfully or already exists<br>";
} else {
    echo "Error creating inventory table: " . mysqli_error($conn) . "<br>";
}

// Create activity log table
$sql = "CREATE TABLE IF NOT EXISTS tb_activity_log (
    id INT(10) PRIMARY KEY AUTO_INCREMENT,
    action_type VARCHAR(20) NOT NULL,
    item_id INT(10),
    item_name VARCHAR(50),
    qty_changed INT(10),
    description TEXT,
    action_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    user_id VARCHAR(50) DEFAULT 'admin'
)";

if (mysqli_query($conn, $sql)) {
    echo "Activity log table created successfully or already exists<br>";
} else {
    echo "Error creating activity log table: " . mysqli_error($conn) . "<br>";
}

// Create settings table
$sql = "CREATE TABLE IF NOT EXISTS tb_settings (
    id INT(10) PRIMARY KEY AUTO_INCREMENT,
    setting_name VARCHAR(50) NOT NULL UNIQUE,
    setting_value VARCHAR(255) NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql)) {
    echo "Settings table created successfully or already exists<br>";
} else {
    echo "Error creating settings table: " . mysqli_error($conn) . "<br>";
}

// Check for settings data
$sql = "SELECT COUNT(*) as count FROM tb_settings";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if ($row['count'] == 0) {
    $sql = "INSERT INTO tb_settings (setting_name, setting_value) VALUES
    ('default_low_stock_threshold', '5'),
    ('company_name', 'Inventory System'),
    ('company_email', 'info@inventorysystem.com'),
    ('company_address', 'Your Address'),
    ('company_logo', 'img/favicon.svg'),
    ('currency_symbol', '$')";

    if (mysqli_query($conn, $sql)) {
        echo "Default settings inserted successfully<br>";
    } else {
        echo "Error inserting default settings: " . mysqli_error($conn) . "<br>";
    }
}

$sql = "SELECT COUNT(*) as count FROM tb_inventory";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if ($row['count'] == 0) {
    $sql = "INSERT INTO tb_inventory (kode_barang, nama_barang, jumlah_barang, satuan_barang, harga_beli, status_barang, min_stock) VALUES
    ('BRG001', 'Laptop Asus ZenBook', 10, 'pcs', 15000000.00, 1, 3),
    ('BRG002', 'Mouse Logitech M235', 25, 'pcs', 350000.00, 1, 5),
    ('BRG003', 'Keyboard Mechanical', 15, 'pcs', 750000.00, 1, 5),
    ('BRG004', 'Monitor LG 24 inch', 8, 'pcs', 2500000.00, 1, 2),
    ('BRG005', 'Printer Epson L3110', 5, 'pcs', 2300000.00, 1, 2),
    ('BRG006', 'CPU Intel Core i7', 12, 'pcs', 4500000.00, 1, 3),
    ('BRG007', 'RAM DDR4 8GB', 30, 'pcs', 800000.00, 1, 10),
    ('BRG008', 'SSD 512GB', 20, 'pcs', 1200000.00, 1, 5),
    ('BRG009', 'HDD 1TB', 15, 'pcs', 850000.00, 1, 5),
    ('BRG010', 'Web Camera HD', 10, 'pcs', 450000.00, 1, 3),
    ('BRG011', 'Ethernet Cable', 100, 'meter', 15000.00, 1, 20),
    ('BRG012', 'HDMI Cable', 30, 'pcs', 75000.00, 1, 10),
    ('BRG013', 'USB Hub 4 Port', 25, 'pcs', 120000.00, 1, 5),
    ('BRG014', 'Power Bank 20000mAh', 20, 'pcs', 350000.00, 1, 5),
    ('BRG015', 'Wireless Router', 8, 'pcs', 650000.00, 1, 3)";

    if (mysqli_query($conn, $sql)) {
        echo "Dummy data inserted successfully<br>";
    } else {
        echo "Error inserting dummy data: " . mysqli_error($conn) . "<br>";
    }

    // Add some initial activity log entries
    $sql = "INSERT INTO tb_activity_log (action_type, item_name, description) VALUES
    ('init', 'System', 'System initialized with sample inventory items'),
    ('add', 'Multiple Items', 'Added 15 inventory items during system initialization')";

    if (mysqli_query($conn, $sql)) {
        echo "Initial activity log created<br>";
    } else {
        echo "Error creating initial activity log: " . mysqli_error($conn) . "<br>";
    }
} else {
    // Check if min_stock column exists
    $result = mysqli_query($conn, "SHOW COLUMNS FROM tb_inventory LIKE 'min_stock'");
    if (mysqli_num_rows($result) == 0) {
        // Add min_stock column to existing table
        $sql = "ALTER TABLE tb_inventory ADD COLUMN min_stock INT(10) DEFAULT 5";
        if (mysqli_query($conn, $sql)) {
            echo "Added min_stock column to existing inventory table<br>";
        } else {
            echo "Error adding min_stock column: " . mysqli_error($conn) . "<br>";
        }
    }

    echo "Table already has data<br>";
}

echo "Database setup completed!";

mysqli_close($conn);
echo "<script>setTimeout(function() { window.location.href = '../index.php'; }, 3000);</script>";
