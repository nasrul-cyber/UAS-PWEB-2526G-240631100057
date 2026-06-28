<?php
include 'session.php';
include 'koneksi.php';

if(isset($_POST['simpan'])){

$nama = $_POST['nama'];
$email = $_POST['email'];
$no_hp = $_POST['no_hp'];
$jurusan = $_POST['jurusan'];

mysqli_query($conn,
"INSERT INTO mahasiswa
(nama,email,no_hp,jurusan)
VALUES
('$nama','$email','$no_hp','$jurusan')");

header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Data</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>Tambah Data</h2>

<form method="POST">

<input type="text"
name="nama"
placeholder="Nama"
required>

<input type="email"
name="email"
placeholder="Email"
required>

<input type="text"
name="no_hp"
placeholder="Nomor HP"
required>

<input type="text"
name="jurusan"
placeholder="Jurusan"
required>

<button type="submit"
name="simpan">
Simpan
</button>

</form>

</div>

</body>
</html>