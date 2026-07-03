<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

// Fitur Filter Periode (Default: Mei-2026 sesuai studi kasus)
$periode_aktif = isset($_GET['periode']) ? mysqli_real_escape_string($koneksi, $_GET['periode']) : 'Mei-2026';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan - Payroll PT MANU</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="sidebar">
        <h3>PT MANU</h3>
        <a href="index.php">Dashboard</a>
        <a href="karyawan.php">Data Karyawan</a>
        <a href="penggajian.php">Transaksi Gaji</a>
        <a href="laporan.php" class="active">Cetak Laporan</a>
        <a href="logout.php" style="color: #ff4d4d; margin-top: 50px;">Logout</a>
    </div>

    <div class="main-content">
        <h2>Cetak Laporan & Slip Gaji</h2>

        <div class="box filter-box">
            <form action="" method="GET">
                <label>Pilih Periode Laporan: </label>
                <input type="text" name="periode" value="<?php echo $periode_aktif; ?>" placeholder="Contoh: Mei-2026"
                    style="width: auto; display: inline-block; margin-right: 10px;">
                <button type="submit" class="btn btn-primary">Filter Data</button>

                <a href="cetak_bulanan.php?periode=<?php echo $periode_aktif; ?>" target="_blank"
                    class="btn btn-success" style="float: right;">🖨️ Cetak Laporan Bulanan</a>
            </form>
        </div>

        <div class="box">
            <div style="text-align: center; margin-bottom: 20px;">
                <h3 style="margin: 0; font-size: 20px;">PT MANU</h3>
                <h4 style="margin: 5px 0; font-size: 16px; letter-spacing: 1px;">PREVIEW LAPORAN GAJI KARYAWAN</h4>
                <p style="margin: 0; font-size: 14px;">Periode: <?php echo $periode_aktif; ?></p>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Pendidikan</th>
                        <th>Jekel</th>
                        <th>GP (Rp)</th>
                        <th>TK (Rp)</th>
                        <th>GB (Rp)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $total_seluruh_gaji = 0;

                    $query = mysqli_query($koneksi, "SELECT * FROM v_laporan_gaji WHERE periode='$periode_aktif' ORDER BY nik ASC");

                    if (mysqli_num_rows($query) == 0) {
                        echo "<tr><td colspan='9' style='text-align:center; color:red;'>Data pada periode $periode_aktif masih kosong.</td></tr>";
                    } else {
                        while ($row = mysqli_fetch_assoc($query)) {
                            $total_seluruh_gaji += $row['gaji_bersih'];
                            echo "<tr>
                                    <td>$no</td>
                                    <td>{$row['nik']}</td>
                                    <td>{$row['nama_karyawan']}</td>
                                    <td>{$row['pendidikan']}</td>
                                    <td>{$row['jenis_kelamin']}</td>
                                    <td>" . number_format($row['gaji_pokok'], 0, ',', '.') . "</td>
                                    <td>" . number_format($row['tunjangan_keluarga'], 0, ',', '.') . "</td>
                                    <td><strong>" . number_format($row['gaji_bersih'], 0, ',', '.') . "</strong></td>
                                    <td>
                                        <a href='cetak_slip.php?nik={$row['nik']}&periode={$row['periode']}' target='_blank' class='btn btn-info' style='padding: 2px 6px; font-size:11px;'>🎫 Slip Gaji</a>
                                    </td>
                                  </tr>";
                            $no++;
                        }
                    }
                    ?>
                    <tr>
                        <td colspan="7" style="text-align: right; font-weight: bold;">Total Gaji Bersih:</td>
                        <td colspan="2"
                            style="font-weight: bold; background: #e8ecef; color: #007bff; font-size: 15px;">
                            Rp <?php echo number_format($total_seluruh_gaji, 0, ',', '.'); ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>