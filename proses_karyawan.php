<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

// --- PROSES TAMBAH KARYAWAN ---
if (isset($_POST['simpan'])) {
    $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $pendidikan = mysqli_real_escape_string($koneksi, $_POST['pendidikan']);
    $jekel = mysqli_real_escape_string($koneksi, $_POST['jekel']);

    $insert = mysqli_query($koneksi, "INSERT INTO karyawan (nik, nama, pendidikan, jekel) VALUES ('$nik', '$nama', '$pendidikan', '$jekel')");

    if ($insert) {
        header("Location: karyawan.php?status=sukses");
    } else {
        header("Location: karyawan.php?status=gagal");
    }
    exit;
}

// --- PROSES EDIT KARYAWAN ---
if (isset($_POST['ubah'])) {
    $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $pendidikan = mysqli_real_escape_string($koneksi, $_POST['pendidikan']);
    $jekel = mysqli_real_escape_string($koneksi, $_POST['jekel']);

    $update = mysqli_query($koneksi, "UPDATE karyawan SET nama='$nama', pendidikan='$pendidikan', jekel='$jekel' WHERE nik='$nik'");

    if ($update) {
        header("Location: karyawan.php?status=diubah");
    } else {
        header("Location: karyawan.php?status=gagal");
    }
    exit;
}

// --- PROSES HAPUS KARYAWAN ---
if (isset($_GET['hapus'])) {
    $nik = mysqli_real_escape_string($koneksi, $_GET['hapus']);

    $delete = mysqli_query($koneksi, "DELETE FROM karyawan WHERE nik='$nik'");

    if ($delete) {
        header("Location: karyawan.php?status=dihapus");
    } else {
        header("Location: karyawan.php?status=gagal");
    }
    exit;
}
?>