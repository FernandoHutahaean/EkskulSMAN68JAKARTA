<?php
include '../koneksi.php';

if (isset($_GET['No_Registrasi'])) {
    $no_registrasi = mysqli_real_escape_string($conn, $_GET['No_Registrasi']);

    // Hapus detail dulu (anak), baru hapus induk
    mysqli_query($conn, "DELETE FROM detail_saran_perbaikan WHERE No_Registrasi = '$no_registrasi'");
    mysqli_query($conn, "DELETE FROM saran_perbaikan WHERE No_Registrasi = '$no_registrasi'");
}

header("Location: saran_perbaikan-lihat.php");
exit;
?>