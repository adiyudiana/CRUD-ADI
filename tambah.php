<?php
require_once 'config/koneksi.php';

if (isset($_POST['simpan'])) {

    $nama   = $_POST['nama_siswa'];
    $kelas  = $_POST['kelas'];
    $tanggal = $_POST['tanggal'];
    $status = $_POST['status'];

    $query = "INSERT INTO tb_absensi 
              (nama_siswa, kelas, tanggal, status)
              VALUES
              ('$nama', '$kelas', '$tanggal', '$status')";

    if ($conn->query($query)) {
        echo "
        <script>
            alert('Data berhasil ditambahkan!');
            window.location='index.php';
        </script>
        ";
    } else {
        echo "Gagal tambah data";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Data Absensi</title>

<style>

body{
    font-family: Arial;
    background: linear-gradient(135deg,#667eea,#764ba2);
    padding: 20px;
}

.container{
    max-width: 500px;
    margin: auto;
    background: white;
    padding: 25px;
    border-radius: 15px;
}

h2{
    text-align: center;
}

.input-group{
    margin-bottom: 15px;
}

label{
    display: block;
    margin-bottom: 5px;
}

input,
select{
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
}

button{
    background: #28a745;
    color: white;
    border: none;
    padding: 12px;
    width: 100%;
    border-radius: 10px;
    font-size: 16px;
    cursor: pointer;
}

button:hover{
    background: #218838;
}

.kembali{
    display: inline-block;
    margin-top: 15px;
    text-decoration: none;
}

</style>

</head>
<body>

<div class="container">

    <h2>Tambah Data Absensi</h2>

    <form method="POST">

        <div class="input-group">
            <label>Nama Siswa</label>
            <input type="text" name="nama_siswa" required>
        </div>

        <div class="input-group">
            <label>Kelas</label>
            <input type="text" name="kelas" required>
        </div>

        <div class="input-group">
            <label>Tanggal</label>
            <input type="date" name="tanggal" required>
        </div>

        <div class="input-group">
            <label>Status</label>

            <select name="status" required>
                <option value="">-- Pilih Status --</option>
                <option value="Hadir">Hadir</option>
                <option value="Izin">Izin</option>
                <option value="Sakit">Sakit</option>
                <option value="Alpha">Alpha</option>
            </select>
        </div>

        <button type="submit" name="simpan">
            Simpan Data
        </button>

    </form>

    <a href="index.php" class="kembali">← Kembali</a>

</div>

</body>
</html>