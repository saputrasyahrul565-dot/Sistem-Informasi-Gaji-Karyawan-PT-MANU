<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Transaksi Gaji - Payroll PT MANU</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="sidebar">
        <h3>PT MANU</h3>
        <a href="index.php">Dashboard</a>
        <a href="karyawan.php">Data Karyawan</a>
        <a href="penggajian.php" class="active">Transaksi Gaji</a>
        <a href="laporan.php">Cetak Laporan</a>
        <a href="logout.php" style="color: #ff4d4d; margin-top: 50px;">Logout</a>
    </div>

    <div class="main-content">
        <h2>Transaksi Penggajian Karyawan</h2>

        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] == 'gagal'): ?>
                <div class="alert alert-danger">Karyawan tersebut sudah diberi gaji pada periode ini!</div>
            <?php elseif ($_GET['status'] == 'sukses'): ?>
                <div class="alert alert-success">Transaksi gaji berhasil diproses!</div>
            <?php elseif ($_GET['status'] == 'dihapus'): ?>
                <div class="alert alert-success">Riwayat transaksi berhasil dihapus!</div>
            <?php elseif ($_GET['status'] == 'error'): ?>
                <div class="alert alert-danger">Terjadi kesalahan operasi pada database.</div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="grid">
            <div class="box" style="flex: 1.2;">
                <h3>Input Gaji Baru</h3>
                <form action="proses_gaji.php" method="POST">
                    <label>Periode</label>
                    <input type="text" name="periode" value="Mei-2026" placeholder="Contoh: Mei-2026" required>

                    <label>Pilih Karyawan</label>
                    <select name="nik" id="pilih_karyawan" required>
                        <option value="">-- Pilih Karyawan --</option>
                        <?php
                        $kry = mysqli_query($koneksi, "SELECT * FROM karyawan ORDER BY nama ASC");
                        while ($row_kry = mysqli_fetch_assoc($kry)) {
                            echo "<option value='{$row_kry['nik']}'>{$row_kry['nama']} ({$row_kry['nik']})</option>";
                        }
                        ?>
                    </select>

                    <label>Pendidikan</label>
                    <input type="text" id="tampil_pendidikan" readonly style="background:#e9ecef;">

                    <label>Jenis Kelamin</label>
                    <input type="text" id="tampil_jekel" readonly style="background:#e9ecef;">

                    <label>Gaji Pokok (Rp)</label>
                    <input type="number" name="gaji_pokok" id="gaji_pokok" readonly style="background:#e9ecef;">

                    <label>Tunjangan Keluarga (Rp)</label>
                    <input type="number" name="tunjangan" id="tunjangan" readonly style="background:#e9ecef;">

                    <label>Gaji Bersih (Rp)</label>
                    <input type="number" name="gaji_bersih" id="gaji_bersih" readonly
                        style="background:#e9ecef; font-weight:bold; color:#007bff;">

                    <button type="submit" name="simpan_gaji" class="btn btn-primary"
                        style="width: 100%; font-size:15px; padding:10px;">Simpan Transaksi Gaji</button>
                </form>
            </div>

            <div class="box" style="flex: 1.8;">
                <h3>Daftar Riwayat Gaji</h3>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Periode</th>
                            <th>Nama</th>
                            <th>Gaji Pokok</th>
                            <th>Tunjangan</th>
                            <th>Gaji Bersih</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        // Query menggunakan SQL View sesuai urutan NIK agar terhindar dari error index
                        $query = mysqli_query($koneksi, "SELECT * FROM v_laporan_gaji ORDER BY nik DESC");
                        while ($row = mysqli_fetch_assoc($query)) {
                            echo "<tr>
                                    <td>$no</td>
                                    <td>{$row['periode']}</td>
                                    <td>{$row['nama_karyawan']}</td>
                                    <td>Rp " . number_format($row['gaji_pokok'], 0, ',', '.') . "</td>
                                    <td>Rp " . number_format($row['tunjangan_keluarga'], 0, ',', '.') . "</td>
                                    <td><strong>Rp " . number_format($row['gaji_bersih'], 0, ',', '.') . "</strong></td>
                                    <td>
                                        <a href='proses_gaji.php?hapus={$row['nik']}' class='btn btn-danger' style='padding: 2px 6px; font-size:11px;' onclick='return confirm(\"Hapus transaksi gaji karyawan ini?\")'>Hapus</a>
                                    </td>
                                  </tr>";
                            $no++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('pilih_karyawan').addEventListener('change', function () {
            const nik = this.value;
            if (nik === "") {
                clearForm();
                return;
            }

            fetch('get_karyawan.php?nik=' + nik)
                .then(response => response.json())
                .then(data => {
                    if (data) {
                        document.getElementById('tampil_pendidikan').value = data.pendidikan;
                        document.getElementById('tampil_jekel').value = data.jekel === 'LK' ? 'Laki-laki' : 'Perempuan';

                        const gapok = parseInt(data.gaji_pokok);
                        document.getElementById('gaji_pokok').value = gapok;

                        let tunjangan = 0;
                        if (data.jekel === 'LK') {
                            tunjangan = 0.20 * gapok; // Laki-laki 20%
                        } else if (data.jekel === 'PR') {
                            tunjangan = 0.10 * gapok; // Perempuan 10%
                        }
                        document.getElementById('tunjangan').value = tunjangan;

                        const gajiBersih = gapok + tunjangan;
                        document.getElementById('gaji_bersih').value = gajiBersih;
                    }
                });
        });

        function clearForm() {
            document.getElementById('tampil_pendidikan').value = "";
            document.getElementById('tampil_jekel').value = "";
            document.getElementById('gaji_pokok').value = "";
            document.getElementById('tunjangan').value = "";
            document.getElementById('gaji_bersih').value = "";
        }
    </script>
</body>

</html>