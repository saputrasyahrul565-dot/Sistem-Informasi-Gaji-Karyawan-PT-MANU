<?php
include 'koneksi.php';

if (isset($_GET['nik'])) {
    $nik = $_GET['nik'];
    
    // Gabungkan tabel karyawan dengan gaji_pokok untuk mengambil besaran nominalnya
    $query = mysqli_query($koneksi, "SELECT k.*, g.gaji_pokok FROM karyawan k 
                                     JOIN gaji_pokok g ON k.pendidikan = g.pendidikan 
                                     WHERE k.nik = '$nik'");
    $data = mysqli_fetch_assoc($query);
    
    // Kembalikan dalam bentuk JSON format agar bisa dibaca JavaScript
    echo json_encode($data);
}
?>