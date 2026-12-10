<?php
// include database connection file
include '../koneksi.php';
 
// Get id from URL to delete that user
if (isset($_GET['IdKehadiran'])) {
    $IdKehadiran=$_GET['IdKehadiran'];
}
 
// Delete user row from table based on given id
$result = mysqli_query($conn, "DELETE FROM kehadiran WHERE IdKehadiran='$IdKehadiran'");
 
// After delete redirect to Home, so that latest user list will be displayed.
header("Location:kehadiran-lihat.php");
?>