<?php
$pageTitle = 'Laporan';
require_once '../../config/database.php';
require_once '../../includes/header.php';

$db = new Database();
$conn = $db->getConnection();

$tanggal_dari = isset($_GET['tanggal_dari']) ? $_GET['tanggal_dari'] : date('Y-m-01');
$tanggal_sampai = isset($_GET['tanggal_sampai']) ? $_GET['tanggal_sampai'] : date('Y-m-d');

$where = "WHERE DATE(tanggal_masuk) BETWEEN '$tanggal_dari' AND '$tanggal_sampai'";

$totalPendapatan = $conn->query("SELECT COALESCE(SUM(total_harga), 0) as total FROM transaksi $where")->fetch_assoc()['total'];
$totalTransaksi = $conn->query("SELECT COUNT(*) as total FROM transaksi $where")->fetch_assoc()['total'];
?>

<div class="page-header">
    <h1>Laporan Keuangan</h1>
    <p>Laporan pendapatan dan transaksi</p>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Tanggal Dari</label>
                <input type="date" name="tanggal_dari" class="form-control" value="<?= $tanggal_dari ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal Sampai</label>
                <input type="date" name="tanggal_sampai" class="form-control" value="<?= $tanggal_sampai ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary d-block w-100">Tampilkan</button>
            </div>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="stat-card">
            <h3>Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></h3>
            <p>Total Pendapatan</p>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card">
            <h3><?= $totalTransaksi ?></h3>
            <p>Total Transaksi</p>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
