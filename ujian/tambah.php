<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Dosen</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        h2 {
            background: #007bff;
            color: white;
            padding: 10px;
            width: 260px;
            border-radius: 5px;
        }
        form {
            background: white;
            padding: 20px;
            width: 430px;
            border-radius: 6px;
            box-shadow: 0 0 8px rgba(0,0,0,0.2);
        }
        input, select {
            width: 95%;
            padding: 10px;
            margin-bottom: 12px;
            border-radius: 4px;
            border: 1px solid #bbb;
        }
        button {
            padding: 10px 20px;
            border: none;
            background: #007bff;
            color: white;
            cursor: pointer;
            border-radius: 4px;
        }
        button:hover { background: #0066d4; }

        .foto-preview img{
            width: 150px;
            border-radius: 8px;
            border: 2px solid #007bff;
            margin-top: 10px;
        }
    </style>

</head>
<body>

<h2>➕ TAMBAH DATA DOSEN</h2>

<form method="POST" action="tambah_proses.php" enctype="multipart/form-data">

    <input type="text" name="nidn" placeholder="NIDN" required>
    <input type="text" name="nama_dosen" placeholder="Nama Dosen" required>

    Tanggal Mulai Tugas:
    <input type="date" name="tgl_mulai_tugas" required>

    Jenjang Pendidikan:
    <select name="jenjang_pendidikan">
        <option value="S2">S2</option>
        <option value="S3">S3</option>
    </select>

    <input type="text" name="bidang_keilmuan" placeholder="Bidang Keilmuan" required>

    Foto Dosen:
    <input type="file" name="foto_dosen" id="fileFoto" required>

    <div class="foto-preview" id="preview"></div>

    <button type="submit" name="simpan">SIMPAN</button>
</form>

<script>
document.getElementById("fileFoto").addEventListener("change", function(){
    const file = this.files[0];
    if(file){
        let img = document.createElement("img");
        img.src = URL.createObjectURL(file);
        document.getElementById("preview").innerHTML = "";
        document.getElementById("preview").appendChild(img);
    }
});
</script>

</body>
</html>
