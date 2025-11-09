<?php
$pageTitle = 'Transaksi Baru';
require_once '../../config/database.php';
require_once '../../includes/header.php';

$db = new Database();
$conn = $db->getConnection();

$pelanggan = $conn->query("SELECT * FROM pelanggan ORDER BY nama");
$layanan = $conn->query("SELECT * FROM layanan ORDER BY nama_layanan");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pelanggan = $_POST['id_pelanggan'];
    $id_layanan = $_POST['id_layanan'];
    $berat = $_POST['berat'];
    $tanggal_masuk = $_POST['tanggal_masuk'];
    $catatan = $_POST['catatan'];
    
    // Get harga per kg and durasi
    $layananData = $conn->query("SELECT harga_per_kg, durasi_hari FROM layanan WHERE id_layanan = $id_layanan")->fetch_assoc();
    $total_harga = $berat * $layananData['harga_per_kg'];
    
    // Calculate tanggal_selesai
    $tanggal_selesai = date('Y-m-d', strtotime($tanggal_masuk . ' + ' . $layananData['durasi_hari'] . ' days'));
    
    $stmt = $conn->prepare("INSERT INTO transaksi (id_pelanggan, id_layanan, tanggal_masuk, tanggal_selesai, berat, total_harga, catatan) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissdds", $id_pelanggan, $id_layanan, $tanggal_masuk, $tanggal_selesai, $berat, $total_harga, $catatan);
    
    if ($stmt->execute()) {
        $id_transaksi = $conn->insert_id;
        echo "<script>alert('Transaksi berhasil!'); window.location='cetak_nota.php?id=$id_transaksi';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan transaksi!');</script>";
    }
}
?>

<div class="page-header">
    <h1>Transaksi Baru</h1>
    <p>Tambahkan transaksi laundry baru</p>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" id="formTransaksi">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="id_pelanggan" class="form-label">Pelanggan</label>
                        <select class="form-select" id="id_pelanggan" name="id_pelanggan" required>
                            <option value="">Pilih Pelanggan</option>
                            <?php while ($p = $pelanggan->fetch_assoc()): ?>
                            <option value="<?= $p['id_pelanggan'] ?>"><?= htmlspecialchars($p['nama']) ?> - <?= htmlspecialchars($p['no_hp']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="id_layanan" class="form-label">Jenis Layanan</label>
                        <select class="form-select" id="id_layanan" name="id_layanan" required>
                            <option value="">Pilih Layanan</option>
                            <?php while ($l = $layanan->fetch_assoc()): ?>
                            <option value="<?= $l['id_layanan'] ?>" data-harga="<?= $l['harga_per_kg'] ?>" data-durasi="<?= $l['durasi_hari'] ?>">
                                <?= htmlspecialchars($l['nama_layanan']) ?> - Rp <?= number_format($l['harga_per_kg'], 0, ',', '.') ?>/kg
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="berat" class="form-label">Berat (kg)</label>
                        <input type="number" step="0.1" class="form-control" id="berat" name="berat" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
                        <input type="date" class="form-control" id="tanggal_masuk" name="tanggal_masuk" value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="catatan" class="form-label">Catatan</label>
                <textarea class="form-control" id="catatan" name="catatan" rows="3"></textarea>
            </div>
            
            <div class="mb-3">
                <div class="alert alert-info">
                    <strong>Estimasi Total: <span id="totalHarga">Rp 0</span></strong>
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan & Cetak Nota</button>
                <a href="index.php" class="btn btn-outline-primary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('berat').addEventListener('input', hitungTotal);
document.getElementById('id_layanan').addEventListener('change', hitungTotal);

function hitungTotal() {
    const berat = parseFloat(document.getElementById('berat').value) || 0;
    const layanan = document.getElementById('id_layanan');
    const harga = parseFloat(layanan.options[layanan.selectedIndex]?.dataset.harga) || 0;
    const total = berat * harga;
    document.getElementById('totalHarga').textContent = 'Rp ' + total.toLocaleString('id-ID');
}
</script>

<?php require_once '../../includes/footer.php'; ?>
