<?php
include 'koneksi.php';

$nidn = $_GET['nidn'];
mysqli_query($conn, "DELETE FROM dosen WHERE nidn='$nidn'");

header("Location: index.php");
?>
