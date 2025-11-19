<?php 
include 'koneksi.php';
$nidn = $_GET['nidn'];
$d = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM dosen WHERE nidn='$nidn'"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Dosen</title>
</head>
<body>

<h2>📄 DETAIL DATA DOSEN</h2>

<p><b>NIDN:</b> <?= $d['nidn'] ?></p>
<p><b>Nama:</b> <?= $d['nama_dosen'] ?></p>
<p><b>Tanggal Mulai:</b> <?= $d['tgl_mulai_tugas'] ?></p>
<p><b>Pendidikan:</b> <?= $d['jenjang_pendidikan'] ?></p>
<p><b>Bidang:</b> <?= $d['bidang_keilmuan'] ?></p>
<p><b>Foto:</b><br>
<img src="uploads/<?= $d['foto_dosen'] ?>" width="200">
</p>

<a href="index.php">⬅ Kembali</a>

</body>
</html>
