<div class="modal fade" id="addItemModal" tabindex="-1" role="dialog" aria-labelledby="addItemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addItemModalLabel">Tambah Barang Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addItemForm" action="process.php" method="POST" class="needs-validation" novalidate>
                <div class="modal-body">
                    <input type="hidden" name="action" value="add_item">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="kodeBarang">Kode Barang / Barcode</label>
                            <input type="text" class="form-control" id="kodeBarang" name="kode_barang" required>
                            <div class="invalid-feedback">Masukkan kode barang yang valid.</div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="namaBarang">Nama Barang</label>
                            <input type="text" class="form-control" id="namaBarang" name="nama_barang" required>
                            <div class="invalid-feedback">Masukkan nama barang yang valid.</div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="jumlahBarang">Jumlah</label>
                            <input type="number" class="form-control" id="jumlahBarang" name="jumlah_barang" min="0" required>
                            <div class="invalid-feedback">Masukkan jumlah yang valid.</div>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="satuanBarang">Satuan</label>
                            <select class="form-control" id="satuanBarang" name="satuan_barang" required>
                                <option value="">Pilih Satuan</option>
                                <option value="pcs">pcs</option>
                                <option value="kg">kg</option>
                                <option value="liter">liter</option>
                                <option value="meter">meter</option>
                                <option value="box">box</option>
                                <option value="unit">unit</option>
                                <option value="set">set</option>
                                <option value="pack">pack</option>
                            </select>
                            <div class="invalid-feedback">Pilih satuan barang.</div>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="hargaBeli">Harga</label>
                            <input type="number" class="form-control" id="hargaBeli" name="harga_beli" min="0" step="1" required>
                            <div class="invalid-feedback">Masukkan harga yang valid.</div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Status Barang</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status_barang" id="statusAvailable" value="1" checked>
                            <label class="form-check-label" for="statusAvailable">
                                Tersedia
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status_barang" id="statusNotAvailable" value="0">
                            <label class="form-check-label" for="statusNotAvailable">
                                Tidak Tersedia
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Tambah Barang</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editItemModal" tabindex="-1" role="dialog" aria-labelledby="editItemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editItemModalLabel">Edit Barang</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="updateItemForm" action="process.php" method="POST" class="needs-validation" novalidate>
                <div class="modal-body">
                    <input type="hidden" name="action" value="update_item">
                    <input type="hidden" name="id_barang" id="editItemId">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="editKodeBarang">Kode Barang / Barcode</label>
                            <input type="text" class="form-control" id="editKodeBarang" name="kode_barang" required>
                            <div class="invalid-feedback">Masukkan kode barang yang valid.</div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="editNamaBarang">Nama Barang</label>
                            <input type="text" class="form-control" id="editNamaBarang" name="nama_barang" required>
                            <div class="invalid-feedback">Masukkan nama barang yang valid.</div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="editJumlahBarang">Jumlah</label>
                            <input type="number" class="form-control" id="editJumlahBarang" name="jumlah_barang" min="0" required>
                            <div class="invalid-feedback">Masukkan jumlah yang valid.</div>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="editSatuanBarang">Satuan</label>
                            <select class="form-control" id="editSatuanBarang" name="satuan_barang" required>
                                <option value="">Pilih Satuan</option>
                                <option value="pcs">pcs</option>
                                <option value="kg">kg</option>
                                <option value="liter">liter</option>
                                <option value="meter">meter</option>
                                <option value="box">box</option>
                                <option value="unit">unit</option>
                                <option value="set">set</option>
                                <option value="pack">pack</option>
                            </select>
                            <div class="invalid-feedback">Pilih satuan barang.</div>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="editHargaBeli">Harga</label>
                            <input type="number" class="form-control" id="editHargaBeli" name="harga_beli" min="0" step="1" required>
                            <div class="invalid-feedback">Masukkan harga yang valid.</div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Status Barang</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status_barang" id="editStatusAvailable" value="1">
                            <label class="form-check-label" for="editStatusAvailable">
                                Tersedia
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status_barang" id="editStatusNotAvailable" value="0">
                            <label class="form-check-label" for="editStatusNotAvailable">
                                Tidak Tersedia
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Perbarui Barang</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteConfirmModal" tabindex="-1" role="dialog" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteConfirmModalLabel">Konfirmasi Hapus</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus barang <strong><span id="deleteItemName"></span></strong>?</p>
                <p class="text-danger">Tindakan ini tidak dapat dibatalkan.</p>
                <form id="deleteConfirmForm" action="process.php" method="POST">
                    <input type="hidden" name="action" value="delete_item">
                    <input type="hidden" name="id_barang" id="deleteItemId">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" onclick="document.getElementById('deleteConfirmForm').submit();">Hapus</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="useItemModal" tabindex="-1" role="dialog" aria-labelledby="useItemModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="useItemModalLabel">Gunakan Barang</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="useItemForm" action="process.php" method="POST" class="needs-validation" novalidate>
                <div class="modal-body">
                    <input type="hidden" name="action" value="use_item">
                    <input type="hidden" name="id_barang" id="useItemId">
                    <p>Anda akan menggunakan barang <strong><span id="useItemName"></span></strong>.</p>
                    <p>Stok saat ini: <strong><span id="currentStock"></span></strong></p>
                    <div class="form-group">
                        <label for="useQuantity">Jumlah yang Digunakan</label>
                        <input type="number" class="form-control" id="useQuantity" name="use_quantity" min="1" required>
                        <div class="invalid-feedback" id="quantityError">Masukkan jumlah yang valid.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="useSubmitBtn">Gunakan Barang</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="addQuantityModal" tabindex="-1" role="dialog" aria-labelledby="addQuantityModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addQuantityModalLabel">Tambah Jumlah</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addQuantityForm" action="process.php" method="POST" class="needs-validation" novalidate>
                <div class="modal-body">
                    <input type="hidden" name="action" value="add_quantity">
                    <input type="hidden" name="id_barang" id="addQtyItemId">
                    <p>Anda akan menambahkan jumlah pada barang <strong><span id="addQtyItemName"></span></strong>.</p>
                    <div class="form-group">
                        <label for="addQuantity">Jumlah yang Ditambahkan</label>
                        <input type="number" class="form-control" id="addQuantity" name="add_quantity" min="1" required>
                        <div class="invalid-feedback" id="addQuantityError">Masukkan jumlah yang valid.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="addQtySubmitBtn">Tambah Jumlah</button>
                </div>
            </form>
        </div>
    </div>
</div>