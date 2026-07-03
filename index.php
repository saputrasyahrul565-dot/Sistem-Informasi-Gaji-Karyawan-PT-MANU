<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

$query_karyawan = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM karyawan");
$data_karyawan = mysqli_fetch_assoc($query_karyawan);

$query_gaji = mysqli_query($koneksi, "SELECT SUM(gaji_bersih) AS total_pengeluaran FROM penggajian");
$data_gaji = mysqli_fetch_assoc($query_gaji);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard - Payroll PT MANU</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="sidebar">
        <h3>PT MANU</h3>
        <a href="index.php" class="active">Dashboard</a>
        <a href="karyawan.php">Data Karyawan</a>
        <a href="penggajian.php">Transaksi Gaji</a>
        <a href="laporan.php">Cetak Laporan</a>
        <a href="logout.php" style="color: #ff4d4d; margin-top: 50px;">Logout</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h2>Selamat Datang, <?php echo $_SESSION['nama_user']; ?>!</h2>
        </div>

        <div class="card-container">
            <div class="card" style="border-left: 5px solid #007bff;">
                <h3>Total Karyawan</h3>
                <p><?php echo $data_karyawan['total']; ?> Orang</p>
            </div>
            <div class="card" style="border-left: 5px solid #28a745;">
                <h3>Total Pengeluaran Gaji</h3>
                <p>Rp <?php echo number_format($data_gaji['total_pengeluaran'] ?? 0, 0, ',', '.'); ?></p>
            </div>
        </div>
    </div>

</body>

</html>