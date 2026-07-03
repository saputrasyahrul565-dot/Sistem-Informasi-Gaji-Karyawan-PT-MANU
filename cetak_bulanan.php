<?php
// 1. Tambahkan pelacak error di paling atas agar tidak blank putih jika ada masalah
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

// 2. Ambil parameter periode dari URL dengan aman
$periode_aktif = isset($_GET['periode']) ? mysqli_real_escape_string($koneksi, $_GET['periode']) : 'Mei-2026';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Gaji Periode
        <?php echo $periode_aktif; ?>
    </title>
    <link rel="stylesheet" href="style.css">
</head>

<body onload="window.print()" style="background: #fff; padding: 20px;">

    <div style="text-align: center; margin-bottom: 25px;">
        <h2 style="margin: 0; font-size: 22px;">PT MANU</h2>
        <h3 style="margin: 5px 0; font-size: 18px; letter-spacing: 1px;">LAPORAN PENGGAJIAN BULANAN KARYAWAN</h3>
        <p style="margin: 0; font-size: 14px;">Periode Transaksi: <strong>
                <?php echo $periode_aktif; ?>
            </strong></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIK</th>
                <th>Nama Karyawan</th>
                <th>Pendidikan</th>
                <th>Jenis Kelamin</th>
                <th>Gaji Pokok (Rp)</th>
                <th>Tunjangan Keluarga (Rp)</th>
                <th>Gaji Bersih (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $total_seluruh_gaji = 0;

            // Jalankan query ke SQL View v_laporan_gaji
            $query = mysqli_query($koneksi, "SELECT * FROM v_laporan_gaji WHERE periode='$periode_aktif' ORDER BY nik ASC");

            // Cek jika query gagal atau data kosong
            if (!$query) {
                echo "<tr><td colspan='8' style='text-align:center; color:red; font-weight:bold;'>Error Query: " . mysqli_error($koneksi) . "</td></tr>";
            } elseif (mysqli_num_rows($query) == 0) {
                echo "<tr><td colspan='8' style='text-align:center; color:red;'>Data pada periode $periode_aktif tidak ditemukan.</td></tr>";
            } else {
                while ($row = mysqli_fetch_assoc($query)) {
                    $total_seluruh_gaji += $row['gaji_bersih'];
                    // Ambil inisial jenis kelamin dengan aman
                    $jekel_tampil = (isset($row['jenis_kelamin']) && $row['jenis_kelamin'] == 'LK') ? 'Laki-laki' : 'Perempuan';

                    echo "<tr>
                            <td>$no</td>
                            <td>{$row['nik']}</td>
                            <td>{$row['nama_karyawan']}</td>
                            <td>{$row['pendidikan']}</td>
                            <td>{$jekel_tampil}</td>
                            <td>" . number_format($row['gaji_pokok'], 0, ',', '.') . "</td>
                            <td>" . number_format($row['tunjangan_keluarga'], 0, ',', '.') . "</td>
                            <td><strong>" . number_format($row['gaji_bersih'], 0, ',', '.') . "</strong></td>
                          </tr>";
                    $no++;
                }
            }
            ?>
            <tr>
                <td colspan="7" style="text-align: right; font-weight: bold; padding: 12px;">Total Pengeluaran Gaji
                    Bersih:</td>
                <td style="font-weight: bold; background: #f8f9fa; color: #000; font-size: 14px;">
                    Rp
                    <?php echo number_format($total_seluruh_gaji, 0, ',', '.'); ?>
                </td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top: 50px; float: right; text-align: center; width: 220px;">
        <p>Padang,
            <?php echo date('d/m/Y'); ?>
        </p>
        <p style="margin-bottom: 70px;">Manager HRD</p>
        <p style="border-bottom: 1px solid #000; padding-bottom: 5px;"><strong>SYAHRUL SAPUTRA</strong></p>
    </div>
    <div style="clear: both;"></div>

</body>

</html>