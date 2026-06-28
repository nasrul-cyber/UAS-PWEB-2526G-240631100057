<?php
include 'session.php';
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM mahasiswa
WHERE id='$id'");

$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

$nama = $_POST['nama'];
$email = $_POST['email'];
$no_hp = $_POST['no_hp'];
$jurusan = $_POST['jurusan'];

mysqli_query($conn,
"UPDATE mahasiswa SET
nama='$nama',
email='$email',
no_hp='$no_hp',
jurusan='$jurusan'
WHERE id='$id'");

header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Data</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>Edit Data</h2>

<form method="POST">

<input type="text"
name="nama"
value="<?= $d['nama']; ?>">

<input type="email"
name="email"
value="<?= $d['email']; ?>">

<input type="text"
name="no_hp"
value="<?= $d['no_hp']; ?>">

<input type="text"
name="jurusan"
value="<?= $d['jurusan']; ?>">

<button type="submit"
name="update">
Update
</button>

</form>

</div>

</body>
</html>