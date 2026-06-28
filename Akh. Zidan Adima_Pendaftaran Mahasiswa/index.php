<?php
include 'session.php';
include 'koneksi.php';

$cari = "";

if(isset($_GET['cari'])){
    $cari = $_GET['cari'];

    $data = mysqli_query($conn,
    "SELECT * FROM mahasiswa
    WHERE nama LIKE '%$cari%'
    OR jurusan LIKE '%$cari%'");
}else{
    $data = mysqli_query($conn,
    "SELECT * FROM mahasiswa");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Mahasiswa</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Data Mahasiswa</h1>

<a href="tambah.php" class="btn">
Tambah Data
</a>

<a href="logout.php" class="btn-merah">
Logout
</a>

<br><br>

<form method="GET">

<input type="text"
name="cari"
placeholder="Cari Data">

<button type="submit">
Cari
</button>

</form>

<table>

<tr>
<th>No</th>
<th>Nama</th>
<th>Email</th>
<th>No HP</th>
<th>Jurusan</th>
<th>Aksi</th>
</tr>

<?php
$no=1;

while($row=mysqli_fetch_array($data)){
?>

<tr>
<td><?= $no++ ?></td>
<td><?= $row['nama'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['no_hp'] ?></td>
<td><?= $row['jurusan'] ?></td>

<td>

<a href="edit.php?id=<?= $row['id'] ?>">
Edit
</a>

|

<a href="hapus.php?id=<?= $row['id'] ?>"
onclick="return confirm('Yakin ingin menghapus data ini?')">
Hapus
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>