<?php
require_once 'config/koneksi.php';

$id = $_GET['id'];

$query = "SELECT * FROM tb_absensi WHERE id='$id'";
$result = $conn->query($query);
$data = $result->fetch_assoc();

if(isset($_POST['update'])){

    $nama = $_POST['nama_siswa'];
    $kelas = $_POST['kelas'];
    $tanggal = $_POST['tanggal'];
    $status = $_POST['status'];

    $update = "UPDATE tb_absensi SET
                nama_siswa='$nama',
                kelas='$kelas',
                tanggal='$tanggal',
                status='$status'
                WHERE id='$id'";

    if($conn->query($update) === TRUE){

        echo "
        <script>
            alert('Data berhasil diupdate');
            window.location='index.php';
        </script>
        ";

    }else{

        echo "Gagal update";

    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Data</title>

<style>

body{
    font-family:Arial;
    background:linear-gradient(135deg,#667eea,#764ba2);
    padding:30px;
}

.container{
    width:400px;
    margin:auto;
    background:white;
    padding:20px;
    border-radius:10px;
}

input,select{
    width:100%;
    padding:10px;
    margin-top:8px;
    margin-bottom:15px;
}

button{
    background:#ffc107;
    border:none;
    padding:10px 15px;
    border-radius:5px;
    cursor:pointer;
}

</style>
</head>

<body>

<div class="container">

<h2>Edit Data Absensi</h2>

<form method="POST">

<label>Nama Siswa</label>
<input type="text"
       name="nama_siswa"
       value="<?= $data['nama_siswa'] ?>"
       required>

<label>Kelas</label>
<input type="text"
       name="kelas"
       value="<?= $data['kelas'] ?>"
       required>

<label>Tanggal</label>
<input type="date"
       name="tanggal"
       value="<?= $data['tanggal'] ?>"
       required>

<label>Status</label>

<select name="status">

<option value="Hadir" <?= $data['status']=='Hadir' ? 'selected' : '' ?>>
    Hadir
</option>

<option value="Izin" <?= $data['status']=='Izin' ? 'selected' : '' ?>>
    Izin
</option>

<option value="Sakit" <?= $data['status']=='Sakit' ? 'selected' : '' ?>>
    Sakit
</option>

<option value="Alpha" <?= $data['status']=='Alpha' ? 'selected' : '' ?>>
    Alpha
</option>

</select>

<button type="submit" name="update">
    Update Data
</button>

</form>

</div>

</body>
</html>