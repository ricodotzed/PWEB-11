<?php
session_start();
require_once '../../config/database.php';

$db = new Database();
$conn = $db->getConnection();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Cek apakah pelanggan memiliki transaksi
    $check = $conn->query("SELECT COUNT(*) as total FROM transaksi WHERE id_pelanggan = $id");
    $row = $check->fetch_assoc();
    
    if ($row['total'] > 0) {
        echo "<script>alert('Tidak dapat menghapus pelanggan yang memiliki transaksi!'); window.location='index.php';</script>";
    } else {
        $conn->query("DELETE FROM pelanggan WHERE id_pelanggan = $id");
        echo "<script>alert('Pelanggan berhasil dihapus!'); window.location='index.php';</script>";
    }
} else {
    header("Location: index.php");
}
?>
