<?php $this->load->view('layout/header', compact('title', 'username', 'profile_photo', 'level')); ?>

<!-- DataTables CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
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

    .badge-success {
        background: #28a745;
        color: white;
    }

    .badge-danger {
        background: #dc3545;
        color: white;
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
    }

    .form-control:focus {
        border-color: #80bdff;
        outline: 0;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    #equipmentTypesTable th {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        font-weight: 600;
        text-align: center;
        border: none;
    }

    #equipmentTypesTable td {
        vertical-align: middle;
        border-color: #e9ecef;
    }

    .alert {
        padding: 12px 16px;
        margin-bottom: 20px;
        border: 1px solid transparent;
        border-radius: 4px;
    }

    .alert-success {
        color: #155724;
        background-color: #d4edda;
        border-color: #c3e6cb;
    }

    .alert-danger {
        color: #721c24;
        background-color: #f8d7da;
        border-color: #f5c6cb;
    }
</style>

<div class="content">
    <!-- Flash Messages -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i> <?= $this->session->flashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-layer-group"></i> Master Equipment Types</h2>
            <p style="margin: 5px 0 0 0; opacity: 0.9;">Kelola jenis-jenis equipment emergency</p>
        </div>
        <div class="card-body">
            <div
                style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
                <div>
                    <button onclick="showAddModal()" class="btn btn-success">
                        <i class="fas fa-plus"></i> Tambah Equipment Type
                    </button>
                    <a href="<?= site_url('master-equipment') ?>" class="btn btn-info">
                        <i class="fas fa-tools"></i> Kelola Equipment Items
                    </a>
                </div>
                <div>
                    <a href="<?= site_url('master-equipment-types/export-csv') ?>" class="btn btn-secondary">
                        <i class="fas fa-file-csv"></i> Export CSV
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table id="equipmentTypesTable" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Code</th>
                            <th>Equipment Type Name</th>
                            <th>Description</th>
                            <th>Prefix Code</th>
                            <th>Status</th>
                            <th>Equipment Count</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($equipment_types)): ?>
                            <?php foreach ($equipment_types as $index => $type): ?>
                                <tr>
                                    <td class="text-center"><?= $index + 1 ?></td>
                                    <td><strong><?= htmlspecialchars($type->equipment_type_code) ?></strong></td>
                                    <td><?= htmlspecialchars($type->equipment_type_name) ?></td>
                                    <td><?= htmlspecialchars($type->description) ?></td>
                                    <td><span class="badge badge-info"><?= htmlspecialchars($type->prefix_code) ?></span></td>
                                    <td class="text-center">
                                        <?php if ($type->is_active): ?>
                                            <span class="badge badge-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-primary">0</span> <!-- Will be updated via AJAX -->
                                    </td>
                                    <td class="text-center">
                                        <button onclick="showEditModal(<?= $type->id ?>)" class="btn btn-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="<?= site_url('master-equipment-types/toggle-status/' . $type->id) ?>"
                                            onclick="return confirm('Apakah Anda yakin ingin mengubah status?')"
                                            class="btn <?= $type->is_active ? 'btn-warning' : 'btn-success' ?>"
                                            title="<?= $type->is_active ? 'Nonaktifkan' : 'Aktifkan' ?>">
                                            <i class="fas fa-<?= $type->is_active ? 'eye-slash' : 'eye' ?>"></i>
                                        </a>
                                        <a href="<?= site_url('master-equipment-types/delete/' . $type->id) ?>"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus equipment type ini? Pastikan tidak ada equipment yang menggunakan type ini.')"
                                            class="btn btn-danger" title="Hapus">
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

<!-- Modal Add/Edit Equipment Type -->
<div id="equipmentTypeModal" class="modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle"><i class="fas fa-plus"></i> Tambah Equipment Type</h3>
            </div>
            <form id="equipmentTypeForm" method="post" action="<?= site_url('master-equipment-types/save') ?>">
                <div class="modal-body">
                    <input type="hidden" name="id" id="equipment_type_id">

                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-code"></i> Equipment Type Code:</label>
                        <input type="text" name="equipment_type_code" id="equipment_type_code" required
                            class="form-control" placeholder="Contoh: APAR, HYDRANT, dll"
                            style="text-transform: uppercase;">
                        <small style="color:#666; margin-top: 5px; display: block;">Code unik untuk jenis equipment
                            (huruf besar)</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-tag"></i> Equipment Type Name:</label>
                        <input type="text" name="equipment_type_name" id="equipment_type_name" required
                            class="form-control" placeholder="Contoh: Alat Pemadam Api Ringan">
                    </div>

                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-align-left"></i> Description:</label>
                        <textarea name="description" id="description" class="form-control" rows="3"
                            placeholder="Deskripsi detail equipment type"></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-hashtag"></i> Prefix Code:</label>
                        <input type="text" name="prefix_code" id="prefix_code" required class="form-control"
                            placeholder="Prefix untuk generate kode equipment">
                        <small style="color:#666; margin-top: 5px; display: block;">Prefix yang akan digunakan untuk
                            generate kode equipment (contoh: APAR001, HYD001)</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-toggle-on"></i> Status:</label>
                        <select name="is_active" id="is_active" class="form-control">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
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

<script>
    $(document).ready(function () {
        // Initialize DataTable
        $('#equipmentTypesTable').DataTable({
            pageLength: 10,
            order: [[1, 'asc']], // Sort by Code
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
                { "orderable": false, "targets": [6, 7] }, // Equipment Count and Actions not sortable
                { "searchable": false, "targets": [0, 6, 7] } // No, Equipment Count and Actions not searchable
            ]
        });

        // Auto uppercase equipment type code
        $('#equipment_type_code').on('input', function () {
            this.value = this.value.toUpperCase();
            // Auto fill prefix code if empty
            if (!$('#prefix_code').val()) {
                $('#prefix_code').val(this.value);
            }
        });
    });

    function showAddModal() {
        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus"></i> Tambah Equipment Type';
        document.getElementById('equipmentTypeForm').reset();
        document.getElementById('equipment_type_id').value = '';
        document.getElementById('equipmentTypeModal').style.display = 'block';
    }

    function showEditModal(id) {
        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Edit Equipment Type';

        // Fetch equipment type data
        fetch('<?= site_url('master-equipment-types/get/') ?>' + id)
            .then(response => response.json())
            .then(data => {
                document.getElementById('equipment_type_id').value = data.id || '';
                document.getElementById('equipment_type_code').value = data.equipment_type_code || '';
                document.getElementById('equipment_type_name').value = data.equipment_type_name || '';
                document.getElementById('description').value = data.description || '';
                document.getElementById('prefix_code').value = data.prefix_code || '';
                document.getElementById('is_active').value = data.is_active || '1';

                document.getElementById('equipmentTypeModal').style.display = 'block';
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Gagal mengambil data equipment type');
            });
    }

    function closeModal() {
        document.getElementById('equipmentTypeModal').style.display = 'none';
    }

    // Close modal when clicking outside
    document.getElementById('equipmentTypeModal').addEventListener('click', function (e) {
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

    // Auto hide flash messages
    setTimeout(function () {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);
</script>

<?php $this->load->view('layout/footer'); ?>