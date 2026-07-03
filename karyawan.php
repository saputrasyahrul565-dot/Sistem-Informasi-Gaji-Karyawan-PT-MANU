<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

// Menyiapkan data untuk fitur Edit jika tombol edit di tabel diklik
$edit_mode = false;
$nik_edit = $nama_edit = $pendidikan_edit = $jekel_edit = "";

if (isset($_GET['edit'])) {
    $edit_mode = true;
    $nik_get = mysqli_real_escape_string($koneksi, $_GET['edit']);
    $q_edit = mysqli_query($koneksi, "SELECT * FROM karyawan WHERE nik='$nik_get'");
    if (mysqli_num_rows($q_edit) > 0) {
        $d_edit = mysqli_fetch_assoc($q_edit);
        $nik_edit = $d_edit['nik'];
        $nama_edit = $d_edit['nama'];
        $pendidikan_edit = $d_edit['pendidikan'];
        $jekel_edit = $d_edit['jekel'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Karyawan - Payroll PT MANU</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="sidebar">
        <h3>PT MANU</h3>
        <a href="index.php">Dashboard</a>
        <a href="karyawan.php" class="active">Data Karyawan</a>
        <a href="penggajian.php">Transaksi Gaji</a>
        <a href="laporan.php">Cetak Laporan</a>
        <a href="logout.php" style="color: #ff4d4d; margin-top: 50px;">Logout</a>
    </div>

    <div class="main-content">
        <h2>Manajemen Data Karyawan</h2>

        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] == 'sukses'): ?>
                <div class="alert alert-success">Data karyawan berhasil ditambahkan!</div>
            <?php elseif ($_GET['status'] == 'diubah'): ?>
                <div class="alert alert-success">Data karyawan berhasil diperbarui!</div>
            <?php elseif ($_GET['status'] == 'dihapus'): ?>
                <div class="alert alert-success">Data karyawan berhasil dihapus!</div>
            <?php elseif ($_GET['status'] == 'gagal'): ?>
                <div class="alert alert-danger">Terjadi kesalahan operasi data. Periksa database kamu.</div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="grid">
            <div class="box" style="flex: 1;">
                <h3><?php echo $edit_mode ? 'Edit Data Karyawan' : 'Input Karyawan Baru'; ?></h3>
                <form action="proses_karyawan.php" method="POST">
                    <label>NIK Karyawan</label>
                    <input type="text" name="nik" value="<?php echo $nik_edit; ?>" <?php echo $edit_mode ? 'readonly style="background:#e9ecef;"' : 'required'; ?> placeholder="Contoh: 20011">

                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" value="<?php echo $nama_edit; ?>" required
                        placeholder="Nama Karyawan">

                    <label>Pendidikan Terakhir</label>
                    <select name="pendidikan" required>
                        <option value="">-- Pilih Pendidikan --</option>
                        <option value="SLTP" <?php echo ($pendidikan_edit == 'SLTP') ? 'selected' : ''; ?>>SLTP</option>
                        <option value="SLTA" <?php echo ($pendidikan_edit == 'SLTA') ? 'selected' : ''; ?>>SLTA</option>
                        <option value="S1" <?php echo ($pendidikan_edit == 'S1') ? 'selected' : ''; ?>>S1</option>
                    </select>

                    <label>Jenis Kelamin</label>
                    <select name="jekel" required>
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="LK" <?php echo ($jekel_edit == 'LK') ? 'selected' : ''; ?>>Laki-laki (LK)</option>
                        <option value="PR" <?php echo ($jekel_edit == 'PR') ? 'selected' : ''; ?>>Perempuan (PR)</option>
                    </select>

                    <?php if ($edit_mode): ?>
                        <button type="submit" name="ubah" class="btn btn-success" style="width: 100%; padding: 8px;">Simpan
                            Perubahan</button>
                        <a href="karyawan.php" class="btn btn-danger"
                            style="width: 100%; padding: 8px; text-align: center; margin-top: 5px; box-sizing: border-box;">Batal</a>
                    <?php else: ?>
                        <button type="submit" name="simpan" class="btn btn-primary"
                            style="width: 100%; padding: 8px;">Simpan Karyawan</button>
                    <?php endif; ?>
                </form>
            </div>

            <div class="box" style="flex: 2;">
                <h3>Daftar Karyawan</h3>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>Pendidikan</th>
                            <th>Jekel</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $query = mysqli_query($koneksi, "SELECT * FROM karyawan ORDER BY nik ASC");
                        while ($row = mysqli_fetch_assoc($query)) {
                            echo "<tr>
                                    <td>$no</td>
                                    <td>{$row['nik']}</td>
                                    <td>{$row['nama']}</td>
                                    <td>{$row['pendidikan']}</td>
                                    <td>{$row['jekel']}</td>
                                    <td>
                                        <a href='karyawan.php?edit={$row['nik']}' class='btn btn-info' style='padding: 2px 6px; font-size:11px;'>Edit</a>
                                        <a href='proses_karyawan.php?hapus={$row['nik']}' class='btn btn-danger' style='padding: 2px 6px; font-size:11px;' onclick='return confirm(\"Hapus data karyawan ini?\")'>Hapus</a>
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

</body>

</html>