-- Create database
CREATE DATABASE IF NOT EXISTS db_inventory;
-- Use database
USE db_inventory;
-- Create inventory table
CREATE TABLE IF NOT EXISTS tb_inventory (
    id_barang INT(10) PRIMARY KEY AUTO_INCREMENT,
    kode_barang VARCHAR(20) UNIQUE NOT NULL,
    nama_barang VARCHAR(50) NOT NULL,
    jumlah_barang INT(10) NOT NULL DEFAULT 0,
    satuan_barang VARCHAR(20) NOT NULL,
    harga_beli DOUBLE(20, 2) NOT NULL,
    status_barang BOOLEAN NOT NULL DEFAULT 1
);
-- Insert dummy data (15 records)
INSERT INTO tb_inventory (
        kode_barang,
        nama_barang,
        jumlah_barang,
        satuan_barang,
        harga_beli,
        status_barang
    )
VALUES (
        'APL001',
        'Apple MacBook Pro M2 14-inch',
        5,
        'unit',
        28000000.00,
        2
    ),
    (
        'APL002',
        'iPhone 14 Pro Max 256GB',
        10,
        'unit',
        23000000.00,
        2
    ),
    (
        'APL003',
        'AirPods Pro 2nd Gen',
        20,
        'box',
        4200000.00,
        2
    ),
    (
        'APL004',
        'iPad Air 5 Wi-Fi 64GB',
        7,
        'unit',
        12500000.00,
        2
    ),
    (
        'APL005',
        'Apple Magic Keyboard for iPad',
        15,
        'pcs',
        2100000.00,
        2
    ),
    (
        'APL006',
        'Apple Watch Series 9',
        12,
        'unit',
        8500000.00,
        2
    ),
    (
        'APL007',
        'Apple 20W USB-C Power Adapter',
        50,
        'pcs',
        390000.00,
        2
    ),
    (
        'APL008',
        'Apple USB-C to Lightning Cable (1m)',
        30,
        'roll',
        299000.00,
        2
    ),
    (
        'APL009',
        'Apple Studio Display 27-inch',
        3,
        'unit',
        25000000.00,
        2
    ),
    (
        'APL010',
        'Apple Leather Wallet with MagSafe',
        25,
        'pcs',
        1200000.00,
        2
    );
(
    'BRG011',
    'Ethernet Cable',
    100,
    'meter',
    15000.00,
    1
),
('BRG012', 'HDMI Cable', 30, 'pcs', 75000.00, 1),
(
    'BRG013',
    'USB Hub 4 Port',
    25,
    'pcs',
    120000.00,
    1
),
(
    'BRG014',
    'Power Bank 20000mAh',
    20,
    'pcs',
    350000.00,
    1
),
(
    'BRG015',
    'Wireless Router',
    8,
    'pcs',
    650000.00,
    1
);