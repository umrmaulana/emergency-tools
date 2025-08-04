<?php $this->load->view('layout/header', compact('title', 'username', 'profile_photo', 'level')); ?>
<div class="content">
    <h2>Manajemen User</h2>
    <button onclick="showAddModal()" style="margin-bottom:15px;">Tambah User</button>
    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>NPK</th>
                <th>Username</th>
                <th>Level</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $user->id ?></td>
                    <td><?= htmlspecialchars($user->npk) ?></td>
                    <td><?= htmlspecialchars($user->username) ?></td>
                    <td><?= htmlspecialchars($user->level) ?></td>
                    <td>
                        <button
                            onclick="showEditModal(<?= $user->id ?>, '<?= addslashes($user->npk) ?>', '<?= addslashes($user->username) ?>', '<?= addslashes($user->level) ?>')">Edit</button>
                        <a href="<?= site_url('user-management/delete/' . $user->id) ?>"
                            onclick="return confirm('Hapus user ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal Add/Edit -->
<div id="userModal"
    style="display:none; position:fixed; left:0; top:0; width:100vw; height:100vh; background:rgba(0,0,0,0.3); align-items:center; justify-content:center;">
    <div style="background:#fff;padding:30px;min-width:320px;position:relative;">
        <h3 id="modalTitle">Tambah User</h3>
        <form id="userForm" method="post" action="<?= site_url('user-management/save') ?>">
            <input type="hidden" name="id" id="user_id">
            <div>
                <label>NPK:</label><br>
                <input type="text" name="npk" id="user_npk" required>
            </div>
            <div>
                <label>Username:</label><br>
                <input type="text" name="username" id="user_username" required>
            </div>
            <div>
                <label>Password:</label><br>
                <input type="password" name="password" id="user_password" autocomplete="new-password">
                <small id="passwordNote"></small>
            </div>
            <div>
                <label>Level:</label><br>
                <select name="level" id="user_level" required>
                    <option value="">Pilih Level</option>
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                </select>
            </div>
            <br>
            <button type="submit">Simpan</button>
            <button type="button" onclick="closeModal()">Batal</button>
        </form>
    </div>
</div>

<script>
    function showAddModal() {
        document.getElementById('modalTitle').innerText = 'Tambah User';
        document.getElementById('userForm').reset();
        document.getElementById('user_id').value = '';
        document.getElementById('user_password').required = true;
        document.getElementById('passwordNote').innerText = '';
        document.getElementById('userModal').style.display = 'flex';
    }
    function showEditModal(id, npk, username, level) {
        document.getElementById('modalTitle').innerText = 'Edit User';
        document.getElementById('user_id').value = id;
        document.getElementById('user_npk').value = npk;
        document.getElementById('user_username').value = username;
        document.getElementById('user_level').value = level;
        document.getElementById('user_password').required = false;
        document.getElementById('user_password').value = '';
        document.getElementById('passwordNote').innerText = 'Kosongkan jika tidak ingin mengubah password';
        document.getElementById('userModal').style.display = 'flex';
    }
    function closeModal() {
        document.getElementById('userModal').style.display = 'none';
    }
</script>
<?php $this->load->view('layout/footer'); ?>