<?php
// include database connection file
include '../koneksi.php';
 
// Get id from URL to delete that user
if (isset($_GET['idEkskul'])) {
    $idEkskul=$_GET['idEkskul'];
}
 
// Delete user row from table based on given id
$result = mysqli_query($conn, "DELETE FROM ekskul WHERE idEkskul='$idEkskul'");
 
// After delete redirect to Home, so that latest user list will be displayed.
header("Location:ekskul-lihat.php");
?>