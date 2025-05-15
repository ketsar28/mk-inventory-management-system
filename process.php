<?php
session_start();
include 'includes/config.php';
include 'includes/functions.php';

// Initialize message
$_SESSION['message'] = '';
$_SESSION['message_type'] = 'info';

// Handle all actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    switch ($action) {
        case 'add_item':
            addItem($conn);
            break;
        case 'update_item':
            updateItem($conn);
            break;
        case 'delete_item':
            deleteItem($conn);
            break;
        case 'use_item':
            useItem($conn);
            break;
        case 'add_quantity':
            addQuantity($conn);
            break;
        default:
            $_SESSION['message'] = 'Aksi tidak valid';
            $_SESSION['message_type'] = 'danger';
    }
}

// Redirect back to index
header('Location: index.php');
exit();

// Add new item
function addItem($conn)
{
    // Get form data
    $kode_barang = mysqli_real_escape_string($conn, $_POST['kode_barang']);
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $jumlah_barang = intval($_POST['jumlah_barang']);
    $satuan_barang = mysqli_real_escape_string($conn, $_POST['satuan_barang']);
    $harga_beli = floatval($_POST['harga_beli']);
    $status_barang = intval($_POST['status_barang']);

    // Check if code already exists
    $check_sql = "SELECT COUNT(*) as count FROM tb_inventory WHERE kode_barang = '$kode_barang'";
    $check_result = mysqli_query($conn, $check_sql);
    $check_row = mysqli_fetch_assoc($check_result);

    if ($check_row['count'] > 0) {
        $_SESSION['message'] = 'Kode barang sudah ada!';
        $_SESSION['message_type'] = 'danger';
        return;
    }

    // Auto-adjust status based on quantity
    if ($jumlah_barang <= 0) {
        $status_barang = 0; // Not Available
    } else {
        $status_barang = 1; // Available
    }

    // Insert into database
    $sql = "INSERT INTO tb_inventory (kode_barang, nama_barang, jumlah_barang, satuan_barang, harga_beli, status_barang) 
            VALUES ('$kode_barang', '$nama_barang', $jumlah_barang, '$satuan_barang', $harga_beli, $status_barang)";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['message'] = 'Barang berhasil ditambahkan!';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Gagal menambahkan barang: ' . mysqli_error($conn);
        $_SESSION['message_type'] = 'danger';
    }
}

// Update item
function updateItem($conn)
{
    // Get form data
    $id_barang = intval($_POST['id_barang']);
    $kode_barang = mysqli_real_escape_string($conn, $_POST['kode_barang']);
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $jumlah_barang = intval($_POST['jumlah_barang']);
    $satuan_barang = mysqli_real_escape_string($conn, $_POST['satuan_barang']);
    $harga_beli = floatval($_POST['harga_beli']);
    $status_barang = intval($_POST['status_barang']);

    // Get original item data for comparison
    $sql = "SELECT * FROM tb_inventory WHERE id_barang = $id_barang";
    $result = mysqli_query($conn, $sql);
    $original_item = mysqli_fetch_assoc($result);

    if (!$original_item) {
        $_SESSION['message'] = 'Barang tidak ditemukan!';
        $_SESSION['message_type'] = 'danger';
        return;
    }

    // Check if code already exists (excluding current item)
    $check_sql = "SELECT COUNT(*) as count FROM tb_inventory WHERE kode_barang = '$kode_barang' AND id_barang != $id_barang";
    $check_result = mysqli_query($conn, $check_sql);
    $check_row = mysqli_fetch_assoc($check_result);

    if ($check_row['count'] > 0) {
        $_SESSION['message'] = 'Kode barang sudah ada!';
        $_SESSION['message_type'] = 'danger';
        return;
    }

    // Auto-adjust status based on quantity
    if ($jumlah_barang <= 0) {
        $status_barang = 0; // Not Available
    } else {
        $status_barang = 1; // Available
    }

    // Update database
    $sql = "UPDATE tb_inventory 
            SET kode_barang = '$kode_barang', 
                nama_barang = '$nama_barang', 
                jumlah_barang = $jumlah_barang, 
                satuan_barang = '$satuan_barang', 
                harga_beli = $harga_beli, 
                status_barang = $status_barang
            WHERE id_barang = $id_barang";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['message'] = 'Barang berhasil diperbarui!';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Gagal memperbarui barang: ' . mysqli_error($conn);
        $_SESSION['message_type'] = 'danger';
    }
}

// Delete item
function deleteItem($conn)
{
    $id_barang = intval($_POST['id_barang']);

    // Get item details before deleting
    $sql = "SELECT * FROM tb_inventory WHERE id_barang = $id_barang";
    $result = mysqli_query($conn, $sql);
    $item = mysqli_fetch_assoc($result);

    if (!$item) {
        $_SESSION['message'] = 'Barang tidak ditemukan!';
        $_SESSION['message_type'] = 'danger';
        return;
    }

    $sql = "DELETE FROM tb_inventory WHERE id_barang = $id_barang";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['message'] = 'Barang berhasil dihapus!';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Gagal menghapus barang: ' . mysqli_error($conn);
        $_SESSION['message_type'] = 'danger';
    }
}

// Use item (reduce quantity)
function useItem($conn)
{
    $id_barang = intval($_POST['id_barang']);
    $use_quantity = intval($_POST['use_quantity']);

    // Get current item data
    $sql = "SELECT * FROM tb_inventory WHERE id_barang = $id_barang";
    $result = mysqli_query($conn, $sql);
    $item = mysqli_fetch_assoc($result);

    if (!$item) {
        $_SESSION['message'] = 'Barang tidak ditemukan!';
        $_SESSION['message_type'] = 'danger';
        return;
    }

    // Check if enough quantity
    if ($use_quantity > $item['jumlah_barang']) {
        $_SESSION['message'] = 'Jumlah tidak mencukupi!';
        $_SESSION['message_type'] = 'danger';
        return;
    }

    // Calculate new quantity
    $new_quantity = $item['jumlah_barang'] - $use_quantity;

    // Auto-adjust status based on new quantity
    $new_status = ($new_quantity > 0) ? 1 : 0;

    // Update database
    $sql = "UPDATE tb_inventory 
            SET jumlah_barang = $new_quantity, 
                status_barang = $new_status 
            WHERE id_barang = $id_barang";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['message'] = "Jumlah barang berhasil diperbarui!";
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Gagal memperbarui jumlah barang: ' . mysqli_error($conn);
        $_SESSION['message_type'] = 'danger';
    }
}

// Add quantity to existing item
function addQuantity($conn)
{
    $id_barang = intval($_POST['id_barang']);
    $add_quantity = intval($_POST['add_quantity']);

    // Get current item data
    $sql = "SELECT * FROM tb_inventory WHERE id_barang = $id_barang";
    $result = mysqli_query($conn, $sql);
    $item = mysqli_fetch_assoc($result);

    if (!$item) {
        $_SESSION['message'] = 'Barang tidak ditemukan!';
        $_SESSION['message_type'] = 'danger';
        return;
    }

    // Calculate new quantity
    $new_quantity = $item['jumlah_barang'] + $add_quantity;

    // Update database (always set status to Available when adding quantity)
    $sql = "UPDATE tb_inventory 
            SET jumlah_barang = $new_quantity, 
                status_barang = 1 
            WHERE id_barang = $id_barang";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['message'] = "Jumlah berhasil ditambahkan!";
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Gagal menambahkan jumlah: ' . mysqli_error($conn);
        $_SESSION['message_type'] = 'danger';
    }
}
