<?php

/**
 * Utility functions for the inventory system
 */

/**
 * Logs an activity in the system
 * 
 * @param string $action_type The type of action (add, edit, delete, use)
 * @param int $item_id Item ID (optional)
 * @param string $item_name Item name
 * @param int $qty_changed Quantity changed (optional)
 * @param string $description Description of the activity
 * @return bool Success or failure
 */
function log_activity($action_type, $item_id = null, $item_name = '', $qty_changed = null, $description = '')
{
    global $conn;

    $action_type = mysqli_real_escape_string($conn, $action_type);
    $item_name = mysqli_real_escape_string($conn, $item_name);
    $description = mysqli_real_escape_string($conn, $description);

    $sql = "INSERT INTO tb_activity_log (action_type, item_id, item_name, qty_changed, description) 
            VALUES ('$action_type', " . ($item_id ? $item_id : "NULL") . ", '$item_name', " .
        ($qty_changed ? $qty_changed : "NULL") . ", '$description')";

    return mysqli_query($conn, $sql);
}

/**
 * Get recent activity logs
 * 
 * @param int $limit Number of records to return
 * @return array Array of activity logs
 */
function get_recent_activity($limit = 10)
{
    global $conn;

    $sql = "SELECT * FROM tb_activity_log ORDER BY action_time DESC LIMIT $limit";
    $result = mysqli_query($conn, $sql);

    $activities = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $activities[] = $row;
    }

    return $activities;
}

/**
 * Check for low stock items
 * 
 * @return array Array of low stock items
 */
function get_low_stock_items()
{
    global $conn;

    // First check if min_stock column exists
    $result = mysqli_query($conn, "SHOW COLUMNS FROM tb_inventory LIKE 'min_stock'");
    if (mysqli_num_rows($result) == 0) {
        // Column doesn't exist, use a fallback query with default threshold
        $default_threshold = get_setting('default_low_stock_threshold', 5);
        $sql = "SELECT * FROM tb_inventory WHERE jumlah_barang <= $default_threshold AND status_barang = 1";
    } else {
        // Column exists, use it
        $sql = "SELECT * FROM tb_inventory WHERE jumlah_barang <= min_stock AND status_barang = 1";
    }

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        // If query fails, return empty array instead of throwing error
        error_log("Database error in get_low_stock_items: " . mysqli_error($conn));
        return [];
    }

    $items = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $items[] = $row;
    }

    return $items;
}

/**
 * Get system setting
 * 
 * @param string $setting_name Name of the setting
 * @param mixed $default Default value if setting not found
 * @return string Setting value
 */
function get_setting($setting_name, $default = '')
{
    global $conn;

    $setting_name = mysqli_real_escape_string($conn, $setting_name);

    $sql = "SELECT setting_value FROM tb_settings WHERE setting_name = '$setting_name'";
    $result = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($result)) {
        return $row['setting_value'];
    }

    return $default;
}

/**
 * Update system setting
 * 
 * @param string $setting_name Name of the setting
 * @param string $setting_value New value for the setting
 * @return bool Success or failure
 */
function update_setting($setting_name, $setting_value)
{
    global $conn;

    $setting_name = mysqli_real_escape_string($conn, $setting_name);
    $setting_value = mysqli_real_escape_string($conn, $setting_value);

    $sql = "INSERT INTO tb_settings (setting_name, setting_value) VALUES ('$setting_name', '$setting_value')
            ON DUPLICATE KEY UPDATE setting_value = '$setting_value'";

    return mysqli_query($conn, $sql);
}

/**
 * Format currency
 * 
 * @param float $amount Amount to format
 * @param bool $show_prefix Whether to show the Rp prefix (default: true)
 * @return string Formatted currency
 */
function format_currency($amount, $show_prefix = true)
{
    if ($show_prefix) {
        return number_format($amount, 0, ',', '.');
    } else {
        return number_format($amount, 0, ',', '.');
    }
}

/**
 * Check if an item is low on stock
 * 
 * @param int $current_stock Current stock level
 * @param int $min_stock Minimum stock threshold
 * @return bool True if low on stock
 */
function is_low_stock($current_stock, $min_stock = null)
{
    if ($min_stock === null) {
        // If min_stock is not provided, use default
        global $conn;
        $min_stock = intval(get_setting('default_low_stock_threshold', 5));
    }

    return $current_stock <= $min_stock;
}
