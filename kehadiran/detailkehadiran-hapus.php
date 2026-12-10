<?php
include '../koneksi.php';

if (isset($_GET['IdKehadiran'])) {
    $IdKehadiran = mysqli_real_escape_string($conn, $_GET['IdKehadiran']);
} elseif (isset($_GET['Id_kehadiran'])) {
    $IdKehadiran = mysqli_real_escape_string($conn, $_GET['Id_kehadiran']);
} else {
    echo "<script>
        alert('ID Kehadiran tidak disediakan.');
        window.location='kehadiran-lihat.php';
    </script>";
    exit;
}

if (isset($_GET['NIS'])) {
    $NIS = mysqli_real_escape_string($conn, $_GET['NIS']);
} else {
    echo "<script>
        alert('NIS siswa tidak disediakan.');
        window.location='detailkehadiran-lihat.php?IdKehadiran=$IdKehadiran';
    </script>";
    exit;
}

$cek_data = mysqli_query($conn, "
    SELECT * FROM detailkehadiran
    WHERE IdKehadiran = '$IdKehadiran'
    AND NIS = '$NIS'
");

if (!$cek_data) {
    echo "<script>
        alert('Query cek data error: " . addslashes(mysqli_error($conn)) . "');
        window.location='detailkehadiran-lihat.php?IdKehadiran=$IdKehadiran';
    </script>";
    exit;
}

if (mysqli_num_rows($cek_data) == 0) {
    echo "<script>
        alert('Data detail kehadiran tidak ditemukan.');
        window.location='detailkehadiran-lihat.php?IdKehadiran=$IdKehadiran';
    </script>";
    exit;
}

$query_hapus = mysqli_query($conn, "
    DELETE FROM detailkehadiran
    WHERE IdKehadiran = '$IdKehadiran'
    AND NIS = '$NIS'
    LIMIT 1
");

if ($query_hapus) {
    echo "<script>
        alert('Data siswa berhasil dihapus dari detail kehadiran.');
        window.location='detailkehadiran-lihat.php?IdKehadiran=$IdKehadiran';
    </script>";
    exit;
} else {
    echo "<script>
        alert('Gagal menghapus data: " . addslashes(mysqli_error($conn)) . "');
        window.location='detailkehadiran-lihat.php?IdKehadiran=$IdKehadiran';
    </script>";
    exit;
}
?>