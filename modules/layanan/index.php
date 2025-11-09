<?php
$pageTitle = 'Data Layanan';
require_once '../../config/database.php';
require_once '../../includes/header.php';

$db = new Database();
$conn = $db->getConnection();

$result = $conn->query("SELECT * FROM layanan ORDER BY id_layanan");
?>

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Data Layanan</h1>
        <p>Kelola jenis layanan laundry</p>
    </div>
</div>

<div class="card">
    <div class="card-header">
        Daftar Layanan
    </div>
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Layanan</th>
                    <th>Harga per KG</th>
                    <th>Durasi (Hari)</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id_layanan'] ?></td>
                        <td><?= htmlspecialchars($row['nama_layanan']) ?></td>
                        <td>Rp <?= number_format($row['harga_per_kg'], 0, ',', '.') ?></td>
                        <td><?= $row['durasi_hari'] ?> hari</td>
                        <td><?= htmlspecialchars($row['deskripsi']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">Belum ada data layanan</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
