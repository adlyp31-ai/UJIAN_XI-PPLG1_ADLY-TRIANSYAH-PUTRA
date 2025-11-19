<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $nidn = $_POST['nidn'];
    $nama = $_POST['nama_dosen'];
    $tgl  = $_POST['tgl_mulai_tugas'];
    $jenj = $_POST['jenjang_pendidikan'];
    $bid  = $_POST['bidang_keilmuan'];

    // ===============================
    // UPLOAD FOTO (nama file: dosen_1.jpeg)
    // ===============================

    $fotoNama = $_FILES['foto_dosen']['name'];
    $fotoTmp  = $_FILES['foto_dosen']['tmp_name'];

    if($fotoNama != ""){
        $namaBaru = "dosen_1.jpeg"; 
        move_uploaded_file($fotoTmp, "uploads/".$namaBaru);
    } else {
        $namaBaru = "";
    }

    // SIMPAN DATA
    mysqli_query($conn, "INSERT INTO dosen 
        (nidn, nama_dosen, tgl_mulai_tugas, jenjang_pendidikan, bidang_keilmuan, foto_dosen)
        VALUES 
        ('$nidn','$nama','$tgl','$jenj','$bid','$namaBaru')");

    header("Location: index.php");
}
?>
