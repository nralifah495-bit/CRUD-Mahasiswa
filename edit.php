<?php
include "koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $prodi = $_POST['prodi'];

    mysqli_query($conn, "UPDATE mahasiswa SET
        nim='$nim',
        nama='$nama',
        prodi='$prodi'
        WHERE id='$id'");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
</head>
<body>

<h2>Edit Data Mahasiswa</h2>

<form method="POST">
    NIM<br>
    <input type="text" name="nim" value="<?= $row['nim']; ?>"><br><br>

    Nama<br>
    <input type="text" name="nama" value="<?= $row['nama']; ?>"><br><br>

    Prodi<br>
    <input type="text" name="prodi" value="<?= $row['prodi']; ?>"><br><br>

    <button type="submit" name="update">Update</button>
</form>

</body>
</html>