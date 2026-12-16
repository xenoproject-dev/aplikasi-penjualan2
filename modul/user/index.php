
<?php
$pesan = "";

if (isset($_POST['simpan'])) {
    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = md5($_POST['password']);
    $role = $_POST['role'];

    $stmt = $koneksi->prepare(
        "INSERT INTO user (nama, username, password, role)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param("ssss", $nama, $username, $password, $role);

    if ($stmt->execute()) {
        echo "<script>
            alert('Pengguna berhasil ditambahkan!');
            window.location='?page=pengguna';
        </script>";
        exit;
    } else {
        $pesan = "Gagal menambahkan pengguna!";
    }

    $stmt->close();
}

if (isset($_GET['aksi']) && $_GET['aksi'] === 'tambah'):
?>

<div class="container-fluid">
    <h4 class="mb-3">Tambah Pengguna</h4>

    <?php if ($pesan): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select" required>
                <option value="Admin">Admin</option>
                <option value="Petugas">Petugas</option>
            </select>
        </div>

        <button type="submit" name="simpan"
                class="btn btn-primary">Simpan</button>

        <a href="?page=pengguna"
           class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php else: ?>

<?php
$query = $koneksi->query(
    "SELECT id_user, nama, username, role FROM user"
);
?>

<div class="container-fluid">
    <h4 class="mb-3">Data Pengguna</h4>

    <a href="?page=pengguna&aksi=tambah"
       class="btn btn-primary mb-3">
        Tambah Pengguna
    </a>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; ?>
                <?php while ($row = $query->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                    <td><?= htmlspecialchars($row['role']) ?></td>
                    <td>
                        <a href="?page=pengguna&aksi=edit&id=<?= $row['id_user'] ?>"
                           class="btn btn-warning btn-sm">Edit</a>
                        <a href="?page=pengguna&aksi=hapus&id=<?= $row['id_user'] ?>"
                           class="btn btn-danger btn-sm">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php endif; ?>
