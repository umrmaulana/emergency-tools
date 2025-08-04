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
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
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

    .badge-primary {
        background: #007bff;
        color: white;
    }

    .badge-success {
        background: #28a745;
        color: white;
    }

    .badge-warning {
        background: #ffc107;
        color: black;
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
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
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

    .table-responsive {
        border-radius: 8px;
        overflow: hidden;
        overflow-x: auto;
        /* Force horizontal scroll when needed */
    }

    #checksheetTable {
        width: 100% !important;
        min-width: 800px;
        /* Minimum width to force horizontal scroll on smaller screens */
    }

    /* Ensure table cells don't wrap */
    #checksheetTable td,
    #checksheetTable th {
        white-space: nowrap;
    }

    /* Special handling for condition column */
    #checksheetTable td:nth-child(6) {
        max-width: 200px;
        white-space: normal;
        word-wrap: break-word;
    }

    #checksheetTable th {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        font-weight: 600;
        text-align: center;
        vertical-align: middle;
        border: none;
    }

    #checksheetTable td {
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
            <h2><i class="fas fa-clipboard-list"></i> Master Checksheet</h2>
            <p style="margin: 5px 0 0 0; opacity: 0.9;">Kelola item checksheet untuk equipment</p>
        </div>
        <div class="card-body">
            <div style="margin-bottom: 20px;">
                <button onclick="showAddModal()" class="btn btn-success">
                    <i class="fas fa-plus"></i> Tambah Item Checksheet
                </button>
            </div>

            <div class="table-responsive">
                <table id="checksheetTable" class="table table-striped table-bordered nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Equipment</th>
                            <th>Equipment Names</th>
                            <th>Urutan</th>
                            <th>Nama Item</th>
                            <th>Kondisi Standar</th>
                            <th>Gambar Standar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($checksheets)): ?>
                            <?php foreach ($checksheets as $index => $checksheet): ?>
                                <tr>
                                    <td class="text-center"><?= $index + 1 ?></td>
                                    <td class="text-center"> <span
                                            class="badge badge-primary"><?= htmlspecialchars($checksheet->type_code) ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($checksheet->equipment_names ?: 'No equipment found') ?></td>
                                    <td class="text-center"><?= $checksheet->order_number ?></td>
                                    <td><?= htmlspecialchars($checksheet->item_name) ?></td>
                                    <td><?= htmlspecialchars($checksheet->standar_condition) ?></td>
                                    <td class="text-center">
                                        <?php if ($checksheet->standar_picture_url): ?>
                                            <img src="<?= base_url('assets/images/checksheet/' . $checksheet->standar_picture_url) ?>"
                                                alt="Gambar Standar" style="max-width: 100px; max-height: 100px;">
                                        <?php else: ?>
                                            <span class="text-muted">Tidak ada gambar</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <button onclick="showEditModal(<?= $checksheet->id ?>)" class="btn btn-primary"
                                            title="Edit Item">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="<?= site_url('master-checksheet/delete/' . $checksheet->id) ?>"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus item checksheet ini?')"
                                            class="btn btn-danger" title="Hapus Item">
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

<!-- Modal Add/Edit Checksheet -->
<div id="checksheetModal" class="modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle"><i class="fas fa-plus"></i> Tambah Item Checksheet</h3>
            </div>
            <form id="checksheetForm" method="post" action="<?= site_url('master-checksheet/save') ?>">
                <div class="modal-body">
                    <input type="hidden" name="id" id="checksheet_id">

                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-cog"></i> Kode Equipment:</label>
                        <select name="type_code" id="type_code" required class="form-control"
                            onchange="loadEquipmentNames()">
                            <option value="">Pilih Kode Equipment</option>
                            <?php foreach ($equipment_codes as $code): ?>
                                <option value="<?= $code->equipment_type_code ?>"><?= $code->equipment_type_code ?>
                                    (<?= $code->total_equipment ?> items)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-tools"></i> Equipment Names:</label>
                        <select name="equipment_names" id="equipment_names" class="form-control">
                            <option value="">Pilih kode equipment terlebih dahulu</option>
                        </select>
                        <small style="color:#666; margin-top: 5px; display: block;">Pilih equipment yang akan
                            dicek</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-sort-numeric-up"></i> Urutan:</label>
                        <input type="number" name="order_number" id="order_number" required class="form-control" min="1"
                            placeholder="Masukkan urutan item">
                    </div>

                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-list"></i> Nama Item:</label>
                        <input type="text" name="item_name" id="item_name" required class="form-control"
                            placeholder="Masukkan nama item yang akan dicek">
                    </div>

                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-check-circle"></i> Kondisi Standar:</label>
                        <textarea name="standar_condition" id="standar_condition" required class="form-control" rows="3"
                            placeholder="Masukkan kondisi standar yang diharapkan"></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-image"></i> Gambar Standar:</label>
                        <input type="file" name="standar_picture" id="standar_picture" class="form-control"
                            accept="image/*">
                        <small style="color:#666; margin-top: 5px; display: block;">Opsional, unggah gambar
                            standar untuk item ini</small>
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
        // Initialize DataTable with advanced features
        $('#checksheetTable').DataTable({
            responsive: true,
            scrollX: true,
            pageLength: 10,
            lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, "Semua"]],
            order: [[1, 'asc'], [3, 'asc']], // Sort by Kode Equipment, then Order Number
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
                { "orderable": false, "targets": [6] }, // Actions column not sortable
                { "searchable": false, "targets": [0, 6] }, // No and Actions not searchable
                { "className": "text-center", "targets": [0, 1, 3, 6] } // Center align for specific columns
            ],
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                '<"row"<"col-sm-12"tr>>' +
                '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            pagingType: "full_numbers",
            drawCallback: function (settings) {
                // Custom styling for horizontal pagination
                $('.dataTables_paginate .paginate_button').addClass('btn btn-sm btn-outline-primary mx-1');
                $('.dataTables_paginate .paginate_button.current').removeClass('btn-outline-primary').addClass('btn-primary');
                $('.dataTables_paginate .paginate_button.disabled').addClass('btn-secondary').removeClass('btn-outline-primary');

                // Make pagination container horizontal
                $('.dataTables_paginate').addClass('d-flex justify-content-center align-items-center flex-wrap');
                $('.dataTables_paginate .pagination').addClass('mb-0');
            }
            // initComplete: function () {
            //     // Custom search functionality for specific columns
            //     var table = this.api();

            //     // Add dropdown filters to specific columns
            //     table.columns([1, 2]).every(function (index) { // Kode Equipment, Equipment Names
            //         var column = this;
            //         var select = $('<select class="form-control" style="width: 100%; margin-top: 5px; font-size: 12px;"><option value="">Semua</option></select>')
            //             .appendTo($(column.header()))
            //             .on('change', function () {
            //                 var val = $.fn.dataTable.util.escapeRegex($(this).val());
            //                 column.search(val ? '^' + val + '$' : '', true, false).draw();
            //             })
            //             .on('click', function (e) {
            //                 e.stopPropagation();
            //             });

            //         column.data().unique().sort().each(function (d, j) {
            //             if (d && d.trim() !== '') {
            //                 var text = $('<div>').html(d).text(); // Remove HTML tags
            //                 if (text && text.trim() !== '' && text !== '-') {
            //                     select.append('<option value="' + text + '">' + text + '</option>');
            //                 }
            //             }
            //         });
            //     });
            // }
        });
    });

    function showAddModal() {
        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus"></i> Tambah Item Checksheet';
        document.getElementById('checksheetForm').reset();
        document.getElementById('checksheet_id').value = '';

        // Reset placeholders for add mode
        document.getElementById('order_number').placeholder = 'Masukkan urutan item';
        document.getElementById('item_name').placeholder = 'Masukkan nama item yang akan dicek';
        document.getElementById('standar_condition').placeholder = 'Masukkan kondisi standar yang diharapkan';

        // Reset equipment names dropdown
        document.getElementById('equipment_names').innerHTML = '<option value="">Pilih kode equipment terlebih dahulu</option>';

        document.getElementById('checksheetModal').style.display = 'block';
    }

    function showEditModal(id) {
        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Edit Item Checksheet';

        // Fetch checksheet data
        fetch('<?= site_url('master-checksheet/get/') ?>' + id)
            .then(response => response.json())
            .then(data => {
                document.getElementById('checksheet_id').value = data.id || '';

                // Set placeholders as current values for edit mode
                document.getElementById('type_code').value = data.type_code || '';

                // Load equipment names for the selected type_code
                if (data.type_code) {
                    loadEquipmentNames().then(() => {
                        document.getElementById('equipment_names').value = data.equipment_names || '';
                    });
                }

                document.getElementById('order_number').value = '';
                document.getElementById('order_number').placeholder = data.order_number || 'Urutan item';

                document.getElementById('item_name').value = '';
                document.getElementById('item_name').placeholder = data.item_name || 'Nama item';

                document.getElementById('standar_condition').value = '';
                document.getElementById('standar_condition').placeholder = data.standar_condition || 'Kondisi standar';

                document.getElementById('checksheetModal').style.display = 'block';
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Gagal mengambil data item checksheet');
            });
    }

    function loadEquipmentNames() {
        const typeCode = document.getElementById('type_code').value;
        const equipmentNamesSelect = document.getElementById('equipment_names');

        if (!typeCode) {
            equipmentNamesSelect.innerHTML = '<option value="">Pilih kode equipment terlebih dahulu</option>';
            return Promise.resolve();
        }

        return fetch('<?= site_url('master-checksheet/get-equipment-by-code/') ?>' + encodeURIComponent(typeCode))
            .then(response => response.json())
            .then(data => {
                equipmentNamesSelect.innerHTML = '<option value="">Pilih Equipment</option>';
                if (data.success && data.equipments) {
                    data.equipments.forEach(equipment => {
                        equipmentNamesSelect.innerHTML += `<option value="${equipment.name}">${equipment.name} (${equipment.equipment_code})</option>`;
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                equipmentNamesSelect.innerHTML = '<option value="">Error loading equipment</option>';
            });
    }

    function closeModal() {
        document.getElementById('checksheetModal').style.display = 'none';
    }

    // Close modal when clicking outside
    document.getElementById('checksheetModal').addEventListener('click', function (e) {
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
    document.getElementById('checksheetForm').addEventListener('submit', function (e) {
        // If fields are empty during edit, use placeholder values
        const fields = ['order_number', 'item_name', 'standar_condition'];
        fields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (!field.value && field.placeholder && field.placeholder !== 'Masukkan urutan item' && field.placeholder !== 'Masukkan nama item yang akan dicek' && field.placeholder !== 'Masukkan kondisi standar yang diharapkan') {
                field.value = field.placeholder;
            }
        });
    });
</script>

<?php $this->load->view('layout/footer'); ?>