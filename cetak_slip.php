<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

$nik = mysqli_real_escape_string($koneksi, $_GET['nik']);
$periode = mysqli_real_escape_string($koneksi, $_GET['periode']);

// Ambil data spesifik karyawan dari View v_laporan_gaji
$query = mysqli_query($koneksi, "SELECT * FROM v_laporan_gaji WHERE nik='$nik' AND periode='$periode'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data transaksi tidak ditemukan!");
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Slip Gaji - <?php echo $data['nama_karyawan']; ?></title>
    <style>
        body {
            font-family: monospace;
            padding: 20px;
            color: #000;
        }

        .slip-box {
            border: 2px dashed #000;
            padding: 20px;
            width: 500px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            border-bottom: 1px solid #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border: none;
        }

        td {
            padding: 5px 0;
        }

        .total {
            font-weight: bold;
            font-size: 16px;
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
            padding: 8px 0;
        }
    </style>
</head>

<body onload="window.print()">
    <div class="slip-box">
        <div class="header">
            <h3 style="margin: 0;">PT MANU</h3>
            <p style="margin: 5px 0 0 0; font-size: 13px;">SLIP GAJI KARYAWAN RESMI</p>
            <p style="margin: 2px 0 0 0; font-size: 12px;">Periode: <?php echo $data['periode']; ?></p>
        </div>

        <table>
            <tr>
                <td style="width: 140px;">NIK</td>
                <td>: <?php echo $data['nik']; ?></td>
            </tr>
            <tr>
                <td>Nama Karyawan</td>
                <td>: <?php echo $data['nama_karyawan']; ?></td>
            </tr>
            <tr>
                <td>Pendidikan</td>
                <td>: <?php echo $data['pendidikan']; ?></td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>: <?php echo $data['jenis_kelamin'] == 'LK' ? 'Laki-laki' : 'Perempuan'; ?></td>
            </tr>
            <tr>
                <td colspan="2">&nbsp;</td>
            </tr>
            <tr>
                <td>Gaji Pokok</td>
                <td>: Rp <?php echo number_format($data['gaji_pokok'], 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td>Tunjangan Keluarga</td>
                <td>: Rp <?php echo number_format($data['tunjangan_keluarga'], 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td colspan="2">&nbsp;</td>
            </tr>
            <tr class="total">
                <td>GAJI BERSIH (GB)</td>
                <td>: Rp <?php echo number_format($data['gaji_bersih'], 0, ',', '.'); ?></td>
            </tr>
        </table>

        <div style="margin-top: 30px; text-align: right;">
            <p style="font-size: 12px;">Penerima,</p>
            <p style="margin-top: 40px;">( _________________ )</p>
        </div>
    </div>

</body>

</html>