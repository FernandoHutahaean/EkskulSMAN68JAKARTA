<?php
include '../koneksi.php';

if (isset($_GET['No_Registrasi']) && isset($_GET['Id_PartJasa'])) {
    $no_registrasi = mysqli_real_escape_string($conn, $_GET['No_Registrasi']);
    $id_partjasa   = mysqli_real_escape_string($conn, $_GET['Id_PartJasa']);

    // Hapus baris detail
    $result = mysqli_query($conn, "DELETE FROM detail_saran_perbaikan 
                                   WHERE No_Registrasi = '$no_registrasi' 
                                   AND Id_PartJasa = '$id_partjasa' LIMIT 1");

    if ($result) {
        // Hitung total baru dari partjasa setelah hapus
        $query = "SELECT COALESCE(SUM(p.Harga_PartJasa), 0) AS total
                  FROM detail_saran_perbaikan dsp
                  JOIN partjasa p ON dsp.Id_PartJasa = p.Id_PartJasa
                  WHERE dsp.No_Registrasi = '$no_registrasi'";
        $totalResult = mysqli_query($conn, $query);

        if ($totalResult) {
            $row       = mysqli_fetch_assoc($totalResult);
            $totalBaru = $row['total'] ?? 0;

            // Update total di saran_perbaikan (bukan bon_kontan)
            $updateResult = mysqli_query($conn, "UPDATE saran_perbaikan 
                                                 SET Total = '$totalBaru' 
                                                 WHERE No_Registrasi = '$no_registrasi'");
            if ($updateResult) {
                header("Location: detail_saran_perbaikan-lihat.php?No_Registrasi=$no_registrasi");
                exit();
            } else {
                echo "Error updating total: " . mysqli_error($conn);
            }
        } else {
            echo "Error calculating total: " . mysqli_error($conn);
        }
    } else {
        echo "Error deleting item: " . mysqli_error($conn);
    }
} else {
    echo "Invalid parameters.";
}
?>