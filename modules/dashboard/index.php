<?php
$pageTitle = 'Dashboard';
require_once '../../config/database.php';
require_once '../../includes/header.php';

$db = new Database();
$conn = $db->getConnection();

// Get statistics
$totalPelanggan = $conn->query("SELECT COUNT(*) as total FROM pelanggan")->fetch_assoc()['total'];
$totalTransaksi = $conn->query("SELECT COUNT(*) as total FROM transaksi")->fetch_assoc()['total'];
$transaksiProses = $conn->query("SELECT COUNT(*) as total FROM transaksi WHERE status = 'Proses'")->fetch_assoc()['total'];
$pendapatanResult = $conn->query("SELECT COALESCE(SUM(total_harga), 0) as total FROM transaksi WHERE DATE(tanggal_masuk) = CURDATE()");
$pendapatanHariIni = $pendapatanResult->fetch_assoc()['total'];

// Get recent transactions
$recentTransactions = $conn->query("
    SELECT t.*, p.nama as nama_pelanggan, l.nama_layanan 
    FROM transaksi t
    JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
    JOIN layanan l ON t.id_layanan = l.id_layanan
    ORDER BY t.created_at DESC
    LIMIT 10
");
?>

<div class="page-header">
    <h1>Dashboard</h1>
    <p>Selamat datang, <?= htmlspecialchars($_SESSION['nama_lengkap']) ?></p>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <h3><?= $totalPelanggan ?></h3>
            <p>Total Pelanggan</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <h3><?= $totalTransaksi ?></h3>
            <p>Total Transaksi</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <h3><?= $transaksiProses ?></h3>
            <p>Dalam Proses</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <h3>Rp <?= number_format($pendapatanHariIni, 0, ',', '.') ?></h3>
            <p>Pendapatan Hari Ini</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        Transaksi Terbaru
    </div>
    <div class="card-body">
        <?php if ($recentTransactions->num_rows > 0): ?>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th>Berat (kg)</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $recentTransactions->fetch_assoc()): ?>
                <tr>
                    <td>#<?= $row['id_transaksi'] ?></td>
                    <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                    <td><?= htmlspecialchars($row['nama_layanan']) ?></td>
                    <td><?= $row['berat'] ?> kg</td>
                    <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                    <td>
                        <?php
                        $badgeClass = 'bg-warning';
                        if ($row['status'] == 'Selesai') $badgeClass = 'bg-success';
                        if ($row['status'] == 'Sudah Diambil') $badgeClass = 'bg-secondary';
                        ?>
                        <span class="badge <?= $badgeClass ?>"><?= $row['status'] ?></span>
                    </td>
                    <td><?= date('d/m/Y', strtotime($row['tanggal_masuk'])) ?></td>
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
