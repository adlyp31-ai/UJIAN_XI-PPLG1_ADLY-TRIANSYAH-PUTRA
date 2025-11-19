<?php 
include 'koneksi.php'; 
$nidn = $_GET['nidn'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM dosen WHERE nidn='$nidn'"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
</head>
<body>

<h2>✏️ EDIT DATA DOSEN</h2>

<form method="POST" enctype="multipart/form-data">

    Nama Dosen:<br>
    <input type="text" name="nama_dosen" value="<?= $data['nama_dosen'] ?>"><br><br>

    Tanggal Mulai:<br>
    <input type="date" name="tgl_mulai_tugas" value="<?= $data['tgl_mulai_tugas'] ?>"><br><br>

    Pendidikan:<br>
    <select name="jenjang_pendidikan">
        <option value="S2" <?= $data['jenjang_pendidikan']=='S2'?'selected':'' ?>>S2</option>
        <option value="S3" <?= $data['jenjang_pendidikan']=='S3'?'selected':'' ?>>S3</option>
    </select><br><br>

    Bidang:<br>
    <input type="text" name="bidang_keilmuan" value="<?= $data['bidang_keilmuan'] ?>"><br><br>

    Foto Baru:<br>
    <input type="file" name="foto_dosen"><br><br>

    <button type="submit" name="update">UPDATE</button>
</form>

<?php
if(isset($_POST['update'])){

    $nama = $_POST['nama_dosen'];
    $tgl  = $_POST['tgl_mulai_tugas'];
    $jenj = $_POST['jenjang_pendidikan'];
    $bid  = $_POST['bidang_keilmuan'];

    if($_FILES['foto_dosen']['name'] !== ""){
        $ext = pathinfo($_FILES['foto_dosen']['name'], PATHINFO_EXTENSION);
        $foto = time().".".$ext;
        move_uploaded_file($_FILES['foto_dosen']['tmp_name'], "uploads/".$foto);

        mysqli_query($conn, "UPDATE dosen SET 
            nama_dosen='$nama',
            tgl_mulai_tugas='$tgl',
            jenjang_pendidikan='$jenj',
            bidang_keilmuan='$bid',
            foto_dosen='$foto'
            WHERE nidn='$nidn'");
    } else {
        mysqli_query($conn, "UPDATE dosen SET 
            nama_dosen='$nama',
            tgl_mulai_tugas='$tgl',
            jenjang_pendidikan='$jenj',
            bidang_keilmuan='$bid'
            WHERE nidn='$nidn'");
    }

    header("Location: index.php");
}
?>

</body>
</html>
