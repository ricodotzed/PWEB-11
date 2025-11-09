<?php
$pageTitle = 'Data Transaksi';
require_once '../../config/database.php';
require_once '../../includes/header.php';

$db = new Database();
$conn = $db->getConnection();

$result = $conn->query("
    SELECT t.*, p.nama as nama_pelanggan, l.nama_layanan 
    FROM transaksi t
    JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
    JOIN layanan l ON t.id_layanan = l.id_layanan
    ORDER BY t.created_at DESC
");
?>

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Data Transaksi</h1>
        <p>Kelola transaksi laundry</p>
    </div>
    <a href="tambah.php" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Transaksi Baru
    </a>
</div>

<div class="card">
    <div class="card-header">
        Daftar Transaksi
    </div>
    <div class="card-body">
        <?php if ($result->num_rows > 0): ?>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th>Berat</th>
                    <th>Total</th>
                    <th>Tanggal Masuk</th>
                    <th>Tanggal Selesai</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>#<?= $row['id_transaksi'] ?></td>
                    <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                    <td><?= htmlspecialchars($row['nama_layanan']) ?></td>
                    <td><?= $row['berat'] ?> kg</td>
                    <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                    <td><?= date('d/m/Y', strtotime($row['tanggal_masuk'])) ?></td>
                    <td><?= date('d/m/Y', strtotime($row['tanggal_selesai'])) ?></td>
                    <td>
                        <?php
                        $badgeClass = 'bg-warning';
                        if ($row['status'] == 'Selesai') $badgeClass = 'bg-success';
                        if ($row['status'] == 'Sudah Diambil') $badgeClass = 'bg-secondary';
                        ?>
                        <span class="badge <?= $badgeClass ?>"><?= $row['status'] ?></span>
                    </td>
                    <td>
                        <a href="cetak_nota.php?id=<?= $row['id_transaksi'] ?>" class="btn btn-sm btn-outline-primary" target="_blank">
                            <i class="bi bi-printer"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <div class="alert alert-info">Belum ada transaksi</div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
