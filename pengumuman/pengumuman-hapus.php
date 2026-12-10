<?php
// include database connection file
include '../koneksi.php';
 
// Get id from URL to delete that user
if (isset($_GET['idPengumuman'])) {
    $idPengumuman=$_GET['idPengumuman'];
}
 
// Delete user row from table based on given id
$result = mysqli_query($conn, "DELETE FROM pengumuman WHERE idPengumuman='$idPengumuman'");
 
// After delete redirect to Home, so that latest user list will be displayed.
header("Location:pengumuman-lihat.php");
?>