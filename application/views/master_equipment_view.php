<?php $this->load->view('layout/header', compact('title', 'username', 'profile_photo', 'level')); ?>

<!-- DataTables CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" type="text/css"
    href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<style>
    .content {
        padding: 20px;
        background: #f8f9fa;
        min-height: calc(100vh - 60px);
    }

    .card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
    }

    .card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        border-radius: 8px 8px 0 0;
    }

    .card-body {
        padding: 20px;
    }

    .btn {
        padding: 8px 15px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        margin: 2px;
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .btn-primary {
        background: #007bff;
        color: white;
    }

    .btn-success {
        background: #28a745;
        color: white;
    }

    .btn-warning {
        background: #ffc107;
        color: black;
    }

    .btn-danger {
        background: #dc3545;
        color: white;
    }

    .btn-info {
        background: #17a2b8;
        color: white;
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
    }

    .badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: bold;
    }

    .badge-success {
        background: #28a745;
        color: white;
    }

    .badge-danger {
        background: #dc3545;
        color: white;
    }

    .badge-warning {
        background: #ffc107;
        color: black;
    }

    .qrcode-container {
        text-align: center;
        max-width: 120px;
    }

    .qrcode-image {
        max-width: 80px;
        height: auto;
        border: 1px solid #ddd;
        border-radius: 4px;
        margin-bottom: 5px;
    }

    .modal {
        display: none;
        position: fixed;
        z-index: 1050;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
    }

    .modal-dialog {
        position: relative;
        margin: 1.75rem auto;
        max-width: 600px;
        width: calc(100% - 2rem);
    }

    .modal-content {
        background: white;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        max-height: calc(100vh - 3.5rem);
        overflow-y: auto;
    }

    .modal-header {
        padding: 20px;
        border-bottom: 1px solid #dee2e6;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 8px 8px 0 0;
    }

    .modal-body {
        padding: 20px;
    }

    .modal-footer {
        padding: 15px 20px;
        border-top: 1px solid #dee2e6;
        text-align: right;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-label {
        display: block;
        margin-bottom: 5px;
        font-weight: 600;
        color: #333;
    }

    .form-control {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #ced4da;
        border-radius: 4px;
        font-size: 14px;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }

    .form-control:focus {
        border-color: #80bdff;
        outline: 0;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    .input-group {
        display: flex;
        gap: 5px;
    }

    .input-group .form-control {
        flex: 1;
    }

    .table-responsive {
        border-radius: 8px;
        overflow: hidden;
        overflow-x: auto;
        /* Force horizontal scroll when needed */
    }

    #equipmentTable {
        width: 100% !important;
        min-width: 1000px;
        /* Minimum width to force horizontal scroll on smaller screens */
    }

    /* Ensure table cells don't wrap */
    #equipmentTable td,
    #equipmentTable th {
        white-space: nowrap;
    }

    /* Special handling for QR code column */
    #equipmentTable td:nth-child(5) {
        white-space: normal;
        max-width: 120px;
    }

    /* Special handling for description column */
    #equipmentTable td:nth-child(4) {
        max-width: 200px;
        white-space: normal;
        word-wrap: break-word;
    }

    #equipmentTable th {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-weight: 600;
        text-align: center;
        vertical-align: middle;
        border: none;
    }

    #equipmentTable td {
        vertical-align: middle;
        border-color: #e9ecef;
    }

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        margin-bottom: 15px;
    }

    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #ced4da;
        border-radius: 4px;
        padding: 6px 12px;
        margin-left: 8px;
    }

    /* Custom Horizontal Pagination Styles */
    .dataTables_paginate {
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        margin-top: 20px;
    }

    .dataTables_paginate .pagination {
        margin-bottom: 0 !important;
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
    }

    .dataTables_paginate .paginate_button {
        padding: 8px 12px !important;
        margin: 0 2px !important;
        border: 1px solid #dee2e6 !important;
        border-radius: 4px !important;
        background: white !important;
        color: #495057 !important;
        text-decoration: none !important;
        transition: all 0.3s ease !important;
        min-width: 40px;
        text-align: center;
        font-size: 14px;
    }

    .dataTables_paginate .paginate_button:hover {
        background: #e9ecef !important;
        border-color: #adb5bd !important;
        color: #495057 !important;
        transform: translateY(-1px);
    }

    .dataTables_paginate .paginate_button.current {
        background: #007bff !important;
        border-color: #007bff !important;
        color: white !important;
        font-weight: bold;
    }

    .dataTables_paginate .paginate_button.current:hover {
        background: #0056b3 !important;
        border-color: #0056b3 !important;
        color: white !important;
    }

    .dataTables_paginate .paginate_button.disabled {
        background: #f8f9fa !important;
        border-color: #dee2e6 !important;
        color: #6c757d !important;
        cursor: not-allowed !important;
        opacity: 0.5;
    }

    .dataTables_paginate .paginate_button.disabled:hover {
        background: #f8f9fa !important;
        border-color: #dee2e6 !important;
        color: #6c757d !important;
        transform: none;
    }

    /* Info and Length Menu styling */
    .dataTables_info {
        margin-top: 10px;
        font-size: 14px;
        color: #6c757d;
    }

    .dataTables_length {
        margin-bottom: 15px;
    }

    .dataTables_length select {
        padding: 4px 8px;
        border: 1px solid #ced4da;
        border-radius: 4px;
        margin: 0 5px;
    }

    @media (max-width: 768px) {
        .content {
            padding: 10px;
        }

        .modal-dialog {
            margin: 0.5rem;
            width: calc(100% - 1rem);
        }

        .btn {
            padding: 6px 10px;
            font-size: 12px;
        }

        .card-header h2 {
            font-size: 1.5rem;
        }
    }
</style>

<div class="content">
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-tools"></i> Master Equipment</h2>
            <p style="margin: 5px 0 0 0; opacity: 0.9;">Kelola data equipment emergency</p>
        </div>
        <div class="card-body">
            <div style="margin-bottom: 20px;">
                <button onclick="showAddModal()" class="btn btn-success">
                    <i class="fas fa-plus"></i> Tambah Equipment
                </button>
            </div>

            <div class="table-responsive">
                <table id="equipmentTable" class="table table-striped table-bordered nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Code Equipment</th>
                            <th>Name Equipment</th>
                            <th>Description</th>
                            <th>QR Code</th>
                            <th>Lokasi</th>
                            <th>Tanggal Cek</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($equipments)): ?>
                            <?php foreach ($equipments as $index => $equipment): ?>
                                <tr>
                                    <td class="text-center"><?= $index + 1 ?></td>
                                    <td><strong><?= htmlspecialchars($equipment->equipment_code ?? '') ?></strong></td>
                                    <td><?= htmlspecialchars($equipment->equipment_type ?? '') ?></td>
                                    <td><?= htmlspecialchars($equipment->desc ?? $equipment->name) ?></td>
                                    <td>
                                        <div class="qrcode-container">
                                            <?php if (!empty($equipment->qrcode)): ?>
                                                <?php
                                                $qrcode_image_path = 'assets/qrcodes/qrcode_' . $equipment->equipment_code . '.png';
                                                $qrcode_file_path = FCPATH . $qrcode_image_path;
                                                ?>
                                                <?php if (file_exists($qrcode_file_path)): ?>
                                                    <img src="<?= base_url($qrcode_image_path) ?>" alt="QR Code"
                                                        class="qrcode-image"><br>
                                                    <small
                                                        style="font-size: 10px; color: #666;"><?= htmlspecialchars($equipment->qrcode) ?></small><br>
                                                    <a href="<?= site_url('master-equipment/download-qrcode/' . $equipment->equipment_code) ?>"
                                                        class="btn btn-success" style="padding: 2px 6px; font-size: 10px;"
                                                        title="Download QR Code">
                                                        <i class="fas fa-download"></i>
                                                    </a>
                                                <?php else: ?>
                                                    <small style="color:#666;"><?= htmlspecialchars($equipment->qrcode) ?></small><br>
                                                    <small style="color:#999; font-size: 10px;">No image</small>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span style="color:#999;">-</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td><?= htmlspecialchars($equipment->location_name) ?></td>
                                    <td><?= $equipment->last_check_date ? date('d/m/Y', strtotime($equipment->last_check_date)) : '-' ?>
                                    </td>
                                    <td class="text-center">
                                        <?php
                                        $badgeClass = '';
                                        switch ($equipment->status) {
                                            case 'Active':
                                                $badgeClass = 'badge-success';
                                                break;
                                            case 'Inactive':
                                                $badgeClass = 'badge-danger';
                                                break;
                                            case 'Maintenance':
                                                $badgeClass = 'badge-warning';
                                                break;
                                            default:
                                                $badgeClass = 'badge-secondary';
                                        }
                                        ?>
                                        <span
                                            class="badge <?= $badgeClass ?>"><?= htmlspecialchars($equipment->status) ?></span>
                                    </td>
                                    <td class="text-center">
                                        <button onclick="showEditModal(<?= $equipment->id ?>)" class="btn btn-primary"
                                            title="Edit Equipment">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="<?= site_url('master-equipment/delete/' . $equipment->id) ?>"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus equipment ini?')"
                                            class="btn btn-danger" title="Hapus Equipment">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Add/Edit Equipment -->
<div id="equipmentModal" class="modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle"><i class="fas fa-plus"></i> Tambah Equipment</h3>
            </div>
            <form id="equipmentForm" method="post" action="<?= site_url('master-equipment/save') ?>">
                <div class="modal-body">
                    <input type="hidden" name="id" id="equipment_id">

                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-cog"></i> Jenis Equipment:</label>
                        <select name="equipment_type" id="equipment_name_type" required class="form-control"
                            onchange="generateCodeAndQRCode()">
                            <option value="">Pilih Jenis Equipment</option>
                            <?php foreach ($equipment_types as $key => $value): ?>
                                <option value="<?= $key ?>"><?= $value ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-barcode"></i> Code Equipment:</label>
                        <div class="input-group">
                            <input type="text" name="equipment_code" id="equipment_code" required class="form-control"
                                readonly placeholder="Code equipment akan di-generate otomatis">
                            <button type="button" onclick="generateCodeAndQRCode()" class="btn btn-info">
                                <i class="fas fa-sync"></i> Generate
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-align-left"></i> Description:</label>
                        <input type="text" name="desc" id="equipment_desc" required class="form-control"
                            placeholder="Masukkan deskripsi equipment">
                    </div>

                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-qrcode"></i> QR Code:</label>
                        <div class="input-group">
                            <input type="text" name="qrcode" id="equipment_qrcode" class="form-control" readonly
                                placeholder="QR Code akan di-generate otomatis">
                            <button type="button" onclick="generateQrcodeFromCode()" class="btn btn-warning">
                                <i class="fas fa-qrcode"></i> Generate
                            </button>
                            <button type="button" onclick="generateQrcodeImage()" class="btn btn-info">
                                <i class="fas fa-image"></i> Generate Image
                            </button>
                        </div>
                        <small style="color:#666; margin-top: 5px; display: block;">QR Code akan di-generate otomatis
                            berdasarkan Code Equipment</small>

                        <!-- QR Code Image Preview -->
                        <div id="qrcodeImageContainer"
                            style="margin-top:15px; text-align:center; display:none; padding: 15px; border: 1px solid #ddd; border-radius: 4px; background: #f8f9fa;">
                            <img id="qrcodeImage" src="" alt="QR Code Image"
                                style="max-width:200px; border:1px solid #ddd; border-radius:4px; padding:5px; background: white;">
                            <br>
                            <button type="button" onclick="downloadQrcodeImage()" class="btn btn-success"
                                style="margin-top:10px;">
                                <i class="fas fa-download"></i> Download QR Code
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-map-marker-alt"></i> Lokasi:</label>
                        <select name="location_id" id="equipment_location" required class="form-control">
                            <option value="">Pilih Lokasi</option>
                            <?php foreach ($locations as $location): ?>
                                <option value="<?= $location->id ?>"><?= htmlspecialchars($location->location_name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-calendar"></i> Tanggal Cek Terakhir:</label>
                        <input type="date" name="last_check_date" id="equipment_last_check" class="form-control"
                            placeholder="Pilih tanggal cek terakhir">
                    </div>

                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-toggle-on"></i> Status:</label>
                        <select name="status" id="equipment_status" required class="form-control">
                            <option value="">Pilih Status</option>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                            <option value="Maintenance">Maintenance</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" onclick="closeModal()" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>

<script>
    $(document).ready(function () {
        // Initialize DataTable with horizontal pagination
        $('#equipmentTable').DataTable({
            responsive: true,
            scrollX: true,
            pageLength: 10,
            lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, "Semua"]],
            order: [[1, 'asc']], // Sort by Code Equipment
            language: {
                lengthMenu: "Tampilkan _MENU_ data per halaman",
                zeroRecords: "Tidak ada data yang ditemukan",
                info: "Menampilkan halaman _PAGE_ dari _PAGES_ (_TOTAL_ total data)",
                infoEmpty: "Tidak ada data tersedia",
                infoFiltered: "(disaring dari _MAX_ total data)",
                search: "Cari:",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            },
            columnDefs: [
                { "orderable": false, "targets": [4, 8] }, // QR Code and Actions columns not sortable
                { "searchable": false, "targets": [0, 4, 8] }, // No, QR Code and Actions not searchable
                { "className": "text-center", "targets": [0, 7, 8] } // Center align for specific columns
            ],
            // Custom DOM for horizontal pagination
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                '<"row"<"col-sm-12"tr>>' +
                '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            pagingType: "full_numbers", // Shows horizontal pagination with page numbers
            drawCallback: function (settings) {
                // Custom styling for horizontal pagination
                $('.dataTables_paginate .paginate_button').addClass('btn btn-sm btn-outline-primary mx-1');
                $('.dataTables_paginate .paginate_button.current').removeClass('btn-outline-primary').addClass('btn-primary');
                $('.dataTables_paginate .paginate_button.disabled').addClass('btn-secondary').removeClass('btn-outline-primary');

                // Make pagination container horizontal
                $('.dataTables_paginate').addClass('d-flex justify-content-center align-items-center flex-wrap');
                $('.dataTables_paginate .pagination').addClass('mb-0');
            }
        });
    });

    function showAddModal() {
        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus"></i> Tambah Equipment';
        document.getElementById('equipmentForm').reset();
        document.getElementById('equipment_id').value = '';
        document.getElementById('qrcodeImageContainer').style.display = 'none';

        // Reset placeholders for add mode
        document.getElementById('equipment_code').placeholder = 'Code equipment akan di-generate otomatis';
        document.getElementById('equipment_desc').placeholder = 'Masukkan deskripsi equipment';
        document.getElementById('equipment_qrcode').placeholder = 'QR Code akan di-generate otomatis';
        document.getElementById('equipment_last_check').placeholder = 'Pilih tanggal cek terakhir';

        document.getElementById('equipmentModal').style.display = 'block';
    }

    function showEditModal(id) {
        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Edit Equipment';
        document.getElementById('qrcodeImageContainer').style.display = 'none';

        // Fetch equipment data
        fetch('<?= site_url('master-equipment/get/') ?>' + id)
            .then(response => response.json())
            .then(data => {
                document.getElementById('equipment_id').value = data.id || '';

                // Set placeholders as current values for edit mode
                document.getElementById('equipment_name_type').value = data.equipment_type || '';

                document.getElementById('equipment_code').value = '';
                document.getElementById('equipment_code').placeholder = data.equipment_code || 'Code equipment';

                document.getElementById('equipment_desc').value = '';
                document.getElementById('equipment_desc').placeholder = data.desc || data.name || 'Deskripsi equipment';

                document.getElementById('equipment_qrcode').value = '';
                document.getElementById('equipment_qrcode').placeholder = data.qrcode || 'QR Code';

                document.getElementById('equipment_location').value = data.location_id || '';

                document.getElementById('equipment_last_check').value = '';
                document.getElementById('equipment_last_check').placeholder = data.last_check_date || 'Tanggal cek terakhir';

                document.getElementById('equipment_status').value = data.status || '';

                // Check if QR code image exists and display it
                if (data.equipment_code) {
                    const qrcodeImageUrl = '<?= base_url() ?>assets/qrcodes/qrcode_' + data.equipment_code + '.png';
                    const img = new Image();
                    img.onload = function () {
                        document.getElementById('qrcodeImage').src = qrcodeImageUrl;
                        document.getElementById('qrcodeImageContainer').style.display = 'block';
                    };
                    img.onerror = function () {
                        document.getElementById('qrcodeImageContainer').style.display = 'none';
                    };
                    img.src = qrcodeImageUrl;
                } else {
                    document.getElementById('qrcodeImageContainer').style.display = 'none';
                }

                document.getElementById('equipmentModal').style.display = 'block';
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Gagal mengambil data equipment');
            });
    }

    function generateCodeAndQRCode() {
        const nameEquipment = document.getElementById('equipment_name_type').value;
        if (!nameEquipment) {
            alert('Pilih jenis equipment terlebih dahulu');
            return;
        }

        // Generate code equipment
        fetch('<?= site_url('master-equipment/generate-code') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'equipment_type=' + encodeURIComponent(nameEquipment)
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('equipment_code').value = data.equipment_code;
                    document.getElementById('equipment_desc').value = data.description;

                    // Auto generate QR code
                    generateQrcodeFromCode();
                } else {
                    alert('Gagal generate code equipment: ' + (data.error || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Gagal generate code equipment');
            });
    }

    function generateQrcodeFromCode() {
        const codeEquipment = document.getElementById('equipment_code').value;
        if (!codeEquipment) {
            alert('Code equipment harus diisi terlebih dahulu');
            return;
        }

        // Generate QR code
        fetch('<?= site_url('master-equipment/generate-qrcode') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'equipment_code=' + encodeURIComponent(codeEquipment)
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('equipment_qrcode').value = data.qrcode;
                    if (data.qrcode_image) {
                        document.getElementById('qrcodeImage').src = data.qrcode_image;
                        document.getElementById('qrcodeImageContainer').style.display = 'block';
                    }
                } else {
                    alert('Gagal generate QR code: ' + (data.error || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Gagal generate QR code');
            });
    }

    function generateQrcodeImage() {
        const codeEquipment = document.getElementById('equipment_code').value;
        if (!codeEquipment) {
            alert('Code equipment harus diisi terlebih dahulu');
            return;
        }

        // Generate QR code image
        fetch('<?= site_url('master-equipment/generate-qrcode-image') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'equipment_code=' + encodeURIComponent(codeEquipment)
        })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.qrcode_image) {
                    document.getElementById('qrcodeImage').src = data.qrcode_image;
                    document.getElementById('qrcodeImageContainer').style.display = 'block';
                    alert('QR code image generated successfully!');
                } else {
                    alert('Gagal generate QR code image: ' + (data.error || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Gagal generate QR code image');
            });
    }

    function downloadQrcodeImage() {
        const codeEquipment = document.getElementById('equipment_code').value;
        if (!codeEquipment) {
            alert('Code equipment harus diisi terlebih dahulu');
            return;
        }

        // Download QR code image
        window.open('<?= site_url('master-equipment/download-qrcode/') ?>' + encodeURIComponent(codeEquipment), '_blank');
    }

    function closeModal() {
        document.getElementById('equipmentModal').style.display = 'none';
    }

    // Close modal when clicking outside
    document.getElementById('equipmentModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });

    // Handle form submission to use placeholder values if fields are empty
    document.getElementById('equipmentForm').addEventListener('submit', function (e) {
        // If fields are empty during edit, use placeholder values
        const fields = ['equipment_code', 'equipment_desc', 'equipment_qrcode', 'equipment_last_check'];
        fields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (!field.value && field.placeholder && field.placeholder !== 'Code equipment akan di-generate otomatis' && field.placeholder !== 'QR Code akan di-generate otomatis') {
                field.value = field.placeholder;
            }
        });
    });
</script>

<?php $this->load->view('layout/footer'); ?>