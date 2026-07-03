<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

// --- PROSES SIMPAN TRANSAKSI GAJI ---
if (isset($_POST['simpan_gaji'])) {
    $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $periode = mysqli_real_escape_string($koneksi, $_POST['periode']);
    $gaji_pokok_trans = mysqli_real_escape_string($koneksi, $_POST['gaji_pokok']);
    $tunjangan_keluarga = mysqli_real_escape_string($koneksi, $_POST['tunjangan']);
    $gaji_bersih = mysqli_real_escape_string($koneksi, $_POST['gaji_bersih']);

    // Cek apakah karyawan sudah digaji pada periode yang sama
    $cek = mysqli_query($koneksi, "SELECT * FROM penggajian WHERE nik='$nik' AND periode='$periode'");
    if (mysqli_num_rows($cek) > 0) {
        header("Location: penggajian.php?status=gagal");
    } else {
        $insert = mysqli_query($koneksi, "INSERT INTO penggajian (nik, periode, gaji_pokok_trans, tunjangan_keluarga, gaji_bersih) 
                  VALUES ('$nik', '$periode', '$gaji_pokok_trans', '$tunjangan_keluarga', '$gaji_bersih')");
        if ($insert) {
            header("Location: penggajian.php?status=sukses");
        } else {
            header("Location: penggajian.php?status=error");
        }
    }
    exit;
}

// --- PROSES HAPUS TRANSAKSI GAJI ---
if (isset($_GET['hapus'])) {
    $nik_hapus = mysqli_real_escape_string($koneksi, $_GET['hapus']);

    $delete = mysqli_query($koneksi, "DELETE FROM penggajian WHERE nik='$nik_hapus'");
    if ($delete) {
        header("Location: penggajian.php?status=dihapus");
    } else {
        header("Location: penggajian.php?status=error");
    }
    exit;
}
?>