<?php
session_start();
include 'includes/config.php';
include 'includes/functions.php';

// Check if database is initialized
$sql = "SHOW TABLES LIKE 'tb_inventory'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    header('Location: database/init_db.php');
    exit();
}

// Get all inventory items
$sql = "SELECT * FROM tb_inventory ORDER BY id_barang DESC";
$result = mysqli_query($conn, $sql);
$inventory_items = [];

while ($row = mysqli_fetch_assoc($result)) {
    $inventory_items[] = $row;
}

// Get total items and value
$total_items = 0;
$total_value = 0;
$available_items = 0;

foreach ($inventory_items as $item) {
    $total_items += $item['jumlah_barang'];
    $total_value += $item['jumlah_barang'] * $item['harga_beli'];
    if ($item['status_barang'] == 1) {
        $available_items++;
    }
}

// Include header
include 'includes/header.php';
?>

<!-- Maroon Dashboard Stats -->
<div class="maroon-stats-container">
    <h3 class="maroon-stats-title">Dashboard MK Inventaris</h3>
    <div class="maroon-stats-grid">
        <div class="maroon-stat-card">
            <div class="maroon-stat-icon">
                <i class="fas fa-boxes"></i>
            </div>
            <div class="maroon-stat-value"><?= $total_items ?></div>
            <div class="maroon-stat-label">Total Barang</div>
        </div>

        <div class="maroon-stat-card">
            <div class="maroon-stat-icon">
                <i class="fas fa-tags"></i>
            </div>
            <div class="maroon-stat-value"><?= count($inventory_items) ?></div>
            <div class="maroon-stat-label">Jenis Barang</div>
        </div>

        <div class="maroon-stat-card">
            <div class="maroon-stat-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="maroon-stat-value"><?= format_currency($total_value, false) ?></div>
            <div class="maroon-stat-label">Nilai Total</div>
        </div>

        <div class="maroon-stat-card">
            <div class="maroon-stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="maroon-stat-value"><?= $available_items ?></div>
            <div class="maroon-stat-label">Barang Tersedia</div>
        </div>
    </div>

    <!-- Export Buttons -->
    <div class="dashboard-export-buttons mt-4">
        <h5 class="export-section-title"><i class="fas fa-download mr-2"></i>Ekspor Data Inventaris</h5>
        <div class="export-buttons-row">
            <a href="#" id="exportExcelBtn" class="export-excel-btn">
                <i class="fas fa-file-excel mr-2"></i>Ekspor ke Excel
            </a>
            <a href="#" id="printDataBtn" class="export-pdf-btn">
                <i class="fas fa-file-pdf mr-2"></i>Ekspor ke PDF
            </a>
        </div>
        <div class="export-note mt-2">
            <i class="fas fa-info-circle mr-2"></i>
            <small>Klik tombol di atas untuk mengunduh data dalam format Excel, PDF, atau mencetak data</small>
        </div>
    </div>
</div>

<!-- Inventory Table Card -->
<div class="card">
    <div class="card-header">
        <h4>Daftar Inventaris</h4>
        <div class="card-actions">
            <button id="refreshButton" class="refresh-btn">
                <i class="fas fa-sync-alt"></i> Muat Ulang
            </button>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-container table-responsive">
            <table id="inventoryTable" class="inventory-table table table-hover" style="width:100%" data-mobile-responsive="true">
                <thead>
                    <tr>
                        <th width="50" class="text-center">No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-center">Satuan</th>
                        <th>Harga Beli</th>
                        <th class="text-center">Status</th>
                        <th width="140" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($inventory_items as $index => $item): ?>
                        <tr>
                            <td class="text-center"><?= $index + 1 ?></td>
                            <td class="text-wrap"><?= $item['kode_barang'] ?></td>
                            <td class="text-wrap"><?= $item['nama_barang'] ?></td>
                            <td class="text-center"><?= $item['jumlah_barang'] ?></td>
                            <td class="text-center"><?= $item['satuan_barang'] ?></td>
                            <td><?= format_currency($item['harga_beli']) ?></td>
                            <td class="text-center">
                                <?php if ($item['status_barang'] == 1): ?>
                                    <span class="status-available">Tersedia</span>
                                <?php else: ?>
                                    <span class="status-not-available">Tidak Tersedia</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="action-buttons">
                                    <button class="btn btn-sm btn-primary edit-btn"
                                        data-id="<?= $item['id_barang'] ?>"
                                        data-kode="<?= $item['kode_barang'] ?>"
                                        data-nama="<?= $item['nama_barang'] ?>"
                                        data-jumlah="<?= $item['jumlah_barang'] ?>"
                                        data-satuan="<?= $item['satuan_barang'] ?>"
                                        data-harga="<?= $item['harga_beli'] ?>"
                                        data-status="<?= $item['status_barang'] ?>"
                                        title="Edit Barang">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-success add-qty-btn"
                                        data-id="<?= $item['id_barang'] ?>"
                                        data-name="<?= $item['nama_barang'] ?>"
                                        title="Tambah Jumlah">
                                        <i class="fas fa-plus-circle"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning use-btn"
                                        data-id="<?= $item['id_barang'] ?>"
                                        data-name="<?= $item['nama_barang'] ?>"
                                        data-stock="<?= $item['jumlah_barang'] ?>"
                                        title="Gunakan Barang"
                                        <?= $item['jumlah_barang'] <= 0 ? 'disabled' : '' ?>>
                                        <i class="fas fa-minus-circle"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger delete-btn"
                                        data-id="<?= $item['id_barang'] ?>"
                                        data-name="<?= $item['nama_barang'] ?>"
                                        title="Hapus Barang">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
// Include modals
include 'includes/modals.php';

// Include footer
include 'includes/footer.php';
?>