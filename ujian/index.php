<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Dosen</title>
    <style>
        table{border-collapse:collapse;width:100%}
        th,td{border:1px solid #ccc;padding:10px}
        th{background:#444;color:#fff}
        a{padding:5px 10px;background:#008cff;color:white;text-decoration:none;border-radius:4px}
        .hapus{background:red}
    </style>
</head>
<body>

<h2>📌 DATA DOSEN</h2>

<form method="GET">
    <input type="text" name="cari" placeholder="Cari NIDN / Nama">
</form>
<br>

<a href="tambah.php">➕ Tambah Data</a>
<br><br>

<?php
$cari = isset($_GET['cari']) ? $_GET['cari'] : '';
$query = mysqli_query($conn, "SELECT * FROM dosen WHERE 
        nidn LIKE '%$cari%' OR 
        nama_dosen LIKE '%$cari%'");
?>

<table>
    <tr>
        <th>NIDN</th>
        <th>Nama</th>
        <th>Tgl Mulai</th>
        <th>Pendidikan</th>
        <th>Bidang</th>
        <th>Foto</th>
        <th>Aksi</th>
    </tr>

    <?php while($d = mysqli_fetch_assoc($query)) { ?>
    <tr>
        <td><?= $d['nidn'] ?></td>
        <td><?= $d['nama_dosen'] ?></td>
        <td><?= $d['tgl_mulai_tugas'] ?></td>
        <td><?= $d['jenjang_pendidikan'] ?></td>
        <td><?= $d['bidang_keilmuan'] ?></td>
        <td><img src="uploads/<?= $d['foto_dosen'] ?>" width="60"></td>
        <td>
            <a href="detail.php?nidn=<?= $d['nidn'] ?>">Detail</a>
            <a href="edit.php?nidn=<?= $d['nidn'] ?>">Edit</a>
            <a class="hapus" href="hapus.php?nidn=<?= $d['nidn'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
